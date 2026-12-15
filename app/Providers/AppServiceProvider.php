<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\HeroShowcase;
use App\Services\Payment\PaymentManager;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(CartService::class, fn ($app) => new CartService($app['session.store']));
        $this->app->singleton(PaymentManager::class);
    }

    public function boot(): void
    {
        Carbon::setLocale('fr');
        Paginator::defaultView('vendor.pagination.tailwind');

        Gate::define('access-admin', fn (User $user) => $user->isAdmin());

        $this->configureRateLimiting();

        View::composer(['layouts.app', 'layouts.admin', 'layouts.partials.*'], function ($view) {
            $view->with('cartCount', app(CartService::class)->count());
            $view->with('navCategories', once(fn () => Category::ordered()->get(['id', 'name', 'slug'])));
        });

        // Pièces du hero interactif de la page d'accueil (données réelles du catalogue).
        View::composer('home', fn ($view) => $view->with('heroItems', app(HeroShowcase::class)->items()));

        View::composer('layouts.admin', function ($view) {
            $view->with('unreadMessages', ContactMessage::unread()->count());
        });
    }

    private function configureRateLimiting(): void
    {
        $key = fn (Request $request) => $request->user()?->id ?: $request->ip();

        RateLimiter::for('cart', fn (Request $r) => Limit::perMinute(60)->by($key($r)));
        RateLimiter::for('checkout', fn (Request $r) => Limit::perMinute(10)->by($key($r)));
        RateLimiter::for('tracking', fn (Request $r) => Limit::perMinute(10)->by($r->ip()));
        RateLimiter::for('newsletter', fn (Request $r) => Limit::perMinute(5)->by($r->ip()));
        RateLimiter::for('contact', fn (Request $r) => [
            Limit::perMinute(3)->by($r->ip()),
            Limit::perDay(20)->by($r->ip()),
        ]);
    }
}
