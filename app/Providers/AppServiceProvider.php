<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use App\Helpers\TitleHelper;
use App\Helpers\SeoHelper;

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
        // Custom Blade directive for optimized images with lazy loading and caching
        Blade::directive('optimizedImage', function ($expression) {
            return "<?php echo \App\Helpers\ImageOptimizer::render($expression); ?>";
        });
        
        // Share title helper with all views
        view()->composer('*', function ($view) {
            $view->with('pageTitle', TitleHelper::getPageTitle());
            $view->with('pageDescription', TitleHelper::getPageDescription());
            $view->with('canonicalUrl', SeoHelper::getCanonicalUrl());
            $view->with('structuredData', SeoHelper::getStructuredData());
        });
    }
}
