<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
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
        // Alias pertama
        Blade::component('layouts.mentor', 'mentor-layout');

        // Alias kedua (untuk file yang sama)
        Blade::component('layouts.managecourse', 'managecourse-layout');
    }
}
