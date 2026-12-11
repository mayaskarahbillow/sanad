<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Distribution;
use App\Observers\AdminObserver;
use App\Observers\DistributionObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Admin::observe(AdminObserver::class);

        Distribution::observe(DistributionObserver::class);
    }
}