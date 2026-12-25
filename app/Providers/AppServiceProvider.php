<?php

namespace App\Providers;

use App\Models\InstitutionProfile;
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
        app()->setLocale('id');

        View::composer('layouts.app', function ($view): void {
            $view->with('siteProfile', InstitutionProfile::current());
        });
    }
}
