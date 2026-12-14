<?php

use App\Http\Controllers\Api\AdminConsoleController;
use App\Http\Controllers\Api\AdminPromoController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\PublicFeatureController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\DestinationController;
use App\Http\Controllers\Api\V1\PackageController;
use App\Http\Controllers\Api\V1\PromoController;
use App\Http\Controllers\Api\V1\ReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/resend-verification', [AuthController::class, 'resendVerification']);
    Route::post('/google', [AuthController::class, 'google']);

    Route::middleware('auth.api')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::patch('/me', [AuthController::class, 'updateMe']);
        Route::post('/avatar', [AuthController::class, 'uploadAvatar']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::post('/activity/track', [PublicFeatureController::class, 'trackActivity'])->middleware('optional.auth.api');

Route::post('/promos/validate', [PromoController::class, 'validateCode'])->middleware('optional.auth.api');

Route::get('/dashboard', DashboardController::class)->middleware('auth.api');

Route::get('/bookings', [BookingController::class, 'index'])->middleware('optional.auth.api');
Route::post('/bookings', [BookingController::class, 'store'])->middleware('auth.api');

Route::get('/site-data', [PublicFeatureController::class, 'siteData']);
Route::post('/newsletter/subscribe', [PublicFeatureController::class, 'subscribeNewsletter'])->middleware('optional.auth.api');
Route::post('/contact', [PublicFeatureController::class, 'submitContact'])->middleware('optional.auth.api');
Route::post('/prebookings', [PublicFeatureController::class, 'storePreBooking'])->middleware('optional.auth.api');

Route::middleware('auth.api')->group(function (): void {
    Route::get('/wishlists', [PublicFeatureController::class, 'myWishlist']);
    Route::post('/wishlists/toggle', [PublicFeatureController::class, 'toggleWishlist']);
    Route::post('/uploads/image', [PublicFeatureController::class, 'uploadImage']);
});

Route::prefix('admin')->middleware(['auth.api', 'admin.api'])->group(function (): void {
    Route::get('/overview', [AdminConsoleController::class, 'overview']);
    Route::get('/tourists', [AdminConsoleController::class, 'tourists']);
    Route::get('/wishlists', [AdminConsoleController::class, 'wishlists']);
    Route::get('/subscribers', [AdminConsoleController::class, 'subscribers']);
    Route::delete('/subscribers/{subscriber}', [AdminConsoleController::class, 'deleteSubscriber']);

    Route::get('/bookings', [AdminConsoleController::class, 'bookings']);
    Route::patch('/bookings/{booking}', [AdminConsoleController::class, 'updateBookingStatus']);
    Route::get('/upcoming-tours', [AdminConsoleController::class, 'upcomingTours']);
    Route::get('/events', [AdminConsoleController::class, 'events']);
    Route::post('/events', [AdminConsoleController::class, 'storeEvent']);
    Route::patch('/events/{event}', [AdminConsoleController::class, 'updateEvent']);
    Route::delete('/events/{event}', [AdminConsoleController::class, 'deleteEvent']);
    Route::get('/prebookings', [AdminConsoleController::class, 'preBookings']);
    Route::patch('/prebookings/{preBooking}', [AdminConsoleController::class, 'updatePreBooking']);
    Route::delete('/prebookings/{preBooking}', [AdminConsoleController::class, 'deletePreBooking']);
    Route::get('/cancelled-bookings', [AdminConsoleController::class, 'cancelledBookings']);
    Route::patch('/bookings/{booking}/refund', [AdminConsoleController::class, 'processRefund']);

    Route::get('/destinations', [AdminConsoleController::class, 'destinations']);
    Route::post('/destinations', [AdminConsoleController::class, 'storeDestination']);
    Route::patch('/destinations/{destination}', [AdminConsoleController::class, 'updateDestination']);
    Route::delete('/destinations/{destination}', [AdminConsoleController::class, 'deleteDestination']);

    Route::get('/packages', [AdminConsoleController::class, 'packages']);
    Route::post('/packages', [AdminConsoleController::class, 'storePackage']);
    Route::patch('/packages/{package}', [AdminConsoleController::class, 'updatePackage']);
    Route::delete('/packages/{package}', [AdminConsoleController::class, 'deletePackage']);

    Route::get('/reviews', [AdminConsoleController::class, 'reviews']);
    Route::post('/reviews', [AdminConsoleController::class, 'storeReview']);
    Route::patch('/reviews/{review}', [AdminConsoleController::class, 'updateReview']);
    Route::delete('/reviews/{review}', [AdminConsoleController::class, 'deleteReview']);

    Route::get('/offers', [AdminConsoleController::class, 'offers']);
    Route::post('/offers', [AdminConsoleController::class, 'storeOffer']);
    Route::patch('/offers/{offer}', [AdminConsoleController::class, 'updateOffer']);
    Route::delete('/offers/{offer}', [AdminConsoleController::class, 'deleteOffer']);

    Route::get('/notices', [AdminConsoleController::class, 'notices']);
    Route::post('/notices', [AdminConsoleController::class, 'storeNotice']);
    Route::patch('/notices/{notice}', [AdminConsoleController::class, 'updateNotice']);
    Route::delete('/notices/{notice}', [AdminConsoleController::class, 'deleteNotice']);

    Route::get('/expenses', [AdminConsoleController::class, 'expenses']);
    Route::post('/expenses', [AdminConsoleController::class, 'storeExpense']);
    Route::delete('/expenses/{expense}', [AdminConsoleController::class, 'deleteExpense']);

    Route::get('/inquiries', [AdminConsoleController::class, 'inquiries']);
    Route::patch('/inquiries/{inquiry}', [AdminConsoleController::class, 'updateInquiry']);

    Route::get('/activity-logs', [AdminConsoleController::class, 'activityLogs']);

    Route::get('/media', [AdminConsoleController::class, 'mediaIndex']);
    Route::post('/media', [AdminConsoleController::class, 'mediaStore']);
    Route::patch('/media/{media}', [AdminConsoleController::class, 'mediaUpdate']);
    Route::delete('/media/{media}', [AdminConsoleController::class, 'mediaDestroy']);

    Route::get('/settings', [AdminConsoleController::class, 'settings']);
    Route::post('/settings', [AdminConsoleController::class, 'updateSettings']);
    Route::post('/settings/logo', [AdminConsoleController::class, 'uploadLogo']);
    Route::post('/settings/banner', [AdminConsoleController::class, 'uploadBanner']);
    Route::post('/settings/mobile-apk', [AdminConsoleController::class, 'uploadMobileApk']);

    Route::prefix('promos')->group(function (): void {
        Route::get('/', [AdminPromoController::class, 'index']);
        Route::get('/options', [AdminPromoController::class, 'options']);
        Route::post('/', [AdminPromoController::class, 'store']);
        Route::patch('/{promo}', [AdminPromoController::class, 'update']);
        Route::delete('/{promo}', [AdminPromoController::class, 'destroy']);
    });
});

Route::prefix('v1')->group(function (): void {
    Route::get('/health', fn () => response()->json([
        'success' => true,
        'message' => 'Traveler API v1 is healthy.',
        'data' => [
            'service' => config('app.name'),
            'version' => 'v1',
        ],
    ]));

    Route::get('/destinations', [DestinationController::class, 'index']);
    Route::get('/destinations/{slug}', [DestinationController::class, 'show']);

    Route::get('/packages', [PackageController::class, 'index']);
    Route::get('/packages/{slug}', [PackageController::class, 'show']);

    Route::get('/events', [PublicFeatureController::class, 'events']);
    Route::get('/events/{slug}', [PublicFeatureController::class, 'showEvent']);
    Route::get('/gallery', [PublicFeatureController::class, 'gallery']);

    Route::post('/promos/validate', [PromoController::class, 'validateCode'])
        ->middleware('optional.auth.api');

    Route::get('/bookings', [BookingController::class, 'index'])->middleware('optional.auth.api');
    Route::post('/bookings', [BookingController::class, 'store'])->middleware('auth.api');

    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::post('/reviews', [ReviewController::class, 'store'])->middleware('optional.auth.api');
});
