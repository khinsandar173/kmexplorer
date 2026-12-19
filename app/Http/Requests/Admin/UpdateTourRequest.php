<?php

namespace App\Http\Requests\Admin;

use App\Models\Tour;

class UpdateTourRequest extends TourRequest
{
    public function rules(): array
    {
        /** @var Tour|null $tour */
        $tour = $this->route('tour');

        return $this->tourRules($tour?->id);
    }
}
