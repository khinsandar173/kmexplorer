<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('pages.contact.name_required'),
            'email.required' => __('pages.contact.email_required'),
            'email.email' => __('pages.contact.email_invalid'),
            'subject.required' => __('pages.contact.subject_required'),
            'message.required' => __('pages.contact.message_required'),
            'message.min' => __('pages.contact.message_min'),
        ];
    }

    protected function passedValidation(): void
    {
        if ($this->filled('company_website')) {
            throw new HttpResponseException(
                redirect()
                    ->route('contact.create')
                    ->with('success', __('pages.contact.sent'))
            );
        }
    }
}
