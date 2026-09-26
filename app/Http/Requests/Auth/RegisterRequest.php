<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Models\SiteSetting;

class RegisterRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->email)),
            'first_name' => trim((string) $this->first_name),
            'middle_name' => $this->filled('middle_name') ? trim((string) $this->middle_name) : null,
            'last_name' => trim((string) $this->last_name),
            'phone' => $this->filled('phone') ? trim((string) $this->phone) : null,
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role' => ['required', Rule::in(['applicant', 'employer'])],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => [
                'required',
                'confirmed',
                Password::min(max(8, (int) SiteSetting::getValue('password_min_length', 8)))->mixedCase()->numbers()->symbols(),
            ],
            'headline' => [
                Rule::requiredIf($this->input('role') === 'applicant'),
                'nullable',
                'string',
                'max:180',
            ],
            'position' => [
                Rule::requiredIf($this->input('role') === 'employer'),
                'nullable',
                'string',
                'max:150',
            ],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'terms.accepted' => 'You must accept the Terms of Service and Privacy Policy.',
            'headline.required' => 'Please enter your professional headline.',
            'position.required' => 'Please enter your position in the company.',
        ];
    }
}
