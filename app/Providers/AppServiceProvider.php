<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Training branches add bindings only when a design pressure requires them.
    }

    public function boot(): void
    {
        //
    }
}
