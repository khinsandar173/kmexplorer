<?php

namespace App\Services\AI\Contracts;

interface AiProviderInterface
{
    /**
     * Generate an AI response given a user prompt, compact RAG context, and runtime options.
     *
     * @param  array<string, mixed>  $options
     */
    public function generateResponse(string $prompt, string $context, array $options = []): string;

    /**
     * Return the canonical provider identifier ('gemini' or 'openai').
     */
    public function getProviderName(): string;
}
