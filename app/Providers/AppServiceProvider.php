<?php

namespace App\Providers;

use App\Models\Role;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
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
        // Only share roles if the table exists (prevents migration errors)
        if (Schema::hasTable('roles')) {
            View::share('roles', Role::all());
        }
    }
}
