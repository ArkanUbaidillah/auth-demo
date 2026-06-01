<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // <-- Tambah baris ini jika belum ada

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
        // Paksa aplikasi menggunakan HTTPS jika variabel FORCE_HTTPS bernilai true
        if (env('FORCE_HTTPS', false)) {
            URL::forceScheme('https');
        }
    }
}