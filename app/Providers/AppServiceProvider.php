<?php

namespace App\Providers;

use App\Models\ContactSubmission;
use App\Models\HumanRequest;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });

        View::composer('admin.*', function ($view) {
            $view->with('pendingHumanRequests', HumanRequest::where('status', 'pending')->count());
            $view->with('unreadContacts', ContactSubmission::where('is_read', false)->count());
            $view->with('adminUser', auth()->user());
        });
    }
}
