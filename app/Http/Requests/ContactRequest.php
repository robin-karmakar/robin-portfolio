<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * On validation failure, return to the contact section of the page.
     */
    protected $redirect = '/#contact';

    public function authorize(): bool
    {
        // The contact form is public.
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'message.min' => 'Please write at least 10 characters so I can understand your message.',
        ];
    }
}