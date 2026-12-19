<?php

namespace App\Http\Requests\Admin;

class StorePlaceRequest extends PlaceRequest
{
    public function rules(): array
    {
        return $this->placeRules();
    }
}
