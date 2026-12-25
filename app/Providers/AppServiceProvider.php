<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Seluruh pesan validasi dan format tanggal memakai bahasa Indonesia.
        App::setLocale('id');
    }
}
