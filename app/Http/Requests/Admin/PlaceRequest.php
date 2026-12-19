<?php

namespace App\Http\Requests\Admin;

use App\Enums\Country;
use App\Enums\UserRole;
use App\Models\City;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class PlaceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::ADMIN;
    }

    protected function placeRules(?int $placeId = null): array
    {
        return [
            'place_name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('places', 'slug')->ignore($placeId),
            ],
            'country' => ['required', Rule::enum(Country::class)],
            'city_id' => [
                'required',
                'integer',
                Rule::exists('cities', 'id'),
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $city = City::query()->find($value);

                    if (! $city) {
                        return;
                    }

                    $country = $this->input('country');

                    if ($city->country->value !== $country) {
                        $fail('The selected city does not belong to the chosen country.');
                    }
                },
            ],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string'],
            'food_info' => ['nullable', 'string'],
            'featured_food' => ['nullable', 'string', 'max:120'],
            'weather_info' => ['nullable', 'string'],
            'culture_info' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
            'photo_credit' => ['nullable', 'string', 'max:255'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['integer', 'exists:place_images,id'],
            'translations' => ['nullable', 'array'],
            'translations.*' => ['nullable', 'array'],
            'translations.*.*' => ['nullable', 'string'],
        ];
    }
}
