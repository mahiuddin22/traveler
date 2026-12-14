<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\PreBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BkashController extends Controller
{
    public function checkout(Request $request)
    {
        $type = $request->query('type', 'booking');
        $id = (int) $request->query('id', 0);

        $record = $this->resolveRecord($type, $id);
        if (! $record) {
            abort(404, 'Payment record not found.');
        }

        $amount = $type === 'prebooking'
            ? (float) ($record->estimated_total ?? 0)
            : (float) $record->final_total;
        $tranId = $type === 'prebooking'
            ? 'PB-' . $record->id . '-' . time()
            : ($record->booking_code ?: 'TRV-' . $record->id) . '-' . time();
        $title = $record->package?->title ?? 'Traveler Tour';

        $cfg = config('services.bkash', []);
        $username = (string) ($cfg['username'] ?? '');
        $password = (string) ($cfg['password'] ?? '');
        $appKey = (string) ($cfg['app_key'] ?? '');
        $appSecret = (string) ($cfg['app_secret'] ?? '');
        $isSandbox = filter_var($cfg['sandbox'] ?? true, FILTER_VALIDATE_BOOLEAN);

        if ($username !== '' && $password !== '' && $appKey !== '' && $appSecret !== '') {
            try {
                $baseUrl = $this->baseUrl($isSandbox);
                $idToken = $this->grantToken($baseUrl, $username, $password, $appKey, $appSecret);

                if ($idToken !== null) {
                    $callbackUrl = route('bkash.callback', ['type' => $type, 'id' => $record->id]);
                    $createRes = Http::withHeaders([
                        'Authorization' => $idToken,
                        'X-APP-Key' => $appKey,
                        'Accept' => 'application/json',
                    ])->timeout(15)->post($baseUrl . '/tokenized/checkout/create', [
                        'mode' => '0011',
                        'payerReference' => $record->traveler_phone ?: '01770618575',
                        'callbackURL' => $callbackUrl,
                        'amount' => number_format(max(1, $amount), 2, '.', ''),
                        'currency' => 'BDT',
                        'intent' => 'sale',
                        'merchantInvoiceNumber' => $tranId,
                    ]);

                    $data = $createRes->json();
                    if ($createRes->successful() && ! empty($data['bkashURL'])) {
                        return redirect()->away($data['bkashURL']);
                    }
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('payment.bkash', [
            'type' => $type,
            'record' => $record,
            'amount' => $amount,
            'tranId' => $tranId,
            'title' => $title,
            'isSandbox' => $isSandbox,
        ]);
    }

    public function callback(Request $request)
    {
        $type = (string) $request->query('type', 'booking');
        $id = (int) $request->query('id', 0);
        $status = strtolower((string) $request->query('status', ''));
        $paymentId = (string) $request->query('paymentID', '');

        $record = $this->resolveRecord($type, $id);
        if (! $record) {
            return redirect('/')->with('error', 'Payment record not found.');
        }

        if ($status === 'cancel') {
            return $this->redirectWithStatus($type, $record, 'cancelled');
        }

        if ($status === 'success' && $paymentId !== '') {
            $cfg = config('services.bkash', []);
            $username = (string) ($cfg['username'] ?? '');
            $password = (string) ($cfg['password'] ?? '');
            $appKey = (string) ($cfg['app_key'] ?? '');
            $appSecret = (string) ($cfg['app_secret'] ?? '');
            $isSandbox = filter_var($cfg['sandbox'] ?? true, FILTER_VALIDATE_BOOLEAN);

            try {
                $baseUrl = $this->baseUrl($isSandbox);
                $idToken = $this->grantToken($baseUrl, $username, $password, $appKey, $appSecret);

                if ($idToken !== null) {
                    $execRes = Http::withHeaders([
                        'Authorization' => $idToken,
                        'X-APP-Key' => $appKey,
                        'Accept' => 'application/json',
                    ])->timeout(15)->post($baseUrl . '/tokenized/checkout/execute', [
                        'paymentID' => $paymentId,
                    ]);

                    $execData = $execRes->json();
                    if (
                        $execRes->successful()
                        && (($execData['statusCode'] ?? '') === '0000' || ($execData['transactionStatus'] ?? '') === 'Completed')
                    ) {
                        $this->markPaid($type, $record, $request->ip());

                        return $this->redirectWithStatus($type, $record, 'success');
                    }
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $this->redirectWithStatus($type, $record, 'failed');
    }

    public function success(Request $request)
    {
        $type = $request->input('type', $request->query('type', 'booking'));
        $id = (int) $request->input('id', $request->query('id', 0));
        $record = $this->resolveRecord($type, $id);

        if (! $record) {
            return redirect('/')->with('error', 'Payment record not found.');
        }

        $this->markPaid($type, $record, $request->ip());

        return $this->redirectWithStatus($type, $record, 'success');
    }

    public function cancel(Request $request)
    {
        $type = $request->input('type', $request->query('type', 'booking'));
        $id = (int) $request->input('id', $request->query('id', 0));
        $record = $this->resolveRecord($type, $id);

        return $this->redirectWithStatus($type, $record, 'cancelled');
    }

    private function baseUrl(bool $sandbox): string
    {
        return $sandbox
            ? 'https://tokenized.sandbox.bka.sh/v1.2.0-beta'
            : 'https://tokenized.pay.bka.sh/v1.2.0-beta';
    }

    private function grantToken(string $baseUrl, string $username, string $password, string $appKey, string $appSecret): ?string
    {
        $res = Http::withHeaders([
            'username' => $username,
            'password' => $password,
            'Accept' => 'application/json',
        ])->timeout(12)->post($baseUrl . '/tokenized/checkout/token/grant', [
            'app_key' => $appKey,
            'app_secret' => $appSecret,
        ]);

        $token = $res->json('id_token');

        return ($res->successful() && is_string($token) && $token !== '') ? $token : null;
    }

    private function markPaid(string $type, Booking|PreBooking $record, ?string $ip): void
    {
        if ($type === 'prebooking') {
            $record->update([
                'payment_method' => 'bkash',
                'payment_status' => 'paid',
            ]);
            ActivityLog::record('user.prebooking_paid', "Paid bKash for pre-booking #{$record->id}.", $record->user, 'PreBooking', $record->id, $ip);

            return;
        }

        $record->update([
            'payment_method' => 'bkash',
            'payment_status' => 'paid',
            'paid_amount' => $record->final_total,
            'status' => $record->status === 'pending' ? 'confirmed' : $record->status,
        ]);

        ActivityLog::record('user.booking_paid', "Paid bKash (৳{$record->final_total}) for booking {$record->booking_code}.", $record->user, 'Booking', $record->id, $ip);
    }

    private function redirectWithStatus(string $type, Booking|PreBooking|null $record, string $status)
    {
        if ($type === 'prebooking' && $record?->package) {
            return redirect('/packages/' . $record->package->slug . '?payment=' . $status);
        }

        return redirect('/dashboard?payment=' . $status);
    }

    private function resolveRecord(string $type, int $id): Booking|PreBooking|null
    {
        if ($id <= 0) {
            return null;
        }

        return $type === 'prebooking'
            ? PreBooking::with(['package', 'user'])->find($id)
            : Booking::with(['package', 'user'])->find($id);
    }
}
