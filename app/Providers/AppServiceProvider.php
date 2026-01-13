<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Daftarkan service aplikasi
     */
    public function register(): void
    {
        //
    }

    /**
     * Jalankan service aplikasi
     */
    public function boot(): void
    {
        // Force HTTPS untuk semua URL generation
        // Uncomment baris berikut jika aplikasi berjalan di production dengan HTTPS
        // URL::forceScheme('https');
        
        // Atau gunakan conditional berdasarkan environment
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
