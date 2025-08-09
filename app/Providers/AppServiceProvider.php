<?php

namespace App\Providers;

use App\Models\Navbar;
use App\Models\NavbarItem;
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
    public function boot()
    {
        view()->composer('partials.header', function ($view) {
            \Log::info('View composer for partials.header triggered');
            $navbar = Navbar::first();
            $menuItems = NavbarItem::with(['parent', 'children'])
                ->whereNull('parent_id')
                ->where('is_active', 1)
                ->orderBy('order')
                ->get();
            \Log::info('Navigation data: ', ['navbar' => $navbar ? $navbar->toArray() : null, 'menuItems' => $menuItems->toArray()]);
            $view->with(compact('navbar', 'menuItems'));
        });
    }
}
