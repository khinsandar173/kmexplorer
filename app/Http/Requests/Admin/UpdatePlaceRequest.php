<?php

namespace App\Http\Requests\Admin;

class UpdatePlaceRequest extends PlaceRequest
{
    public function rules(): array
    {
        $place = $this->route('place');

        return array_merge($this->placeRules($place?->id), [
            'thumbnail' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
        ]);
    }
}
