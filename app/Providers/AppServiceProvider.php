<?php

namespace App\Providers;

use App\Models\Order;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function ($view) {
            $cartCount = 0;
            if (Auth::check() && Auth::user()->isCustomer()) {
                $cartCount = Auth::user()->cartItemCount();
            }
            $view->with('navCartCount', $cartCount);
        });

        View::composer('layouts.admin', function ($view) {
            $pendingVerificationCount = 0;
            if (Auth::check() && Auth::user()->isAdmin()) {
                $pendingVerificationCount = Order::where('status', Order::STATUS_PENDING_VERIFICATION)->count();
            }
            $view->with('sidebarPendingVerifyCount', $pendingVerificationCount);
        });
    }
}
