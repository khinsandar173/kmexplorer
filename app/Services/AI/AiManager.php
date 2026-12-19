<?php

namespace App\Services\AI;

use App\Models\AiSetting;
use App\Services\AI\Contracts\AiProviderInterface;
use App\Services\AI\Providers\GeminiProvider;
use App\Services\AI\Providers\OpenAiProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

class AiManager implements AiProviderInterface
{
    /**
     * @var array<string, AiProviderInterface>
     */
    protected array $providers = [];

    public function __construct(
        GeminiProvider $geminiProvider,
        OpenAiProvider $openAiProvider,
    ) {
        $this->registerProvider($geminiProvider);
        $this->registerProvider($openAiProvider);
    }

    public function registerProvider(AiProviderInterface $provider): void
    {
        $this->providers[$provider->getProviderName()] = $provider;
    }

    public function resolveProvider(?string $providerName = null): AiProviderInterface
    {
        $setting = $this->getActiveSetting();
        $name = strtolower($providerName ?? ($setting['provider'] ?? AiSetting::PROVIDER_GEMINI));

        if (! isset($this->providers[$name])) {
            throw new InvalidArgumentException("Unsupported AI provider [{$name}].");
        }

        return $this->providers[$name];
    }

    public function getProviderName(): string
    {
        return $this->resolveProvider()->getProviderName();
    }

    /**
     * Generate a response using the currently active provider and cached DB settings.
     *
     * @param  array<string, mixed>  $options
     */
    public function generateResponse(string $prompt, string $context, array $options = []): string
    {
        return $this->dispatch($prompt, $context, $options)['reply'];
    }

    /**
     * Dispatch the prompt to the active provider and return reply + metadata.
     *
     * @param  array<string, mixed>  $options
     * @return array{reply: string, provider_used: string, model_used: string}
     */
    public function dispatch(string $prompt, string $context, array $options = []): array
    {
        $setting = $this->getActiveSetting();
        $provider = $this->resolveProvider($options['provider'] ?? ($setting['provider'] ?? null));

        $mergedOptions = array_merge([
            'model_name' => $setting['model_name'] ?? ($provider->getProviderName() === 'openai' ? OpenAiProvider::DEFAULT_MODEL : GeminiProvider::DEFAULT_MODEL),
            'api_key' => $setting['api_key'] ?? null,
            'temperature' => $setting['temperature'] ?? 0.30,
            'max_tokens' => $setting['max_tokens'] ?? 400,
            'locale' => app()->getLocale(),
        ], $options);

        $reply = $provider->generateResponse($prompt, $context, $mergedOptions);

        return [
            'reply' => $reply,
            'provider_used' => $provider->getProviderName(),
            'model_used' => (string) $mergedOptions['model_name'],
        ];
    }

    /**
     * Retrieve the active provider configuration from cache or database.
     *
     * @return array{provider: string, model_name: string, api_key: ?string, temperature: float, max_tokens: int}
     */
    public function getActiveSetting(): array
    {
        return Cache::rememberForever(AiSetting::CACHE_KEY, function (): array {
            if (Schema::hasTable('ai_settings')) {
                $active = AiSetting::query()
                    ->where('is_active', true)
                    ->first()
                    ?? AiSetting::query()->orderBy('id')->first();

                if ($active !== null) {
                    return [
                        'provider' => $active->provider,
                        'model_name' => $active->model_name,
                        'api_key' => $active->api_key,
                        'temperature' => (float) $active->temperature,
                        'max_tokens' => (int) $active->max_tokens,
                    ];
                }
            }

            return [
                'provider' => AiSetting::PROVIDER_GEMINI,
                'model_name' => GeminiProvider::DEFAULT_MODEL,
                'api_key' => env('GEMINI_API_KEY'),
                'temperature' => 0.30,
                'max_tokens' => 400,
            ];
        });
    }

    public function clearCache(): void
    {
        Cache::forget(AiSetting::CACHE_KEY);
    }
}
