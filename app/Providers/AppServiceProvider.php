<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\SocialMedia;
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
        $socials = SocialMedia::orderBy('id', 'DESC')->get();
        $categories = Category::where('isActive', 1)->orderBy('created_at', 'ASC')->get();

        view()->share('global_social', $socials);
        view()->share('global_categories', $categories);
    }
}
