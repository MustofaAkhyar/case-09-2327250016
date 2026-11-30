<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Mendaftarkan layanan aplikasi.
     */
    public function register(): void
    {
        //
    }

    /**
     * Konfigurasi awal aplikasi.
     */
    public function boot(): void
    {
        // Gunakan tampilan pagination Bootstrap 5
        Paginator::useBootstrapFive();
    }
}
