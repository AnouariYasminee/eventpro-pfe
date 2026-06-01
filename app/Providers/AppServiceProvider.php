<?php

namespace App\Providers;

use App\Models\Publication;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Service;
use App\Observers\ReviewObserver;
use App\Policies\PublicationPolicy;
use App\Policies\ReservationPolicy;
use App\Policies\ReviewPolicy;
use App\Policies\ServicePolicy;
use App\Services\MediaHashService;     // ← ajouter
use App\Services\PaymentService;
use App\Services\ReservationService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ReservationService::class);
        $this->app->singleton(PaymentService::class);
        $this->app->singleton(MediaHashService::class);
    }

    public function boot(): void
    {
        Review::observe(ReviewObserver::class);

        Gate::policy(Service::class,     ServicePolicy::class);
        Gate::policy(Reservation::class, ReservationPolicy::class);
        Gate::policy(Review::class,      ReviewPolicy::class);
    }
}