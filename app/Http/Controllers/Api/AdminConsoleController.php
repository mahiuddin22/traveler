<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\ContactInquiry;
use App\Models\Destination;
use App\Models\Expense;
use App\Models\LimitedOffer;
use App\Models\MediaItem;
use App\Models\NewsletterSubscriber;
use App\Models\Notice;
use App\Models\Package;
use App\Models\PreBooking;
use App\Models\Promo;
use App\Models\Review;
use App\Models\SiteSetting;
use App\Models\TourEvent;
use App\Models\User;
use App\Models\Wishlist;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminConsoleController extends Controller
{
    use ApiResponse;

    public function overview(): JsonResponse
    {
        $bookings = Booking::with(['package:id,title,slug', 'user:id,name,email'])->latest()->get();
        $activeRevenue = (float) $bookings->where('status', '!=', 'cancelled')->sum('final_total');
        $retainedCancellationRevenue = (float) $bookings->where('status', 'cancelled')
            ->sum(fn (Booking $b) => max(0.0, (float) $b->paid_amount - (float) $b->refund_amount));
        $totalRevenue = round($activeRevenue + $retainedCancellationRevenue, 2);
        $totalExpenses = (float) Expense::query()->sum('amount');
        $netProfit = round($totalRevenue - $totalExpenses, 2);

        $completedBookings = $bookings->where('status', 'completed')->values();
        $touristsCount = User::query()->where('role', User::ROLE_USER)->count();
        $subscribersCount = NewsletterSubscriber::query()->where('status', 'active')->count();
        $wishlistCount = Wishlist::query()->count();
        $activeOffersCount = LimitedOffer::query()->where('is_active', true)->where('ends_at', '>', now())->count();
        $openInquiriesCount = ContactInquiry::query()->where('status', 'new')->count();

        $expensesByCategory = Expense::query()
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return $this->success([
            'kpis' => [
                'total_revenue' => $totalRevenue,
                'total_expenses' => $totalExpenses,
                'net_profit' => $netProfit,
                'total_bookings' => $bookings->count(),
                'completed_tours' => $completedBookings->count(),
                'tourists_count' => $touristsCount,
                'subscribers_count' => $subscribersCount,
                'wishlist_count' => $wishlistCount,
                'active_offers_count' => $activeOffersCount,
                'open_inquiries_count' => $openInquiriesCount,
            ],
            'expenses_by_category' => $expensesByCategory,
            'recent_bookings' => $bookings->take(8)->values(),
            'recent_activities' => ActivityLog::query()
                ->where('action', 'not like', 'admin.%')
                ->where('action', 'not like', 'system.%')
                ->latest()
                ->take(12)
                ->get(),
        ], 'Admin overview loaded.');
    }

    public function tourists(): JsonResponse
    {
        $tourists = User::query()
            ->where('role', User::ROLE_USER)
            ->withCount([
                'bookings',
                'bookings as completed_bookings_count' => fn ($q) => $q->where('status', 'completed'),
                'wishlists',
                'reviews',
            ])
            ->withSum(['bookings as total_spent' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'final_total')
            ->latest()
            ->get();

        return $this->success($tourists, 'Tourists fetched.');
    }

    public function wishlists(): JsonResponse
    {
        $items = Wishlist::query()
            ->with(['user:id,name,email,phone,whatsapp_number', 'package:id,title,slug,price_per_person'])
            ->latest()
            ->get();

        return $this->success($items, 'Wishlists fetched.');
    }

    public function subscribers(): JsonResponse
    {
        return $this->success(
            NewsletterSubscriber::query()->latest()->get(),
            'Subscribers fetched.'
        );
    }

    public function deleteSubscriber(Request $request, NewsletterSubscriber $subscriber): JsonResponse
    {
        $email = $subscriber->email;
        $subscriber->delete();
        ActivityLog::record('admin.subscriber_deleted', "Removed subscriber {$email}.", $request->user());

        return $this->success(null, 'Subscriber removed.');
    }

    public function bookings(Request $request): JsonResponse
    {
        $query = Booking::query()
            ->with(['package:id,title,slug', 'user:id,name,email,phone'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        return $this->success($query->get(), 'Bookings fetched.');
    }

    public function updateBookingStatus(Request $request, Booking $booking): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
            'payment_status' => ['nullable', 'in:unpaid,paid,refunded'],
        ]);

        $updates = ['status' => $validated['status']];

        if ($validated['status'] === 'cancelled' && ! $booking->cancelled_at) {
            $updates['cancelled_at'] = now();
        } elseif ($validated['status'] !== 'cancelled') {
            $updates['cancelled_at'] = null;
        }

        if (! empty($validated['payment_status'])) {
            $updates['payment_status'] = $validated['payment_status'];
            if ($validated['payment_status'] === 'paid' && (float) $booking->paid_amount <= 0) {
                $updates['paid_amount'] = $booking->final_total;
            } elseif ($validated['payment_status'] === 'unpaid') {
                $updates['paid_amount'] = 0;
            }
        }

        $booking->update($updates);
        ActivityLog::record(
            'admin.booking_status',
            "Updated booking {$booking->booking_code} status to {$validated['status']}.",
            $request->user(),
            'Booking',
            $booking->id
        );

        return $this->success($booking->fresh(['package:id,title,slug', 'user:id,name,email,phone']), 'Booking status updated.');
    }

    public function upcomingTours(): JsonResponse
    {
        $today = now()->toDateString();
        $bookings = Booking::query()
            ->with(['package:id,title,slug', 'user:id,name,email,phone'])
            ->whereDate('travel_date', '>=', $today)
            ->where('status', '!=', 'cancelled')
            ->orderBy('travel_date')
            ->get();

        $groups = $bookings
            ->groupBy(fn (Booking $b) => $b->package_id.'|'.optional($b->travel_date)->toDateString())
            ->map(function ($items) {
                /** @var Booking $first */
                $first = $items->first();
                $paidItems = $items->where('payment_status', 'paid');
                $pendingItems = $items->where('payment_status', '!=', 'paid');

                return [
                    'package_id' => $first->package_id,
                    'package_title' => $first->package?->title ?? 'Package #'.$first->package_id,
                    'package_slug' => $first->package?->slug,
                    'travel_date' => optional($first->travel_date)->toDateString(),
                    'bookings_count' => $items->count(),
                    'total_travelers' => (int) $items->sum('travelers_count'),
                    'going_count' => (int) $items->whereIn('status', ['confirmed', 'pending'])->sum('travelers_count'),
                    'paid_count' => $paidItems->count(),
                    'paid_amount_total' => round((float) $paidItems->sum(fn ($b) => (float) ($b->paid_amount > 0 ? $b->paid_amount : $b->final_total)), 2),
                    'pending_count' => $pendingItems->count(),
                    'pending_amount_total' => round((float) $pendingItems->sum('final_total'), 2),
                    'travelers' => $items->map(fn (Booking $b) => [
                        'id' => $b->id,
                        'booking_code' => $b->booking_code,
                        'traveler_name' => $b->traveler_name,
                        'traveler_phone' => $b->traveler_phone,
                        'travelers_count' => $b->travelers_count,
                        'status' => $b->status,
                        'payment_status' => $b->payment_status ?? 'unpaid',
                        'final_total' => (float) $b->final_total,
                        'paid_amount' => (float) $b->paid_amount,
                    ])->values(),
                ];
            })
            ->values();

        return $this->success([
            'summary' => [
                'total_tours' => $groups->count(),
                'total_bookings' => $bookings->count(),
                'total_travelers' => (int) $bookings->sum('travelers_count'),
                'total_paid_bookings' => $bookings->where('payment_status', 'paid')->count(),
                'total_pending_bookings' => $bookings->where('payment_status', '!=', 'paid')->count(),
            ],
            'tours' => $groups,
        ], 'Upcoming tours fetched.');
    }

    public function cancelledBookings(): JsonResponse
    {
        $settings = SiteSetting::getMap();
        $t1Days = (int) ($settings['cancel_tier1_days'] ?? 7);
        $t1Pct = (float) ($settings['cancel_tier1_percent'] ?? 90);
        $t2Days = (int) ($settings['cancel_tier2_days'] ?? 3);
        $t2Pct = (float) ($settings['cancel_tier2_percent'] ?? 50);
        $t3Pct = (float) ($settings['cancel_tier3_percent'] ?? 0);

        $bookings = Booking::query()
            ->with(['package:id,title,slug', 'user:id,name,email,phone'])
            ->where('status', 'cancelled')
            ->orderByDesc('cancelled_at')
            ->latest()
            ->get()
            ->map(function (Booking $b) use ($t1Days, $t1Pct, $t2Days, $t2Pct, $t3Pct) {
                $refDate = $b->cancelled_at ?? now();
                $daysBefore = $b->travel_date ? (int) $refDate->diffInDays($b->travel_date, false) : 0;
                $eligible = $daysBefore >= $t1Days ? $t1Pct : ($daysBefore >= $t2Days ? $t2Pct : $t3Pct);
                $arr = $b->toArray();
                $arr['days_before_departure'] = $daysBefore;
                $arr['eligible_refund_percent'] = $eligible;
                return $arr;
            });

        $totalPaid = round((float) $bookings->sum('paid_amount'), 2);
        $totalRefunded = round((float) $bookings->sum('refund_amount'), 2);

        return $this->success([
            'summary' => [
                'total_cancelled' => $bookings->count(),
                'total_paid' => $totalPaid,
                'total_refunded' => $totalRefunded,
                'net_retained' => round(max(0, $totalPaid - $totalRefunded), 2),
            ],
            'policy' => [
                'tier1_days' => $t1Days,
                'tier1_percent' => $t1Pct,
                'tier2_days' => $t2Days,
                'tier2_percent' => $t2Pct,
                'tier3_percent' => $t3Pct,
            ],
            'bookings' => $bookings,
        ], 'Cancelled bookings fetched.');
    }

    public function processRefund(Request $request, Booking $booking): JsonResponse
    {
        $validated = $request->validate([
            'refund_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $percent = round((float) $validated['refund_percent'], 2);
        $paidAmount = (float) $booking->paid_amount;
        $refundAmount = round($paidAmount * ($percent / 100), 2);

        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => $booking->cancelled_at ?? now(),
            'refund_percent' => $percent,
            'refund_amount' => $refundAmount,
            'payment_status' => $paidAmount > 0 ? 'refunded' : ($booking->payment_status ?? 'unpaid'),
        ]);

        ActivityLog::record(
            'admin.booking_refund',
            "Processed {$percent}% refund (৳{$refundAmount}) for booking {$booking->booking_code}.",
            $request->user(),
            'Booking',
            $booking->id
        );

        return $this->success(
            $booking->fresh(['package:id,title,slug', 'user:id,name,email,phone']),
            'Refund processed successfully.'
        );
    }

    public function destinations(): JsonResponse
    {
        return $this->success(
            Destination::query()->withCount('packages')->orderByDesc('is_featured')->orderBy('name')->get(),
            'Destinations fetched.'
        );
    }

    public function storeDestination(Request $request): JsonResponse
    {
        $validated = $this->validateDestination($request);
        $slug = Str::slug($validated['name']) . '-' . Str::lower(Str::random(4));
        $dest = Destination::create(array_merge($validated, ['slug' => $slug]));
        ActivityLog::record('admin.destination_created', "Created destination {$dest->name}.", $request->user(), 'Destination', $dest->id);

        return $this->success($dest, 'Destination created successfully.', 201);
    }

    public function updateDestination(Request $request, Destination $destination): JsonResponse
    {
        $validated = $this->validateDestination($request);
        $destination->update($validated);
        ActivityLog::record('admin.destination_updated', "Updated destination {$destination->name}.", $request->user(), 'Destination', $destination->id);

        return $this->success($destination->fresh(), 'Destination updated successfully.');
    }

    public function deleteDestination(Request $request, Destination $destination): JsonResponse
    {
        $name = $destination->name;
        $destination->delete();
        ActivityLog::record('admin.destination_deleted', "Deleted destination {$name}.", $request->user());

        return $this->success(null, 'Destination deleted.');
    }

    private function validateDestination(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'country' => ['nullable', 'string', 'max:100'],
            'division' => ['nullable', 'string', 'max:100'],
            'summary' => ['required', 'string', 'max:500'],
            'full_description' => ['nullable', 'string', 'max:20000'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'gallery' => ['nullable', 'array'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);
    }

    public function packages(): JsonResponse
    {
        $packages = Package::query()
            ->with('destination:id,name')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->get();

        $destinations = Destination::query()->orderBy('name')->get(['id', 'name']);

        return $this->success([
            'packages' => $packages,
            'destinations' => $destinations,
        ], 'Packages fetched.');
    }

    public function storePackage(Request $request): JsonResponse
    {
        $validated = $this->validatePackage($request);
        $slug = Str::slug($validated['title']) . '-' . Str::lower(Str::random(4));

        $package = Package::create(array_merge($validated, ['slug' => $slug]));
        ActivityLog::record('admin.package_created', "Created package {$package->title}.", $request->user(), 'Package', $package->id);

        return $this->success($package->load('destination:id,name'), 'Package created successfully.', 201);
    }

    public function updatePackage(Request $request, Package $package): JsonResponse
    {
        $validated = $this->validatePackage($request);
        $package->update($validated);
        ActivityLog::record('admin.package_updated', "Updated package {$package->title}.", $request->user(), 'Package', $package->id);

        return $this->success($package->fresh('destination:id,name'), 'Package updated successfully.');
    }

    public function deletePackage(Request $request, Package $package): JsonResponse
    {
        $title = $package->title;
        $package->delete();
        ActivityLog::record('admin.package_deleted', "Deleted package {$title}.", $request->user());

        return $this->success(null, 'Package deleted.');
    }

    public function reviews(): JsonResponse
    {
        $reviews = Review::query()
            ->with(['package:id,title,slug', 'user:id,name,email'])
            ->latest()
            ->get();

        return $this->success($reviews, 'Reviews fetched.');
    }

    public function storeReview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'reviewer_name' => ['required', 'string', 'max:120'],
            'reviewer_avatar' => ['nullable', 'string', 'max:500'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'highlight_tag' => ['nullable', 'string', 'max:80'],
            'comment' => ['required', 'string', 'max:1000'],
            'photo_url' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);

        $review = Review::create([
            'package_id' => $validated['package_id'],
            'user_id' => $request->user()->id,
            'reviewer_name' => $validated['reviewer_name'],
            'reviewer_avatar' => $validated['reviewer_avatar'] ?? null,
            'rating' => $validated['rating'],
            'highlight_tag' => $validated['highlight_tag'] ?? 'Verified Journey',
            'comment' => $validated['comment'],
            'photo_url' => $validated['photo_url'] ?? null,
            'is_featured' => $validated['is_featured'] ?? true,
        ]);

        ActivityLog::record('admin.review_created', "Added manual review by {$review->reviewer_name}.", $request->user(), 'Review', $review->id);

        return $this->success($review->load('package:id,title,slug'), 'Review added.', 201);
    }

    public function updateReview(Request $request, Review $review): JsonResponse
    {
        $validated = $request->validate([
            'package_id' => ['sometimes', 'integer', 'exists:packages,id'],
            'reviewer_name' => ['sometimes', 'string', 'max:120'],
            'reviewer_avatar' => ['nullable', 'string', 'max:500'],
            'rating' => ['sometimes', 'integer', 'min:1', 'max:5'],
            'highlight_tag' => ['nullable', 'string', 'max:80'],
            'comment' => ['sometimes', 'string', 'max:1000'],
            'photo_url' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);

        $review->update($validated);
        ActivityLog::record('admin.review_updated', "Updated review #{$review->id}.", $request->user(), 'Review', $review->id);

        return $this->success($review->fresh('package:id,title,slug'), 'Review updated.');
    }

    public function deleteReview(Request $request, Review $review): JsonResponse
    {
        $id = $review->id;
        $review->delete();
        ActivityLog::record('admin.review_deleted', "Deleted review #{$id}.", $request->user());

        return $this->success(null, 'Review deleted.');
    }

    public function offers(): JsonResponse
    {
        return $this->success(
            LimitedOffer::query()->with('package:id,title,slug,price_per_person')->latest()->get(),
            'Limited offers fetched.'
        );
    }

    public function storeOffer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'title' => ['required', 'string', 'max:160'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'discount_percent' => ['required', 'numeric', 'min:1', 'max:90'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['required', 'date', 'after:now'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $offer = LimitedOffer::create([
            'package_id' => $validated['package_id'],
            'title' => $validated['title'],
            'badge_text' => $validated['badge_text'] ?? ($validated['discount_percent'] . '% OFF · Limited'),
            'discount_percent' => $validated['discount_percent'],
            'starts_at' => $validated['starts_at'] ?? now(),
            'ends_at' => $validated['ends_at'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        ActivityLog::record('admin.offer_created', "Created limited offer: {$offer->title}.", $request->user(), 'LimitedOffer', $offer->id);

        return $this->success($offer->load('package:id,title,slug,price_per_person'), 'Limited offer created.', 201);
    }

    public function updateOffer(Request $request, LimitedOffer $offer): JsonResponse
    {
        $validated = $request->validate([
            'is_active' => ['sometimes', 'boolean'],
            'title' => ['sometimes', 'string', 'max:160'],
            'discount_percent' => ['sometimes', 'numeric', 'min:1', 'max:90'],
            'ends_at' => ['sometimes', 'date'],
        ]);

        $offer->update($validated);
        ActivityLog::record('admin.offer_updated', "Updated limited offer #{$offer->id}.", $request->user(), 'LimitedOffer', $offer->id);

        return $this->success($offer->fresh('package:id,title,slug,price_per_person'), 'Limited offer updated.');
    }

    public function deleteOffer(Request $request, LimitedOffer $offer): JsonResponse
    {
        $title = $offer->title;
        $offer->delete();
        ActivityLog::record('admin.offer_deleted', "Deleted limited offer {$title}.", $request->user());

        return $this->success(null, 'Limited offer deleted.');
    }

    public function notices(): JsonResponse
    {
        return $this->success(Notice::query()->latest()->get(), 'Notices fetched.');
    }

    public function storeNotice(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:1000'],
            'type' => ['required', 'in:info,promo,alert'],
            'target' => ['nullable', 'in:all,users'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $notice = Notice::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'target' => $validated['target'] ?? 'all',
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        ActivityLog::record('admin.notice_created', "Published notice: {$notice->title}.", $request->user(), 'Notice', $notice->id);

        return $this->success($notice, 'Notice published.', 201);
    }

    public function updateNotice(Request $request, Notice $notice): JsonResponse
    {
        $validated = $request->validate([
            'is_active' => ['sometimes', 'boolean'],
            'title' => ['sometimes', 'string', 'max:160'],
            'message' => ['sometimes', 'string', 'max:1000'],
        ]);

        $notice->update($validated);
        return $this->success($notice->fresh(), 'Notice updated.');
    }

    public function deleteNotice(Request $request, Notice $notice): JsonResponse
    {
        $notice->delete();
        return $this->success(null, 'Notice deleted.');
    }

    public function expenses(): JsonResponse
    {
        $expenses = Expense::query()->with('package:id,title')->latest('expense_date')->get();
        $activeRevenue = (float) Booking::query()->where('status', '!=', 'cancelled')->sum('final_total');
        $retainedCancellationRevenue = (float) Booking::query()->where('status', 'cancelled')->get()
            ->sum(fn (Booking $b) => max(0.0, (float) $b->paid_amount - (float) $b->refund_amount));
        $totalRevenue = round($activeRevenue + $retainedCancellationRevenue, 2);
        $totalExpenses = (float) $expenses->sum('amount');

        return $this->success([
            'expenses' => $expenses,
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_expenses' => $totalExpenses,
                'net_profit' => round($totalRevenue - $totalExpenses, 2),
            ],
        ], 'Expenses fetched.');
    }

    public function storeExpense(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'package_id' => ['nullable', 'integer', 'exists:packages,id'],
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'in:transport,hotel,guide,food,marketing,other'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $expense = Expense::create(array_merge($validated, ['created_by' => $request->user()->id]));
        ActivityLog::record('admin.expense_added', "Recorded expense '{$expense->title}' (৳{$expense->amount}).", $request->user(), 'Expense', $expense->id);

        return $this->success($expense->load('package:id,title'), 'Expense recorded.', 201);
    }

    public function deleteExpense(Request $request, Expense $expense): JsonResponse
    {
        $title = $expense->title;
        $expense->delete();
        ActivityLog::record('admin.expense_deleted', "Deleted expense '{$title}'.", $request->user());

        return $this->success(null, 'Expense deleted.');
    }

    public function inquiries(): JsonResponse
    {
        return $this->success(ContactInquiry::query()->latest()->get(), 'Inquiries fetched.');
    }

    public function updateInquiry(Request $request, ContactInquiry $inquiry): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,replied,closed'],
        ]);
        $inquiry->update($validated);

        return $this->success($inquiry->fresh(), 'Inquiry status updated.');
    }

    public function activityLogs(): JsonResponse
    {
        return $this->success(
            ActivityLog::query()
                ->with('user:id,name,email')
                ->where('action', 'not like', 'admin.%')
                ->where('action', 'not like', 'system.%')
                ->latest()
                ->take(120)
                ->get(),
            'User activity logs fetched.'
        );
    }

    public function settings(): JsonResponse
    {
        return $this->success(array_merge(SiteSetting::getMap(), [
            'sslcommerz_sandbox' => filter_var(env('SSLCOMMERZ_SANDBOX', true), FILTER_VALIDATE_BOOLEAN) ? '1' : '0',
            'sslcommerz_store_id' => (string) env('SSLCOMMERZ_STORE_ID', ''),
            'sslcommerz_store_password' => (string) env('SSLCOMMERZ_STORE_PASSWORD', ''),
            'bkash_sandbox' => filter_var(env('BKASH_SANDBOX', true), FILTER_VALIDATE_BOOLEAN) ? '1' : '0',
            'bkash_username' => (string) env('BKASH_USERNAME', ''),
            'bkash_password' => (string) env('BKASH_PASSWORD', ''),
            'bkash_app_key' => (string) env('BKASH_APP_KEY', ''),
            'bkash_app_secret' => (string) env('BKASH_APP_SECRET', ''),
            'google_client_id' => (string) env('GOOGLE_CLIENT_ID', ''),
            'google_client_secret' => (string) env('GOOGLE_CLIENT_SECRET', ''),
            'google_redirect_uri' => (string) env('GOOGLE_REDIRECT_URI', ''),
        ]), 'Site settings fetched.');
    }

    public function updateSettings(Request $request): JsonResponse
    {
        $allowedKeys = array_keys(SiteSetting::defaults());
        $payload = $request->only($allowedKeys);

        if ($payload !== []) {
            SiteSetting::setMany($payload);
        }

        $envUpdates = [];
        if ($request->has('sslcommerz_sandbox')) {
            $envUpdates['SSLCOMMERZ_SANDBOX'] = filter_var($request->input('sslcommerz_sandbox'), FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
        }
        if ($request->has('sslcommerz_store_id')) {
            $envUpdates['SSLCOMMERZ_STORE_ID'] = (string) $request->input('sslcommerz_store_id', '');
        }
        if ($request->has('sslcommerz_store_password')) {
            $envUpdates['SSLCOMMERZ_STORE_PASSWORD'] = (string) $request->input('sslcommerz_store_password', '');
        }
        if ($request->has('bkash_sandbox')) {
            $envUpdates['BKASH_SANDBOX'] = filter_var($request->input('bkash_sandbox'), FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
        }
        if ($request->has('bkash_username')) {
            $envUpdates['BKASH_USERNAME'] = (string) $request->input('bkash_username', '');
        }
        if ($request->has('bkash_password')) {
            $envUpdates['BKASH_PASSWORD'] = (string) $request->input('bkash_password', '');
        }
        if ($request->has('bkash_app_key')) {
            $envUpdates['BKASH_APP_KEY'] = (string) $request->input('bkash_app_key', '');
        }
        if ($request->has('bkash_app_secret')) {
            $envUpdates['BKASH_APP_SECRET'] = (string) $request->input('bkash_app_secret', '');
        }
        if ($request->has('google_client_id')) {
            $envUpdates['GOOGLE_CLIENT_ID'] = (string) $request->input('google_client_id', '');
        }
        if ($request->has('google_client_secret')) {
            $envUpdates['GOOGLE_CLIENT_SECRET'] = (string) $request->input('google_client_secret', '');
        }
        if ($request->has('google_redirect_uri')) {
            $envUpdates['GOOGLE_REDIRECT_URI'] = (string) $request->input('google_redirect_uri', '');
        }

        if ($envUpdates !== []) {
            $this->writeEnvValues($envUpdates);
        }

        ActivityLog::record('admin.settings_updated', 'Updated site, payment, or integration settings.', $request->user());

        return $this->success(array_merge(SiteSetting::getMap(), [
            'sslcommerz_sandbox' => ($envUpdates['SSLCOMMERZ_SANDBOX'] ?? (filter_var(env('SSLCOMMERZ_SANDBOX', true), FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false')) === 'true' ? '1' : '0',
            'sslcommerz_store_id' => $envUpdates['SSLCOMMERZ_STORE_ID'] ?? (string) env('SSLCOMMERZ_STORE_ID', ''),
            'sslcommerz_store_password' => $envUpdates['SSLCOMMERZ_STORE_PASSWORD'] ?? (string) env('SSLCOMMERZ_STORE_PASSWORD', ''),
            'bkash_sandbox' => ($envUpdates['BKASH_SANDBOX'] ?? (filter_var(env('BKASH_SANDBOX', true), FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false')) === 'true' ? '1' : '0',
            'bkash_username' => $envUpdates['BKASH_USERNAME'] ?? (string) env('BKASH_USERNAME', ''),
            'bkash_password' => $envUpdates['BKASH_PASSWORD'] ?? (string) env('BKASH_PASSWORD', ''),
            'bkash_app_key' => $envUpdates['BKASH_APP_KEY'] ?? (string) env('BKASH_APP_KEY', ''),
            'bkash_app_secret' => $envUpdates['BKASH_APP_SECRET'] ?? (string) env('BKASH_APP_SECRET', ''),
            'google_client_id' => $envUpdates['GOOGLE_CLIENT_ID'] ?? (string) env('GOOGLE_CLIENT_ID', ''),
            'google_client_secret' => $envUpdates['GOOGLE_CLIENT_SECRET'] ?? (string) env('GOOGLE_CLIENT_SECRET', ''),
            'google_redirect_uri' => $envUpdates['GOOGLE_REDIRECT_URI'] ?? (string) env('GOOGLE_REDIRECT_URI', ''),
        ]), 'Settings saved successfully.');
    }

    private function writeEnvValues(array $values): void
    {
        $envPath = base_path('.env');
        if (! is_file($envPath) || ! is_writable($envPath)) {
            return;
        }

        $content = (string) file_get_contents($envPath);

        foreach ($values as $key => $rawValue) {
            $value = trim((string) $rawValue);
            $needsQuotes = $value !== '' && (str_contains($value, ' ') || str_contains($value, '#') || str_contains($value, '$'));
            $formatted = $needsQuotes ? '"' . str_replace('"', '\"', $value) . '"' : $value;
            $line = "{$key}={$formatted}";

            if (preg_match("/^{$key}=.*/m", $content)) {
                $content = (string) preg_replace("/^{$key}=.*/m", $line, $content, 1);
            } else {
                $content = rtrim($content) . PHP_EOL . $line . PHP_EOL;
            }
        }

        file_put_contents($envPath, $content);

        if (app()->configurationIsCached()) {
            \Illuminate\Support\Facades\Artisan::call('config:clear');
        }
    }

    public function uploadLogo(Request $request): JsonResponse
    {
        $request->validate([
            'logo' => ['required', 'image', 'max:3072'],
        ]);

        $file = $request->file('logo');
        $dir = public_path('uploads/logos');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = $file->getClientOriginalExtension() ?: 'png';
        $filename = 'site_logo_' . time() . '.' . $ext;
        $file->move($dir, $filename);

        $logoUrl = '/uploads/logos/' . $filename;
        SiteSetting::setMany(['site_logo_url' => $logoUrl]);
        MediaItem::create([
            'title' => 'Site Logo',
            'type' => 'image',
            'url' => $logoUrl,
            'file_name' => $filename,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => 0,
            'show_on_frontend' => false,
            'uploaded_by' => $request->user()?->id,
        ]);
        ActivityLog::record('admin.logo_uploaded', 'Uploaded new site logo.', $request->user());

        return $this->success(['site_logo_url' => $logoUrl], 'Site logo uploaded successfully.');
    }

    public function uploadBanner(Request $request): JsonResponse
    {
        $request->validate([
            'banner' => ['required', 'image', 'max:4096'],
        ]);

        $file = $request->file('banner');
        $dir = public_path('uploads/banners');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = 'hero_banner_' . time() . '.' . $ext;
        $file->move($dir, $filename);

        $bannerUrl = '/uploads/banners/' . $filename;
        SiteSetting::setMany(['banner_image_url' => $bannerUrl]);
        MediaItem::create([
            'title' => 'Front Hero Banner',
            'type' => 'image',
            'url' => $bannerUrl,
            'file_name' => $filename,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => 0,
            'show_on_frontend' => false,
            'uploaded_by' => $request->user()?->id,
        ]);
        ActivityLog::record('admin.banner_uploaded', 'Uploaded new front hero banner.', $request->user());

        return $this->success(['banner_image_url' => $bannerUrl], 'Banner image uploaded successfully.');
    }

    public function uploadMobileApk(Request $request): JsonResponse
    {
        $request->validate([
            'apk' => ['required', 'file', 'max:204800'],
        ]);

        $file = $request->file('apk');
        if (strtolower((string) $file->getClientOriginalExtension()) !== 'apk') {
            return $this->error('Only .apk Android package files are allowed.', 422);
        }

        $dir = public_path('uploads/apps');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $oldUrl = SiteSetting::getMap()['mobile_app_apk_url'] ?? '';
        if (is_string($oldUrl) && str_starts_with($oldUrl, '/uploads/apps/')) {
            $oldPath = public_path(ltrim($oldUrl, '/'));
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $originalName = $file->getClientOriginalName() ?: 'traveler-app.apk';
        $bytes = (int) ($file->getSize() ?: 0);
        $formattedSize = $bytes >= 1048576
            ? number_format($bytes / 1048576, 2) . ' MB'
            : ($bytes >= 1024 ? number_format($bytes / 1024, 1) . ' KB' : $bytes . ' B');

        $filename = 'traveler_app_' . time() . '.apk';
        $file->move($dir, $filename);

        $apkUrl = '/uploads/apps/' . $filename;
        $payload = [
            'mobile_app_apk_url' => $apkUrl,
            'mobile_app_apk_name' => $originalName,
            'mobile_app_apk_size' => $formattedSize,
        ];
        SiteSetting::setMany($payload);
        ActivityLog::record('admin.mobile_apk_uploaded', 'Uploaded mobile app APK: ' . $originalName, $request->user());

        return $this->success($payload, 'Mobile app APK uploaded successfully.');
    }

    public function mediaIndex(): JsonResponse
    {
        return $this->success(
            MediaItem::query()->latest()->get(),
            'Media library fetched.'
        );
    }

    public function mediaStore(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg,gif,mp4,webm,mov', 'max:25600'],
            'title' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'show_on_frontend' => ['sometimes', 'boolean'],
        ]);

        $file = $request->file('file');
        $mime = (string) $file->getMimeType();
        $size = (int) $file->getSize();
        $origName = $file->getClientOriginalName();
        $isVideo = str_starts_with($mime, 'video/') || in_array(strtolower($file->getClientOriginalExtension()), ['mp4', 'webm', 'mov'], true);
        $type = $isVideo ? 'video' : 'image';

        $dir = public_path('uploads/gallery');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = $file->getClientOriginalExtension() ?: ($isVideo ? 'mp4' : 'jpg');
        $filename = 'media_' . time() . '_' . Str::lower(Str::random(5)) . '.' . $ext;
        $file->move($dir, $filename);

        $item = MediaItem::create([
            'title' => $request->input('title') ?: pathinfo($origName, PATHINFO_FILENAME),
            'description' => $request->input('description') ?: null,
            'type' => $type,
            'url' => '/uploads/gallery/' . $filename,
            'file_name' => $origName ?: $filename,
            'mime_type' => $mime,
            'file_size' => $size,
            'show_on_frontend' => $request->boolean('show_on_frontend', true),
            'uploaded_by' => $request->user()?->id,
        ]);

        return $this->success($item, ucfirst($type) . ' uploaded to gallery!', 201);
    }

    public function mediaUpdate(Request $request, MediaItem $media): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'show_on_frontend' => ['sometimes', 'boolean'],
        ]);

        $media->update($validated);
        return $this->success($media->fresh(), 'Media updated.');
    }

    public function mediaDestroy(MediaItem $media): JsonResponse
    {
        if (str_starts_with($media->url, '/uploads/')) {
            $path = public_path(ltrim($media->url, '/'));
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $media->delete();

        return $this->success(null, 'Media file deleted.');
    }

    public function events(): JsonResponse
    {
        $events = TourEvent::query()
            ->with(['package:id,title,slug,image_url,price_per_person', 'bookings:id,tour_event_id,travelers_count,status,payment_status'])
            ->orderBy('starts_at')
            ->get()
            ->map(function (TourEvent $ev) {
                $activeBookings = $ev->bookings->where('status', '!=', 'cancelled');
                $cancelledBookings = $ev->bookings->where('status', 'cancelled');
                $bookedTravelers = (int) $activeBookings->sum('travelers_count');
                $cancelledTravelers = (int) $cancelledBookings->sum('travelers_count');

                return [
                    'id' => $ev->id,
                    'package_id' => $ev->package_id,
                    'package' => $ev->package,
                    'title' => $ev->title,
                    'slug' => $ev->slug,
                    'starts_at' => optional($ev->starts_at)->format('Y-m-d\TH:i'),
                    'starts_at_label' => optional($ev->starts_at)->format('d M Y, h:i A'),
                    'ends_at' => optional($ev->ends_at)->format('Y-m-d\TH:i'),
                    'ends_at_label' => optional($ev->ends_at)->format('d M Y, h:i A'),
                    'meeting_point' => $ev->meeting_point,
                    'total_seats' => (int) $ev->total_seats,
                    'price_per_person' => (float) $ev->price_per_person,
                    'description' => $ev->description,
                    'cover_image_url' => $ev->cover_image_url ?: $ev->package?->image_url,
                    'status' => $ev->status,
                    'is_active' => (bool) $ev->is_active,
                    'booked_bookings_count' => $activeBookings->count(),
                    'booked_travelers_count' => $bookedTravelers,
                    'cancelled_bookings_count' => $cancelledBookings->count(),
                    'cancelled_travelers_count' => $cancelledTravelers,
                    'paid_count' => $activeBookings->where('payment_status', 'paid')->count(),
                    'pending_count' => $activeBookings->where('payment_status', '!=', 'paid')->count(),
                    'remaining_seats' => max(0, (int) $ev->total_seats - $bookedTravelers),
                ];
            });

        return $this->success([
            'summary' => [
                'total_events' => $events->count(),
                'total_booked_travelers' => (int) $events->sum('booked_travelers_count'),
                'total_cancelled_travelers' => (int) $events->sum('cancelled_travelers_count'),
                'total_paid' => (int) $events->sum('paid_count'),
            ],
            'events' => $events->values(),
        ], 'Tour events fetched.');
    }

    public function storeEvent(Request $request): JsonResponse
    {
        $validated = $this->validateEvent($request);
        $pkg = Package::query()->findOrFail($validated['package_id']);

        $event = TourEvent::create([
            'package_id' => $pkg->id,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.Str::lower(Str::random(5)),
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'] ?? null,
            'meeting_point' => $validated['meeting_point'] ?? null,
            'total_seats' => $validated['total_seats'],
            'price_per_person' => $validated['price_per_person'] ?? $pkg->price_per_person,
            'description' => $validated['description'] ?? null,
            'cover_image_url' => $validated['cover_image_url'] ?: $pkg->image_url,
            'status' => $validated['status'] ?? 'upcoming',
            'is_active' => $validated['is_active'] ?? true,
        ]);

        ActivityLog::record('admin.event_created', "Created tour event {$event->title}.", $request->user(), 'TourEvent', $event->id);

        return $this->success($event->load('package:id,title,slug'), 'Tour event created.', 201);
    }

    public function updateEvent(Request $request, TourEvent $event): JsonResponse
    {
        $validated = $this->validateEvent($request);
        $pkg = Package::query()->findOrFail($validated['package_id']);

        $event->update([
            'package_id' => $pkg->id,
            'title' => $validated['title'],
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'] ?? null,
            'meeting_point' => $validated['meeting_point'] ?? null,
            'total_seats' => $validated['total_seats'],
            'price_per_person' => $validated['price_per_person'] ?? $pkg->price_per_person,
            'description' => $validated['description'] ?? null,
            'cover_image_url' => $validated['cover_image_url'] ?: $pkg->image_url,
            'status' => $validated['status'] ?? $event->status,
            'is_active' => $validated['is_active'] ?? $event->is_active,
        ]);

        ActivityLog::record('admin.event_updated', "Updated tour event {$event->title}.", $request->user(), 'TourEvent', $event->id);

        return $this->success($event->fresh('package:id,title,slug'), 'Tour event updated.');
    }

    public function deleteEvent(Request $request, TourEvent $event): JsonResponse
    {
        $title = $event->title;
        $event->delete();
        ActivityLog::record('admin.event_deleted', "Deleted tour event {$title}.", $request->user());

        return $this->success(null, 'Tour event deleted.');
    }

    public function preBookings(): JsonResponse
    {
        $items = PreBooking::query()
            ->with(['package:id,title,slug', 'user:id,name,email,phone'])
            ->latest()
            ->get();

        return $this->success($items, 'Pre-bookings fetched.');
    }

    public function updatePreBooking(Request $request, PreBooking $preBooking): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,contacted,converted,cancelled'],
        ]);

        $preBooking->update(['status' => $validated['status']]);
        ActivityLog::record('admin.prebooking_updated', "Updated pre-booking #{$preBooking->id} status to {$validated['status']}.", $request->user(), 'PreBooking', $preBooking->id);

        return $this->success($preBooking->fresh(['package:id,title,slug', 'user:id,name,email,phone']), 'Pre-booking updated.');
    }

    public function deletePreBooking(Request $request, PreBooking $preBooking): JsonResponse
    {
        $preBooking->delete();
        ActivityLog::record('admin.prebooking_deleted', "Deleted pre-booking #{$preBooking->id}.", $request->user());

        return $this->success(null, 'Pre-booking deleted.');
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'package_id' => ['required', 'integer', 'exists:packages,id'],
            'title' => ['required', 'string', 'max:180'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'meeting_point' => ['nullable', 'string', 'max:255'],
            'total_seats' => ['required', 'integer', 'min:1', 'max:500'],
            'price_per_person' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:20000'],
            'cover_image_url' => ['nullable', 'string', 'max:500'],
            'status' => ['nullable', 'in:upcoming,ongoing,completed,cancelled'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }

    private function validatePackage(Request $request): array
    {
        return $request->validate([
            'destination_id' => ['required', 'integer', 'exists:destinations,id'],
            'title' => ['required', 'string', 'max:180'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:60'],
            'price_per_person' => ['required', 'numeric', 'min:0'],
            'max_travelers' => ['required', 'integer', 'min:1', 'max:200'],
            'short_description' => ['required', 'string', 'max:500'],
            'full_description' => ['nullable', 'string', 'max:20000'],
            'location' => ['nullable', 'string', 'max:180'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'gallery' => ['nullable', 'array'],
            'itinerary' => ['nullable', 'array'],
            'inclusions' => ['nullable', 'array'],
            'exclusions' => ['nullable', 'array'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
