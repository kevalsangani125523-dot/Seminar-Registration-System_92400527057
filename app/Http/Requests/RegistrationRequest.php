<?php

namespace App\Http\Requests;

use App\Models\Registration;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'seminar_id' => ['required', 'integer', 'exists:seminars,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('registrations', 'email')
                    ->where('seminar_id', $this->input('seminar_id'))
                    ->ignore($this->route('registration')),
            ],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'organization' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(Registration::STATUSES)],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'This email is already registered for the selected seminar.',
            'phone.regex' => 'Enter a valid phone number (digits, spaces, +, -, parentheses).',
        ];
    }
}
