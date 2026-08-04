<?php

namespace App\Http\Requests\Applicant;

use Illuminate\Foundation\Http\FormRequest;

class SubmitJobApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isApplicant() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'expected_salary' => $this->filled('expected_salary')
                ? str_replace(',', '', (string) $this->expected_salary)
                : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'resume_id' => [
                'required',
                'integer',
                'exists:resumes,id',
            ],
            'cover_letter' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'expected_salary' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999',
            ],
            'notice_period_days' => [
                'nullable',
                'integer',
                'min:0',
                'max:365',
            ],
            'available_start_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],
            'confirmation' => [
                'accepted',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'resume_id.required' => 'Please select the resume you want to submit.',
            'confirmation.accepted' => 'Please confirm that your application information is accurate.',
        ];
    }
}
