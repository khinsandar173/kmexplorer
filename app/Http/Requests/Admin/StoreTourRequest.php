<?php

namespace App\Http\Requests\Admin;

class StoreTourRequest extends TourRequest
{
    public function rules(): array
    {
        return $this->tourRules();
    }
}
