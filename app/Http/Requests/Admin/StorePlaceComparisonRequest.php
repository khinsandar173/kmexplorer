<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlaceComparisonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::ADMIN;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'place_a_id' => [
                'required',
                'integer',
                Rule::exists('places', 'id'),
                'different:place_b_id',
            ],
            'place_b_id' => [
                'required',
                'integer',
                Rule::exists('places', 'id'),
            ],
            'comparison_title' => ['required', 'string', 'max:255'],
            'similarity_reason' => ['required', 'string'],
            'historical_context' => ['nullable', 'string'],
            'climate_a_summary' => ['nullable', 'string', 'max:1000'],
            'climate_a_season' => ['nullable', 'string', 'max:255'],
            'climate_b_summary' => ['nullable', 'string', 'max:1000'],
            'climate_b_season' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'translations' => ['nullable', 'array'],
            'translations.*' => ['nullable', 'array'],
            'translations.*.*' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'place_a_id.different' => 'Choose two different places.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }

    public function comparisonAttributes(): array
    {
        $data = $this->validated();
        unset(
            $data['climate_a_summary'],
            $data['climate_a_season'],
            $data['climate_b_summary'],
            $data['climate_b_season'],
            $data['translations'],
        );

        $data['climate_info'] = $this->buildClimateInfo();

        return $data;
    }

    public function buildClimateInfo(): ?array
    {
        $leftSummary = trim((string) $this->input('climate_a_summary'));
        $leftSeason = trim((string) $this->input('climate_a_season'));
        $rightSummary = trim((string) $this->input('climate_b_summary'));
        $rightSeason = trim((string) $this->input('climate_b_season'));

        if ($leftSummary === '' && $leftSeason === '' && $rightSummary === '' && $rightSeason === '') {
            return null;
        }

        return [
            'a' => [
                'summary' => $leftSummary ?: null,
                'best_season' => $leftSeason ?: null,
            ],
            'b' => [
                'summary' => $rightSummary ?: null,
                'best_season' => $rightSeason ?: null,
            ],
        ];
    }
}
