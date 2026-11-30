<?php

namespace App\Providers;

use App\Models\User;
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
        // Les administrateurs disposent de tous les droits ; null laisse les policies décider pour les autres.
        Gate::before(fn (User $user, string $ability) => $user->isAdmin() ? true : null);
    }
}
