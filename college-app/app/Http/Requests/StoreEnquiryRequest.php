<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Server-side checks for the Contact page enquiry form (the form also checks in the browser,
 * but only these checks can be trusted). Errors send the visitor back to the form (#enquiry)
 * with what they typed.
 */
class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // anyone may send an enquiry
    }

    /** Tidy the input before checking: trim spaces, unify line breaks. */
    protected function prepareForValidation(): void
    {
        $clean = fn ($value) => is_string($value) ? trim(str_replace(["\r\n", "\r"], "\n", $value)) : $value;

        $this->merge([
            'name' => $clean($this->input('name')),
            'email' => is_string($this->input('email')) ? mb_strtolower($clean($this->input('email'))) : $this->input('email'),
            'phone' => $clean($this->input('phone')),
            'subject' => $clean($this->input('subject')),
            'message' => $clean($this->input('message')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\\pL\\pM .'-]+$/u"],
            'email' => ['required', 'string', 'max:150', 'email:rfc,strict'],   // strict: no quoted parts like "x?cc=..."@example.com
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9][0-9 ()-]{5,18}[0-9]$/'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            // spam checks: an empty hidden field, and the time the form was opened (see EnquiryController)
            'website' => ['nullable', 'string', 'max:200'],
            'started' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'name.regex' => 'Your name may contain letters, spaces, dots, apostrophes and hyphens only.',
            'email.required' => 'Please enter your email address, so we can reply.',
            'email.email' => 'Please enter a valid email address, e.g. name@example.com.',
            'phone.regex' => 'Please enter a valid phone number (digits, spaces, + ( ) and - only).',
            'subject.required' => 'Please enter a subject.',
            'message.required' => 'Please write your message.',
            'message.min' => 'Please write a little more (at least :min characters).',
            'started.required' => 'The form could not be sent. Please reload the page and try again.',
        ];
    }

    public function attributes(): array
    {
        return ['email' => 'email address', 'phone' => 'phone number'];
    }

    /** Back to the form on the Contact page, not the top of the page. */
    protected function getRedirectUrl(): string
    {
        return route('contact').'#enquiry';
    }
}
