<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'title' => ['nullable', 'string', 'max:120'],
            'comment' => ['required', 'string', 'min:10', 'max:1500'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $title = $this->input('title');
        $comment = $this->input('comment');

        $this->merge([
            'title' => is_string($title) ? trim($title) : $title,
            'comment' => is_string($comment) ? trim($comment) : $comment,
        ]);
    }
}
