<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\AI\AiProviderInterface;
use App\Services\AI\OpenAiProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AiProviderInterface::class, OpenAiProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
