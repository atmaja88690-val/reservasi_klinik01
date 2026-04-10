<?php

namespace App\Providers;

use App\Events\AppointmentStatusChanged;
use App\Listeners\SendAppointmentNotification;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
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
        Event::listen(AppointmentStatusChanged::class, SendAppointmentNotification::class);
        Paginator::defaultView('pagination::bootstrap-5');
    }
}
