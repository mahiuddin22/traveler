<?php

use App\Http\Controllers\Api\AdminPromoController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\DestinationController;
use App\Http\Controllers\Api\V1\PackageController;
use App\Http\Controllers\Api\V1\PromoController;
use App\Http\Controllers\Api\V1\ReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/google', [AuthController::class, 'google']);

    Route::middleware('auth.api')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::patch('/me', [AuthController::class, 'updateMe']);
    });
});

Route::post('/promos/validate', [PromoController::class, 'validateCode'])
    ->middleware('optional.auth.api');

Route::get('/dashboard', DashboardController::class)
    ->middleware('auth.api');

Route::get('/bookings', [BookingController::class, 'index'])
    ->middleware('optional.auth.api');
Route::post('/bookings', [BookingController::class, 'store'])
    ->middleware('optional.auth.api');

Route::prefix('admin/promos')
    ->middleware(['auth.api', 'admin.api'])
    ->group(function (): void {
        Route::get('/', [AdminPromoController::class, 'index']);
        Route::get('/options', [AdminPromoController::class, 'options']);
        Route::post('/', [AdminPromoController::class, 'store']);
        Route::patch('/{promo}', [AdminPromoController::class, 'update']);
        Route::delete('/{promo}', [AdminPromoController::class, 'destroy']);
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

    Route::post('/promos/validate', [PromoController::class, 'validateCode'])
        ->middleware('optional.auth.api');

    Route::get('/bookings', [BookingController::class, 'index'])
        ->middleware('optional.auth.api');
    Route::post('/bookings', [BookingController::class, 'store'])
        ->middleware('optional.auth.api');

    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::post('/reviews', [ReviewController::class, 'store'])
        ->middleware('optional.auth.api');
});
