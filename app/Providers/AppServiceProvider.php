<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('*', function ($view) {
            static $sharedProfile = false;

            if ($sharedProfile === false) {
                try {
                    $sharedProfile = Schema::hasTable('company_profiles')
                        ? CompanyProfile::first()
                        : null;
                } catch (\Throwable $e) {
                    $sharedProfile = null;
                }
            }

            $view->with('companyProfile', $sharedProfile);
        });
    }
}
