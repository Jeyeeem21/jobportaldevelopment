<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSeminarRegistrationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([
                    'registered',
                    'confirmed',
                    'attended',
                    'absent',
                    'cancelled',
                ]),
            ],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
