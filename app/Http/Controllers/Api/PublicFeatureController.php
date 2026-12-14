<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactInquiry;
use App\Models\LimitedOffer;
use App\Models\MediaItem;
use App\Models\NewsletterSubscriber;
use App\Models\Notice;
use App\Models\Package;
use App\Models\PreBooking;
use App\Models\SiteSetting;
use App\Models\Wishlist;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicFeatureController extends Controller
{
    use ApiResponse;

    public function siteData(): JsonResponse
    {
        $settings = SiteSetting::getMap();
        $offers = LimitedOffer::query()
            ->with('package.destination')
            ->where('is_active', true)
            ->where('ends_at', '>', now())
            ->orderBy('ends_at')
            ->get();

        $notices = Notice::query()
            ->where('is_active', true)
            ->where(function ($q): void {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->latest()
            ->take(5)
            ->get();

        return $this->success([
            'settings' => $settings,
            'limited_offers' => $offers,
            'notices' => $notices,
        ], 'Site data loaded.');
    }

    public function subscribeNewsletter(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'name' => ['nullable', 'string', 'max:120'],
        ]);

        $email = strtolower(trim($validated['email']));

        $subscriber = NewsletterSubscriber::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $validated['name'] ?? null,
                'status' => 'active',
                'subscribed_at' => now(),
            ]
        );

        ActivityLog::record(
            'newsletter.subscribed',
            "Subscribed {$email} to Traveler newsletter.",
            $request->user(),
            'NewsletterSubscriber',
            $subscriber->id,
            $request->ip()
        );

        return $this->success($subscriber, 'Subscribed to Traveler newsletter successfully!', 201);
    }

    public function submitContact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'destination_interest' => ['nullable', 'string', 'max:120'],
            'travel_date' => ['nullable', 'date'],
            'group_size' => ['nullable', 'integer', 'min:1', 'max:100'],
            'budget_range' => ['nullable', 'string', 'max:80'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $inquiry = ContactInquiry::create([
            'user_id' => $request->user()?->id,
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ?? null,
            'destination_interest' => $validated['destination_interest'] ?? null,
            'travel_date' => $validated['travel_date'] ?? null,
            'group_size' => $validated['group_size'] ?? 2,
            'budget_range' => $validated['budget_range'] ?? null,
            'subject' => $validated['subject'] ?? 'General Travel Inquiry',
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        ActivityLog::record(
            'contact.submitted',
            "New contact inquiry from {$inquiry->name} ({$inquiry->email}).",
            $request->user(),
            'ContactInquiry',
            $inquiry->id,
            $request->ip()
        );

        return $this->success($inquiry, 'Thank you! Your inquiry has been received by our travel concierge.', 201);
    }

    public function myWishlist(Request $request): JsonResponse
    {
        $items = Wishlist::query()
            ->with('package.destination')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return $this->success($items, 'Wishlist fetched.');
    }

    public function toggleWishlist(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'package_id' => ['required', 'integer', 'exists:packages,id'],
        ]);

        $user = $request->user();
        $existing = Wishlist::query()
            ->where('user_id', $user->id)
            ->where('package_id', $validated['package_id'])
            ->first();

        if ($existing) {
            $existing->delete();
            ActivityLog::record('wishlist.removed', "Removed package #{$validated['package_id']} from wishlist.", $user, 'Package', $validated['package_id'], $request->ip());

            return $this->success(['wishlisted' => false], 'Removed from wishlist.');
        }

        Wishlist::create([
            'user_id' => $user->id,
            'package_id' => $validated['package_id'],
        ]);

        ActivityLog::record('wishlist.added', "Added package #{$validated['package_id']} to wishlist.", $user, 'Package', $validated['package_id'], $request->ip());

        return $this->success(['wishlisted' => true], 'Saved to wishlist!', 201);
    }

    public function trackActivity(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'event' => ['required', 'in:package_view,session_duration'],
            'package_id' => ['nullable', 'integer'],
            'package_title' => ['nullable', 'string', 'max:200'],
            'duration_seconds' => ['nullable', 'integer', 'min:1', 'max:86400'],
            'page' => ['nullable', 'string', 'max:200'],
        ]);

        $user = $request->user();
        $actorLabel = $user ? "{$user->name} ({$user->email})" : 'Guest Visitor';

        if ($validated['event'] === 'package_view') {
            $pkgName = $validated['package_title'] ?? ('Package #' . ($validated['package_id'] ?? ''));
            ActivityLog::record(
                'user.package_view',
                "{$actorLabel} viewed package: {$pkgName}.",
                $user,
                'Package',
                $validated['package_id'] ?? null,
                $request->ip()
            );
        } elseif ($validated['event'] === 'session_duration') {
            $secs = (int) ($validated['duration_seconds'] ?? 0);
            $mins = floor($secs / 60);
            $rem = $secs % 60;
            $durationStr = $mins > 0 ? "{$mins}m {$rem}s" : "{$rem}s";
            $page = $validated['page'] ?? '/';

            ActivityLog::record(
                'user.time_spent',
                "{$actorLabel} stayed {$durationStr} on {$page}.",
                $user,
                'Page',
                null,
                $request->ip()
            );
        }

        return $this->success(null, 'Activity recorded.');
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'max:4096'],
            'folder' => ['nullable', 'in:destinations,packages,reviews,avatars,banners,logos'],
        ]);

        $folder = $validated['folder'] ?? 'reviews';
        $dir = public_path('uploads/' . $folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('image');
        $mime = (string) $file->getMimeType();
        $size = (int) $file->getSize();
        $origName = $file->getClientOriginalName();
        $ext = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = $folder . '_' . time() . '_' . Str::lower(Str::random(5)) . '.' . $ext;
        $file->move($dir, $filename);
        $url = '/uploads/' . $folder . '/' . $filename;

        MediaItem::create([
            'title' => pathinfo($origName, PATHINFO_FILENAME),
            'type' => 'image',
            'url' => $url,
            'file_name' => $origName ?: $filename,
            'mime_type' => $mime,
            'file_size' => $size,
            'show_on_frontend' => $folder !== 'avatars' && $folder !== 'logos',
            'uploaded_by' => $request->user()?->id,
        ]);

        return $this->success([
            'url' => $url,
        ], 'Image uploaded successfully.', 201);
    }

    public function storePreBooking(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'traveler_name' => ['required', 'string', 'max:120'],
            'traveler_email' => ['nullable', 'email', 'max:150'],
            'traveler_phone' => ['nullable', 'string', 'max:30'],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            'travelers_count' => ['required', 'integer', 'min:1', 'max:50'],
            'payment_method' => ['nullable', 'in:sslcommerz,bkash,cash'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $pkg = Package::query()->where('is_active', true)->find($validated['package_id']);
        if (! $pkg) {
            return $this->error('Package not found.', 404);
        }

        $paymentMethod = $validated['payment_method'] ?? 'cash';
        $travelersCount = (int) $validated['travelers_count'];
        $estimatedTotal = round((float) $pkg->price_per_person * $travelersCount, 2);

        $preBooking = PreBooking::create([
            'user_id' => $request->user()?->id,
            'package_id' => $pkg->id,
            'traveler_name' => $validated['traveler_name'],
            'traveler_email' => $validated['traveler_email'] ?? null,
            'traveler_phone' => $validated['traveler_phone'] ?? null,
            'preferred_date' => $validated['preferred_date'] ?? null,
            'travelers_count' => $travelersCount,
            'payment_method' => $paymentMethod,
            'payment_status' => in_array($paymentMethod, ['sslcommerz', 'bkash'], true) ? 'pending_gateway' : 'unpaid',
            'estimated_total' => $estimatedTotal,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        ActivityLog::record(
            'user.prebooking_created',
            "{$validated['traveler_name']} pre-booked {$pkg->title} via {$paymentMethod}.",
            $request->user(),
            'PreBooking',
            $preBooking->id,
            $request->ip()
        );

        $preBooking->load('package:id,title,slug');
        $payload = $preBooking->toArray();
        $payload['payment_url'] = match ($paymentMethod) {
            'sslcommerz' => route('sslcommerz.checkout', ['type' => 'prebooking', 'id' => $preBooking->id]),
            'bkash' => route('bkash.checkout', ['type' => 'prebooking', 'id' => $preBooking->id]),
            default => null,
        };

        return $this->success($payload, 'Priority pre-booking submitted! We will notify you as soon as the next batch opens.', 201);
    }
}
