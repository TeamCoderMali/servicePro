<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Domain\Utilisateur\Repositories\UtilisateurRepositoryInterface::class,
            \App\Infrastructure\Repositories\UtilisateurRepository::class
        );

        $this->app->bind(
            \App\Domain\Reservation\Repositories\ReservationRepositoryInterface::class,
            \App\Infrastructure\Repositories\ReservationRepository::class
        );

        $this->app->bind(
            \App\Domain\Service\Repositories\ServiceRepositoryInterface::class,
            \App\Infrastructure\Repositories\ServiceRepository::class
        );

        $this->app->bind(
            \App\Domain\Paiement\Repositories\PaiementRepositoryInterface::class,
            \App\Infrastructure\Repositories\PaiementRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
