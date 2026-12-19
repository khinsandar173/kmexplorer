<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use App\Models\Place;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class TourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::ADMIN;
    }

    protected function tourRules(?int $tourId = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('tours', 'slug')->ignore($tourId),
            ],
            'description' => ['nullable', 'string'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:30'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'max_guests' => ['required', 'integer', 'min:1', 'max:30'],
            'is_published' => ['sometimes', 'boolean'],
            'stops' => ['required', 'array', 'min:1', 'max:20'],
            'stops.*.day_number' => ['required', 'integer', 'min:1', 'max:30'],
            'stops.*.place_id' => ['required', 'integer', 'exists:places,id'],
            'translations' => ['nullable', 'array'],
            'translations.*' => ['nullable', 'array'],
            'translations.*.*' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $stops = collect($this->input('stops', []));
            $placeIds = $stops->pluck('place_id')->filter()->unique()->values();
            $countries = Place::query()
                ->whereIn('id', $placeIds)
                ->pluck('country')
                ->unique();

            if ($countries->count() > 1) {
                $validator->errors()->add(
                    'stops',
                    'All itinerary stops must be in the same country so the package has one currency.'
                );
            }

            $duration = (int) $this->input('duration_days');
            $lastDay = (int) $stops->max('day_number');

            if ($duration > 0 && $lastDay > $duration) {
                $validator->errors()->add(
                    'duration_days',
                    'Duration must cover the last itinerary day (day '.$lastDay.').'
                );
            }
        });
    }

    protected function prepareForValidation(): void
    {
        $stops = collect($this->input('stops', []))
            ->filter(fn ($stop) => filled(data_get($stop, 'place_id')))
            ->values()
            ->all();

        $this->merge([
            'is_published' => $this->boolean('is_published'),
            'stops' => $stops,
        ]);
    }
}
