<?php
namespace App\Providers;

use App\Models\Kendaraan;
use App\Policies\KendaraanPolicy;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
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
        Gate::policy(Kendaraan::class, KendaraanPolicy::class);

        Event::listen(
            Login::class,
            \App\Listeners\PreventBannedLogin::class
        );
    }
}
