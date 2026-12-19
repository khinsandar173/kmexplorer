<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAiSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::ADMIN;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'active_provider' => ['required', 'string', Rule::in(['gemini', 'openai'])],
            'providers' => ['required', 'array'],
            'providers.gemini.model_name' => ['required', 'string', 'max:100'],
            'providers.gemini.api_key' => ['nullable', 'string', 'max:500'],
            'providers.gemini.temperature' => ['required', 'numeric', 'min:0', 'max:2'],
            'providers.gemini.max_tokens' => ['required', 'integer', 'min:64', 'max:4096'],
            'providers.openai.model_name' => ['required', 'string', 'max:100'],
            'providers.openai.api_key' => ['nullable', 'string', 'max:500'],
            'providers.openai.temperature' => ['required', 'numeric', 'min:0', 'max:2'],
            'providers.openai.max_tokens' => ['required', 'integer', 'min:64', 'max:4096'],
        ];
    }
}
