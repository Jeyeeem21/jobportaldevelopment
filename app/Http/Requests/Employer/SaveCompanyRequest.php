<?php

namespace App\Http\Requests\Employer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isEmployer() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'remove_logo' => $this->boolean('remove_logo'),
            'remove_cover_image' => $this->boolean('remove_cover_image'),
        ]);
    }

    public function rules(): array
    {
        $companyId = $this->user()?->employerProfile?->company_id;

        return [
            'name' => ['required', 'string', 'max:180'],
            'industry_id' => ['nullable', 'exists:industries,id'],
            'company_size_id' => ['nullable', 'exists:company_sizes,id'],
            'city_id' => ['nullable', 'exists:cities,id'],
            'country_id' => ['nullable', 'exists:countries,id'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'founded_year' => ['nullable', 'integer', 'min:1800', 'max:'.now()->year],
            'address' => ['nullable', 'string', 'max:2000'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'registration_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('companies', 'registration_number')->ignore($companyId),
            ],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_logo' => ['boolean'],
            'remove_cover_image' => ['boolean'],
            'position' => ['required', 'string', 'max:150'],
            'department' => ['nullable', 'string', 'max:150'],
        ];
    }
}
