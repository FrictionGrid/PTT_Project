<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class AppServiceProvider extends ServiceProvider
{
   public function register(): void
    {
        //
    }

    
    public function boot(): void
    {
        $locale = Session::get('locale', config('app.locale'));

        if (in_array($locale, ['en', 'th'])) {
            App::setLocale($locale);
        }
    }
}
