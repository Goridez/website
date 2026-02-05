<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; 
use Illuminate\Support\Facades\DB;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
          View::composer('*', function ($view) {
            $contactcount = DB::table('contact')->where('label', 'unread')->count();
            $view->with('contactcount', $contactcount);
        });
    }
}
