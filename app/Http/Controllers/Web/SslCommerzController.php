<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\PreBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SslCommerzController extends Controller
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

        $storeId = config('services.sslcommerz.store_id');
        $storePass = config('services.sslcommerz.store_password');
        $isSandbox = filter_var(config('services.sslcommerz.sandbox', true), FILTER_VALIDATE_BOOLEAN);

        if ($storeId && $storePass) {
            $endpoint = $isSandbox
                ? 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php'
                : 'https://securepay.sslcommerz.com/gwprocess/v4/api.php';

            $response = Http::asForm()->timeout(15)->post($endpoint, [
                'store_id' => $storeId,
                'store_passwd' => $storePass,
                'total_amount' => max(10, $amount),
                'currency' => 'BDT',
                'tran_id' => $tranId,
                'success_url' => route('sslcommerz.success', ['type' => $type, 'id' => $record->id]),
                'fail_url' => route('sslcommerz.fail', ['type' => $type, 'id' => $record->id]),
                'cancel_url' => route('sslcommerz.cancel', ['type' => $type, 'id' => $record->id]),
                'cus_name' => $record->traveler_name,
                'cus_email' => $record->traveler_email ?: 'guest@traveler.test',
                'cus_phone' => $record->traveler_phone ?: '01700000000',
                'cus_add1' => 'Dhaka, Bangladesh',
                'cus_city' => 'Dhaka',
                'cus_country' => 'Bangladesh',
                'shipping_method' => 'NO',
                'product_name' => $title,
                'product_category' => 'Tourism',
                'product_profile' => 'non-physical-goods',
            ]);

            $json = $response->json();
            if ($response->successful() && ! empty($json['GatewayPageURL'])) {
                return redirect()->away($json['GatewayPageURL']);
            }
        }

        return view('payment.sslcommerz', [
            'type' => $type,
            'record' => $record,
            'amount' => $amount,
            'tranId' => $tranId,
            'title' => $title,
        ]);
    }

    public function success(Request $request)
    {
        $type = $request->input('type', $request->query('type', 'booking'));
        $id = (int) $request->input('id', $request->query('id', 0));
        $record = $this->resolveRecord($type, $id);

        if (! $record) {
            return redirect('/')->with('error', 'Payment record not found.');
        }

        if ($type === 'prebooking') {
            $record->update([
                'payment_method' => 'sslcommerz',
                'payment_status' => 'paid',
            ]);
            ActivityLog::record('user.prebooking_paid', "Paid SSLCommerz for pre-booking #{$record->id}.", $record->user, 'PreBooking', $record->id, $request->ip());

            return redirect('/packages/' . ($record->package?->slug ?? '') . '?payment=success');
        }

        $record->update([
            'payment_method' => 'sslcommerz',
            'payment_status' => 'paid',
            'paid_amount' => $record->final_total,
            'status' => $record->status === 'pending' ? 'confirmed' : $record->status,
        ]);

        ActivityLog::record('user.booking_paid', "Paid SSLCommerz (৳{$record->final_total}) for booking {$record->booking_code}.", $record->user, 'Booking', $record->id, $request->ip());

        return redirect('/dashboard?payment=success');
    }

    public function fail(Request $request)
    {
        $type = $request->input('type', $request->query('type', 'booking'));
        $id = (int) $request->input('id', $request->query('id', 0));
        $record = $this->resolveRecord($type, $id);

        if ($type === 'prebooking' && $record?->package) {
            return redirect('/packages/' . $record->package->slug . '?payment=failed');
        }

        return redirect('/dashboard?payment=failed');
    }

    public function cancel(Request $request)
    {
        $type = $request->input('type', $request->query('type', 'booking'));
        $id = (int) $request->input('id', $request->query('id', 0));
        $record = $this->resolveRecord($type, $id);

        if ($type === 'prebooking' && $record?->package) {
            return redirect('/packages/' . $record->package->slug . '?payment=cancelled');
        }

        return redirect('/dashboard?payment=cancelled');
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
