<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        // Configura la paginazione per usare Bootstrap
        Paginator::useBootstrap();

        // Condividi le categorie con tutte le view se la tabella esiste
        if (Schema::hasTable('categories')) { 
            View::share('categories', Category::orderBy('name')->get());
        }
    }
}