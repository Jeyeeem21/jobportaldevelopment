<?php

namespace App\Http\Requests\Employer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isEmployer() === true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([
                    'submitted',
                    'under_review',
                    'shortlisted',
                    'interview',
                    'offered',
                    'hired',
                    'rejected',
                ]),
            ],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'employer_notes' => ['nullable', 'string', 'max:10000'],
            'rejection_reason' => [
                Rule::requiredIf($this->input('status') === 'rejected'),
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }
}
