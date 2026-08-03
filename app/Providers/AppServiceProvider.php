<?php

namespace App\Providers;

use App\Models\Item;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Item::observe(\App\Observers\ItemObserver::class);
        // Register Rental observer to send notifications on status changes
        \App\Models\Rental::observe(\App\Observers\RentalObserver::class);

        $this->app->booted(function () {
            $schedule = $this->app->make(\Illuminate\Console\Scheduling\Schedule::class);
            $schedule->command('app:check-premium-status')->daily();
        });
    }
}
