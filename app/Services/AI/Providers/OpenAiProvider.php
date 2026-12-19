<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AiProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class OpenAiProvider implements AiProviderInterface
{
    public const DEFAULT_MODEL = 'gpt-4o';

    public function getProviderName(): string
    {
        return 'openai';
    }

    public function generateResponse(string $prompt, string $context, array $options = []): string
    {
        $apiKey = trim((string) ($options['api_key'] ?? config('services.openai.api_key', env('OPENAI_API_KEY', ''))));
        $model = trim((string) ($options['model_name'] ?? self::DEFAULT_MODEL)) ?: self::DEFAULT_MODEL;
        $temperature = (float) ($options['temperature'] ?? 0.30);
        $maxTokens = (int) ($options['max_tokens'] ?? 400);
        $locale = (string) ($options['locale'] ?? app()->getLocale());

        if ($apiKey === '') {
            return $this->buildGroundedFallback($prompt, $context, $locale);
        }

        $systemInstruction = $this->buildSystemPrompt($context, $locale);

        $response = Http::timeout(20)
            ->withToken($apiKey)
            ->acceptJson()
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => $systemInstruction,
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => $temperature,
                'max_tokens' => $maxTokens,
            ]);

        if ($response->failed()) {
            Log::warning('OpenAI API request failed', [
                'status' => $response->status(),
                'model' => $model,
                'error' => $response->json('error.message') ?? $response->body(),
            ]);

            throw new RuntimeException(
                $response->json('error.message') ?? 'OpenAI API request failed with status '.$response->status()
            );
        }

        $text = data_get($response->json(), 'choices.0.message.content');

        if (! is_string($text) || trim($text) === '') {
            throw new RuntimeException('OpenAI API returned an empty response.');
        }

        return trim($text);
    }

    protected function buildSystemPrompt(string $context, string $locale): string
    {
        $langHint = match ($locale) {
            'my' => 'Respond in Burmese (Myanmar) unless the user explicitly writes in another language.',
            'ko' => 'Respond in Korean unless the user explicitly writes in another language.',
            default => 'Respond in the same language the user used (English, Burmese, or Korean).',
        };

        return <<<PROMPT
You are the KM Explore Travel Concierge for our Myanmar ↔ South Korea cultural & destination comparison platform.
Keep answers concise (2–4 short paragraphs or bullet points), warm, and strictly grounded in the CONTEXT below.
{$langHint}
If a question is outside Myanmar/Korea travel or the provided context, politely guide the visitor back to KM Explore destinations, comparisons, and tours.

CONTEXT:
{$context}
PROMPT;
    }

    protected function buildGroundedFallback(string $prompt, string $context, string $locale): string
    {
        return app(\App\Services\AI\ContextRetrieverService::class)
            ->synthesizeLocalReply($prompt, $locale);
    }
}
