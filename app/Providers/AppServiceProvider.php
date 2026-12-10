<?php

namespace App\Providers;

use App\Models\Notice;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view): void {
            $req = request();
            if (! $req->attributes->has('_traveler_site_settings')) {
                $req->attributes->set('_traveler_site_settings', SiteSetting::getMap());
            }

            if (! $req->attributes->has('_traveler_active_notices')) {
                try {
                    $notices = Notice::query()
                        ->where('is_active', true)
                        ->where(function ($q): void {
                            $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                        })
                        ->latest()
                        ->take(5)
                        ->get();
                } catch (Throwable) {
                    $notices = collect();
                }
                $req->attributes->set('_traveler_active_notices', $notices);
            }

            $view->with('siteSettings', $req->attributes->get('_traveler_site_settings'));
            $view->with('activeNotices', $req->attributes->get('_traveler_active_notices'));
        });
    }
}
