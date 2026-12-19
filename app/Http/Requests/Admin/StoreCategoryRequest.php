<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::ADMIN;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category')?->id;

        return [
            'category_name' => ['required', 'string', 'max:100'],
            'category_slug' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'category_slug')->ignore($categoryId),
            ],
            'icon' => ['nullable', 'string', 'max:255'],
            'translations' => ['nullable', 'array'],
            'translations.*' => ['nullable', 'array'],
            'translations.*.*' => ['nullable', 'string'],
        ];
    }
}
