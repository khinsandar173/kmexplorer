<?php

namespace App\Providers;

use App\Services\AI\AiManager;
use App\Services\AI\ContextRetrieverService;
use App\Services\AI\Contracts\AiProviderInterface;
use App\Services\AI\Providers\GeminiProvider;
use App\Services\AI\Providers\OpenAiProvider;
use Illuminate\Support\ServiceProvider;

class AiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(GeminiProvider::class);
        $this->app->singleton(OpenAiProvider::class);
        $this->app->singleton(ContextRetrieverService::class);

        $this->app->singleton(AiManager::class, function ($app) {
            return new AiManager(
                $app->make(GeminiProvider::class),
                $app->make(OpenAiProvider::class),
            );
        });

        $this->app->bind(AiProviderInterface::class, function ($app) {
            return $app->make(AiManager::class)->resolveProvider();
        });
    }
}
