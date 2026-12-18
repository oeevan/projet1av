<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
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
        // En dev, un N+1 oublié lève une exception au lieu de passer inaperçu
        Model::preventLazyLoading(! app()->isProduction());

        // Règle d'autorisation « admin » : utilisée par can:admin et @can('admin')
        Gate::define('admin', fn (User $user) => $user->is_admin);
    }
}
