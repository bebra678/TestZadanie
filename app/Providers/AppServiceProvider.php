<?php

namespace App\Providers;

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
        // Проверяем, что шаблон app.blade.php используется для Inertia
        \Inertia\Inertia::version(function () {
            return md5_file(public_path('build/manifest.json'));
        });
    }
}
