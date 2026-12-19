<?php

namespace App\Http\Requests;

use App\Models\Tour;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        /** @var Tour $tour */
        $tour = $this->route('tour');

        return [
            'travel_date' => ['required', 'date', 'after:today'],
            'guests' => ['required', 'integer', 'min:1', 'max:'.$tour->max_guests],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
