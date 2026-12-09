<?php

use App\Http\Controllers\Web\HomeController;
use App\Models\Package;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::view('/login', 'auth.login')->name('login');
Route::view('/dashboard', 'dashboard')->name('dashboard');
Route::view('/admin', 'admin.index')->name('admin');

Route::get('/packages/{slug}', function (string $slug) {
    $package = Package::query()
        ->with('destination')
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    return view('packages.show', compact('package'));
})->name('packages.show');
