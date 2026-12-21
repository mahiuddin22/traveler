<?php

use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Web\BkashController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\SslCommerzController;
use App\Models\Destination;
use App\Models\MediaItem;
use App\Models\Package;
use App\Models\TourEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::view('/login', 'auth.login')->name('login');
Route::get('/auth/google', [ApiAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/redirect', [ApiAuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [ApiAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::get('/email/verify/{id}/{hash}', [ApiAuthController::class, 'verifyEmail'])->middleware('signed')->name('verification.verify');

Route::prefix('payment/sslcommerz')->name('sslcommerz.')->group(function () {
    Route::get('/checkout', [SslCommerzController::class, 'checkout'])->name('checkout');
    Route::match(['get', 'post'], '/success', [SslCommerzController::class, 'success'])->name('success');
    Route::match(['get', 'post'], '/fail', [SslCommerzController::class, 'fail'])->name('fail');
    Route::match(['get', 'post'], '/cancel', [SslCommerzController::class, 'cancel'])->name('cancel');
});
Route::prefix('payment/bkash')->name('bkash.')->group(function () {
    Route::get('/checkout', [BkashController::class, 'checkout'])->name('checkout');
    Route::get('/callback', [BkashController::class, 'callback'])->name('callback');
    Route::match(['get', 'post'], '/success', [BkashController::class, 'success'])->name('success');
    Route::match(['get', 'post'], '/cancel', [BkashController::class, 'cancel'])->name('cancel');
});
Route::view('/dashboard', 'dashboard')->middleware('user.web')->name('dashboard');
Route::get('/admin/{tab?}', function (?string $tab = null) {
    return view('admin.index', ['initialAdminTab' => $tab]);
})->where('tab', '[a-z0-9_-]+')->middleware('admin.web')->name('admin');

Route::get('/gallery', function () {
    $mediaItems = MediaItem::query()
        ->where('show_on_frontend', true)
        ->latest()
        ->paginate(20);

    return view('gallery.index', compact('mediaItems'));
})->name('gallery');

Route::get('/destinations', function () {
    $destinations = Destination::query()
        ->withCount('packages')
        ->orderByDesc('is_featured')
        ->orderBy('name')
        ->paginate(8);

    return view('destinations.index', compact('destinations'));
})->name('destinations.index');

Route::get('/destinations/{slug}', function (string $slug) {
    $destination = Destination::query()
        ->with(['packages' => fn ($q) => $q->where('is_active', true)->withAvg('reviews', 'rating')->withCount('reviews')])
        ->where('slug', $slug)
        ->firstOrFail();

    return view('destinations.show', compact('destination'));
})->name('destinations.show');

Route::get('/packages', function () {
    $packages = Package::query()
        ->with([
            'destination',
            'tourEvents' => fn ($q) => $q->where('is_active', true)
                ->where('status', '!=', 'cancelled')
                ->where('starts_at', '>=', now()->startOfDay())
                ->orderBy('starts_at'),
        ])
        ->withAvg('reviews', 'rating')
        ->withCount('reviews')
        ->where('is_active', true)
        ->orderBy('price_per_person')
        ->paginate(9);

    return view('packages.index', compact('packages'));
})->name('packages.index');

Route::get('/packages/{slug}', function (string $slug) {
    $package = Package::query()
        ->with([
            'destination',
            'reviews' => fn ($q) => $q->with('user:id,name,avatar_url')->latest(),
            'limitedOffers' => fn ($q) => $q->where('is_active', true)->where('ends_at', '>', now()),
            'tourEvents' => fn ($q) => $q->withSum(['bookings as booked_travelers' => fn ($b) => $b->where('status', '!=', 'cancelled')], 'travelers_count')
                ->where('is_active', true)
                ->where('status', '!=', 'cancelled')
                ->where('starts_at', '>=', now()->startOfDay())
                ->orderBy('starts_at'),
        ])
        ->withAvg('reviews', 'rating')
        ->withCount('reviews')
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    return view('packages.show', compact('package'));
})->name('packages.show');

Route::get('/privacy-policy', function () {
    return view('pages.legal', ['type' => 'privacy']);
})->name('privacy.policy');

Route::get('/terms-and-conditions', function () {
    return view('pages.legal', ['type' => 'terms']);
})->name('terms.conditions');

Route::get('/events', function () {
    $tourEvents = TourEvent::query()
        ->with(['package.destination'])
        ->withSum(['bookings as booked_travelers' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'travelers_count')
        ->withSum(['bookings as cancelled_travelers' => fn ($q) => $q->where('status', 'cancelled')], 'travelers_count')
        ->where('is_active', true)
        ->where('status', '!=', 'cancelled')
        ->where('starts_at', '>=', now()->startOfDay())
        ->orderBy('starts_at')
        ->paginate(9);

    return view('events.index', compact('tourEvents'));
})->name('events.index');

Route::get('/events/{slug}', function (string $slug) {
    $event = TourEvent::query()
        ->with(['package.destination', 'package.reviews' => fn ($q) => $q->with('user:id,name,avatar_url')->latest()])
        ->withSum(['bookings as booked_travelers' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'travelers_count')
        ->withSum(['bookings as cancelled_travelers' => fn ($q) => $q->where('status', 'cancelled')], 'travelers_count')
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    return view('events.show', compact('event'));
})->name('events.show');

Route::get('/search', function (Request $request) {
    $q = trim((string) $request->query('q', ''));
    $date = trim((string) $request->query('date', ''));
    $guests = max(1, (int) $request->query('guests', 1));

    $eventsQuery = TourEvent::query()
        ->with(['package.destination'])
        ->withSum(['bookings as booked_travelers' => fn ($b) => $b->where('status', '!=', 'cancelled')], 'travelers_count')
        ->withSum(['bookings as cancelled_travelers' => fn ($b) => $b->where('status', 'cancelled')], 'travelers_count')
        ->where('is_active', true)
        ->where('status', '!=', 'cancelled')
        ->orderBy('starts_at');

    if ($q !== '') {
        $eventsQuery->where(function ($sub) use ($q): void {
            $sub->where('title', 'like', "%{$q}%")
                ->orWhere('meeting_point', 'like', "%{$q}%")
                ->orWhereHas('package', function ($pq) use ($q): void {
                    $pq->where('title', 'like', "%{$q}%")
                        ->orWhere('location', 'like', "%{$q}%")
                        ->orWhereHas('destination', fn ($dq) => $dq->where('name', 'like', "%{$q}%"));
                });
        });
    }

    if ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $eventsQuery->whereDate('starts_at', $date);
    } else {
        $eventsQuery->where('starts_at', '>=', now()->startOfDay());
    }

    $events = $eventsQuery->get()->filter(function (TourEvent $ev) use ($guests) {
        $remaining = max(0, (int) $ev->total_seats - (int) ($ev->booked_travelers ?? 0));
        return $remaining >= $guests;
    })->values();

    $packagesQuery = Package::query()
        ->with([
            'destination',
            'tourEvents' => fn ($q) => $q->where('is_active', true)
                ->where('status', '!=', 'cancelled')
                ->where('starts_at', '>=', now()->startOfDay())
                ->orderBy('starts_at'),
        ])
        ->withAvg('reviews', 'rating')
        ->withCount('reviews')
        ->where('is_active', true)
        ->where('max_travelers', '>=', $guests)
        ->orderBy('price_per_person');

    if ($q !== '') {
        $packagesQuery->where(function ($sub) use ($q): void {
            $sub->where('title', 'like', "%{$q}%")
                ->orWhere('short_description', 'like', "%{$q}%")
                ->orWhere('location', 'like', "%{$q}%")
                ->orWhereHas('destination', fn ($dq) => $dq->where('name', 'like', "%{$q}%"));
        });
    }

    $packages = $packagesQuery->get();

    return view('pages.search', compact('events', 'packages', 'q', 'date', 'guests'));
})->name('search');
