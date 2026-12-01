<?php

namespace App\Http\Requests\Employer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isEmployer() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'show_salary' => $this->boolean('show_salary'),
            'is_featured' => $this->boolean('is_featured'),
            'is_urgent' => $this->boolean('is_urgent'),
            'is_confidential' => $this->boolean('is_confidential'),
            'resubmit_for_approval' => $this->boolean('resubmit_for_approval'),
        ]);
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:job_categories,id'],
            'job_type_id' => ['required', 'exists:job_types,id'],
            'work_setup_id' => ['required', 'exists:work_setups,id'],
            'experience_level_id' => ['nullable', 'exists:experience_levels,id'],
            'education_level_id' => ['nullable', 'exists:education_levels,id'],
            'location' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'responsibilities' => ['nullable', 'string'],
            'qualifications' => ['nullable', 'string'],
            'benefits' => ['nullable', 'string'],
            'number_of_positions' => ['required', 'integer', 'min:1', 'max:999'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'gte:salary_min'],
            'salary_currency' => ['required', 'string', 'size:3'],
            'salary_period' => [
                'required',
                Rule::in(['hourly', 'daily', 'weekly', 'monthly', 'yearly']),
            ],
            'show_salary' => ['boolean'],
            'application_deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'expires_at' => [
                Rule::requiredIf($this->has('expires_at') && $this->input('status') === 'published'),
                'nullable',
                'date_format:Y-m-d\TH:i',
                ...($this->input('status') === 'published' ? ['after:now'] : []),
            ],
            'gender_requirement' => ['nullable', Rule::in(['male', 'female'])],

            'start_date' => ['nullable', 'date'],
            'status' => [
                'required',
                Rule::in(['draft', 'published', 'closed', 'archived']),
            ],
            'is_featured' => ['boolean'],
            'is_urgent' => ['boolean'],
            'is_confidential' => ['boolean'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
            'resubmit_for_approval' => ['boolean'],
        ];
    }
}
