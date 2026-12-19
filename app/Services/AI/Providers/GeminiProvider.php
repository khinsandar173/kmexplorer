<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AiProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiProvider implements AiProviderInterface
{
    public const DEFAULT_MODEL = 'gemini-3.8-flash';

    public function getProviderName(): string
    {
        return 'gemini';
    }

    public function generateResponse(string $prompt, string $context, array $options = []): string
    {
        $apiKey = trim((string) ($options['api_key'] ?? config('services.gemini.api_key', env('GEMINI_API_KEY', ''))));
        $model = trim((string) ($options['model_name'] ?? self::DEFAULT_MODEL)) ?: self::DEFAULT_MODEL;
        $temperature = (float) ($options['temperature'] ?? 0.30);
        $maxTokens = (int) ($options['max_tokens'] ?? 400);
        $locale = (string) ($options['locale'] ?? app()->getLocale());

        if ($apiKey === '') {
            return $this->buildGroundedFallback($prompt, $context, $locale);
        }

        $systemInstruction = $this->buildSystemPrompt($context, $locale);

        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
            urlencode($model),
            urlencode($apiKey)
        );

        $response = Http::timeout(20)
            ->acceptJson()
            ->post($endpoint, [
                'systemInstruction' => [
                    'parts' => [
                        ['text' => $systemInstruction],
                    ],
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => $temperature,
                    'maxOutputTokens' => $maxTokens,
                ],
            ]);

        if ($response->failed()) {
            Log::warning('Gemini API request failed', [
                'status' => $response->status(),
                'model' => $model,
                'error' => $response->json('error.message') ?? $response->body(),
            ]);

            throw new RuntimeException(
                $response->json('error.message') ?? 'Gemini API request failed with status '.$response->status()
            );
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text');

        if (! is_string($text) || trim($text) === '') {
            throw new RuntimeException('Gemini API returned an empty response.');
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
