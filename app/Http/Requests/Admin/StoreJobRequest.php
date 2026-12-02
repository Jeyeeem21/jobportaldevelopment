<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'company_id' => [
                'required',
                'integer',
                'exists:companies,id',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'category_id' => [
                'required',
                'integer',
                'exists:job_categories,id',
            ],

            'job_type_id' => [
                'required',
                'integer',
                'exists:job_types,id',
            ],

            'work_setup_id' => [
                'required',
                'integer',
                'exists:work_setups,id',
            ],

            'location' => [
                'required',
                'string',
                'max:255',
            ],

            'experience_level_id' => [
                'nullable',
                'integer',
                'exists:experience_levels,id',
            ],

            'education_level_id' => [
                'nullable',
                'integer',
                'exists:education_levels,id',
            ],

            'number_of_positions' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],

            'description' => [
                'required',
                'string',
            ],

            'responsibilities' => [
                'nullable',
                'string',
            ],

            'qualifications' => [
                'nullable',
                'string',
            ],

            'benefits' => [
                'nullable',
                'string',
            ],

            'salary_min' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'salary_max' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:salary_min',
            ],

            'salary_currency' => [
                'required',
                'string',
                'size:3',
            ],

            'salary_period' => [
                'required',
                Rule::in([
                    'hourly',
                    'daily',
                    'weekly',
                    'monthly',
                    'yearly',
                ]),
            ],

            'show_salary' => [
                'nullable',
                'boolean',
            ],

            'status' => [
                'required',
                Rule::in([
                    'draft',
                    'published',
                    'closed',
                    'archived',
                ]),
            ],

            'application_deadline' => [
                'nullable',
                'date',
            ],

            'expires_at' => [
                Rule::requiredIf($this->has('expires_at') && $this->input('status') === 'published'),
                'nullable',
                'date_format:Y-m-d\TH:i',
                ...($this->input('status') === 'published' ? ['after:now'] : []),
            ],
            'gender_requirement' => ['nullable', Rule::in(['male', 'female'])],

            'start_date' => [
                'nullable',
                'date',
            ],

            'is_urgent' => [
                'nullable',
                'boolean',
            ],

            'is_featured' => [
                'nullable',
                'boolean',
            ],

            'is_confidential' => [
                'nullable',
                'boolean',
            ],

            'skills' => [
                'nullable',
                'array',
            ],

            'skills.*' => [
                'integer',
                'distinct',
                'exists:skills,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'company_id.required' =>
                'Please select the company that owns this job listing.',

            'salary_max.gte' =>
                'Maximum salary must be greater than or equal to the minimum salary.',
        ];
    }
}
