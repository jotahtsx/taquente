<?php

namespace App\Providers;

use App\Models\Category;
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
        View::composer('partials.header', function ($view) {
            $menuCategories = Category::where('show_on_home', true)
                ->orderBy('id')
                ->take(10)
                ->get();

            $view->with('menuCategories', $menuCategories);
        });
    }
}
