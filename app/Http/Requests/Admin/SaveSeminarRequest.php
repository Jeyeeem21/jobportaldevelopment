<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSeminarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_free' => $this->boolean('is_free'),
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'speaker_name' => ['required', 'string', 'max:180'],
            'speaker_title' => ['nullable', 'string', 'max:180'],
            'speaker_company' => ['nullable', 'string', 'max:180'],
            'speaker_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'additional_speakers' => ['nullable', 'array', 'max:10'],
            'additional_speakers.*.name' => ['required', 'string', 'max:180'],
            'additional_speakers.*.title' => ['nullable', 'string', 'max:180'],
            'additional_speakers.*.company' => ['nullable', 'string', 'max:180'],

            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'learning_outcomes' => ['nullable', 'string'],
            'requirements' => ['nullable', 'string'],

            'seminar_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'timezone' => ['required', 'timezone'],

            'platform' => ['required', 'string', 'max:100'],
            'meeting_link' => [
                Rule::requiredIf($this->input('status') === 'published'),
                'nullable',
                'url',
                'max:1000',
            ],
            'meeting_id' => ['nullable', 'string', 'max:120'],
            'meeting_password' => ['nullable', 'string', 'max:120'],

            'capacity' => ['nullable', 'integer', 'min:1'],
            'registration_deadline' => ['nullable', 'date'],
            'is_free' => ['boolean'],
            'registration_fee' => [
                Rule::requiredIf(! $this->boolean('is_free')),
                'nullable',
                'numeric',
                'min:0',
            ],

            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status' => ['required', Rule::in(['draft', 'published', 'completed', 'cancelled'])],
            'is_featured' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'speaker_name.required' => 'Enter the lead speaker’s name.',
            'additional_speakers.max' => 'You can add up to 10 speakers in addition to the lead speaker.',
            'additional_speakers.*.name.required' => 'Enter a name for each added speaker, or remove the empty speaker card.',
        ];
    }
}
