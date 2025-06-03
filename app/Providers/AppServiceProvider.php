<?php

namespace App\Providers;

use App\Models\Staff;
use App\Models\FeeCollection;
use App\Observers\StaffObserver;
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
        Staff::observe(StaffObserver::class);

        View::composer('*', function ($view) {
            $totalFeesCollected = FeeCollection::where('status', 'Paid')->sum('fee_amount');
            $view->with('totalFeesCollected', $totalFeesCollected);
        });
    }
}
