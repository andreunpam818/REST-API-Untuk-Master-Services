<?php

namespace App\Providers;

use App\Models\Order;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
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
        Paginator::useBootstrapFive();

        /*
        Customers permision

        */

        Gate::define('view-customers', function ($user) {
            return in_array($user->role, ['admin', 'staff', 'manager']);
        });

        Gate::define('manage-customers', function ($user) {
            return in_array($user->role, ['admin', 'staff']);
        });

        Gate::define('delete-customers', function ($user) {
            return in_array($user->role, ['admin']);
        });

        /*
        Product permision

        */

        Gate::define('view-product', function ($user) {
            return in_array($user->role, ['admin', 'staff', 'manager']);
        });

        Gate::define('manage-product', function ($user) {
            return in_array($user->role, ['admin', 'staff']);
        });

        Gate::define('delete-product', function ($user) {
            return in_array($user->role, ['admin']);
        });

        /*
        Service permision

        */

        Gate::define('view-services', function ($user) {
            return in_array($user->role, ['admin', 'staff', 'manager']);
        });

        Gate::define('manage-services', function ($user) {
            return in_array($user->role, ['admin', 'staff']);
        });

        Gate::define('delete-services', function ($user) {
            return in_array($user->role, ['admin']);
        });

        /*
        Order permision

        */

        Gate::define('view-orders', function ($user) {
            return in_array($user->role, ['admin', 'staff', 'manager']);
        });

        Gate::define('manage-orders', function ($user) {
            return in_array($user->role, ['admin', 'staff']);
        });

        Gate::define('delete-orders', function ($user) {
            return in_array($user->role, ['admin']);
        });

        Gate::define('approve-order', function ($user, Order $order) {
            return $user->role === 'manager'
            && $order->total_price >= 1000000
            && $order->status === 'pending';
        });
    }
}
