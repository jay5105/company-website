<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
    }
}
