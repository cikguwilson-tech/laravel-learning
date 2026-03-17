<?php

namespace App\Providers;

use App\services\MessageServiceInterface;
use App\Services\SingletonMessageSerice;
use App\services\StandardMessageService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Transient Binding
        $this->app->bind('standard.message',StandardMessageService::class);

        // Singleton Binding
        $this->app->singleton('singleton.message',SingletonMessageSerice::class);

        // Interface Binding (default uses Standard)
        $this->app->bind(MessageServiceInterface::class, StandardMessageService::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
