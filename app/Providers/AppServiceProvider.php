<?php
namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Share top-level categories with the main layout's nav on every page.
        // Guarded so artisan commands (migrate, key:generate, …) work before
        // the categories table exists.
        View::composer('layouts.app', function ($view) {
            $navCategories = Schema::hasTable('categories')
                ? Category::active()->whereNull('parent_id')->orderBy('sort_order')->get()
                : collect();
            $view->with('navCategories', $navCategories);
        });
    }
}
