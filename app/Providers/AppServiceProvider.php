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
        // Kategori untuk dropdown navigasi dan tautan footer.
        View::composer(
            ['partials.navbar', 'partials.footer'],
            function ($view): void {
                $view->with(
                    'navCategories',
                    Category::active()->get(['id', 'nama', 'slug'])
                );
            }
        );
    }
}
