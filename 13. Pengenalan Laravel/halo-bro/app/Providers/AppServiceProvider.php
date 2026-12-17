<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Tidak ada binding khusus pada tugas pengenalan ini.
    }

    public function boot(): void
    {
        // Tidak ada konfigurasi tambahan pada tugas pengenalan ini.
    }
}
