<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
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
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::define('manage-admins', fn (User $user): bool => $user->isSuperadmin());
        Gate::define('delete-content', fn (User $user): bool => $user->isSuperadmin());

        View::composer(['partials.header', 'partials.footer'], function ($view): void {
            $view->with(
                'galleryProducts',
                Product::query()
                    ->where('show_in_nav', true)
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get()
            );
        });
    }
}
