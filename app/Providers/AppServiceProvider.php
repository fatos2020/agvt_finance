<?php

namespace App\Providers;

use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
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
        View::composer('*', function ($view) {
            $view->with('Auth::user()');
            $view->with('plans', Plan::all());
            //$view->with('activeSubscription', Auth::user() ? Auth::user()->activeSubscription() : null);
            $view->with('activeSubscription', Auth::user() ? Auth::user()->activeSubscription() : null);
        });

        // $activeSubscription = Subscription::where('status', 'STATUS_ACTIF')->first();

        /*view()->share('activeSubscription', Auth::user() ? Auth::user()->$activeSubscription : null); */
    }
}
