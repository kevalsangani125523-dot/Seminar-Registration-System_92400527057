<?php

namespace App\Http\Requests;

use App\Models\Seminar;
use Illuminate\Foundation\Http\FormRequest;

class SeminarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Seminar|null $seminar */
        $seminar = $this->route('seminar');

        // On update, capacity may not drop below the seats already taken.
        $minCapacity = $seminar ? max(1, $seminar->registrations()->active()->count()) : 1;

        return [
            'title' => ['required', 'string', 'max:255'],
            'speaker' => ['required', 'string', 'max:255'],
            'venue' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'seminar_date' => ['required', 'date'],
            'capacity' => ['required', 'integer', 'min:'.$minCapacity, 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'capacity.min' => 'Capacity cannot be lower than the number of seats already taken (minimum :min).',
        ];
    }
}
