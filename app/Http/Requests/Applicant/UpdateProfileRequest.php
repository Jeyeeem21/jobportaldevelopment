<?php

namespace App\Http\Requests\Applicant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isApplicant() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'willing_to_relocate' => $this->boolean('willing_to_relocate'),
            'is_searchable' => $this->boolean('is_searchable'),
            'remove_avatar' => $this->boolean('remove_avatar'),
        ]);
    }

    public function rules(): array
    {
        return [
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:3072',
                'dimensions:min_width=200,min_height=200,max_width=5000,max_height=5000',
            ],
            'remove_avatar' => ['nullable', 'boolean'],

            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],

            'headline' => ['required', 'string', 'max:180'],
            'professional_summary' => ['nullable', 'string', 'max:5000'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'civil_status' => ['nullable', Rule::in(['single', 'married', 'widowed', 'separated', 'divorced', 'prefer_not_to_say'])],
            'nationality' => ['nullable', 'string', 'max:100'],
            'gender' => [
                'nullable',
                Rule::in(['male', 'female', 'other', 'prefer_not_to_say']),
            ],
            'address' => ['nullable', 'string', 'max:1000'],
            'city_id' => ['nullable', 'exists:cities,id'],
            'country_id' => ['nullable', 'exists:countries,id'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'current_salary' => ['nullable', 'numeric', 'min:0'],
            'expected_salary' => ['nullable', 'numeric', 'min:0'],
            'years_of_experience' => ['required', 'integer', 'min:0', 'max:60'],
            'employment_status' => [
                'nullable',
                Rule::in([
                    'employed',
                    'unemployed',
                    'self_employed',
                    'student',
                    'notice_period',
                ]),
            ],
            'preferred_work_setup' => [
                'required',
                Rule::in(['onsite', 'hybrid', 'remote', 'any']),
            ],
            'preferred_job_type' => [
                'required',
                Rule::in([
                    'full_time',
                    'part_time',
                    'contract',
                    'internship',
                    'temporary',
                    'freelance',
                    'any',
                ]),
            ],
            'willing_to_relocate' => ['boolean'],
            'is_searchable' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'avatar.image' => 'The profile picture must be a valid image.',
            'avatar.mimes' => 'The profile picture must be JPG, JPEG, PNG, or WEBP.',
            'avatar.max' => 'The profile picture must not exceed 3 MB.',
            'avatar.dimensions' => 'The profile picture must be at least 200x200 pixels.',
        ];
    }
}
