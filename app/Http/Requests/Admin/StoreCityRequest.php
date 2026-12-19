<?php

namespace App\Http\Requests\Admin;

use App\Enums\Country;
use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::ADMIN;
    }

    public function rules(): array
    {
        return [
            'city_name' => ['required', 'string', 'max:100'],
            'country' => ['required', Rule::enum(Country::class)],
            'has_airport' => ['nullable', 'boolean'],
            'translations' => ['nullable', 'array'],
            'translations.*' => ['nullable', 'array'],
            'translations.*.*' => ['nullable', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'has_airport' => $this->boolean('has_airport'),
        ]);
    }
}
