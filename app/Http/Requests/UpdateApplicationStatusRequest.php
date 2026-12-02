<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if ($this->routeIs('admin.applications.status')) {
            return $user?->isAdmin() && $this->route('application')->job?->posted_by === $user->id;
        }

        return $user?->isEmployer() === true;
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
            'interview_at' => ['exclude_unless:status,interview', 'required', 'date', 'after:now'],
            'interview_notes' => ['exclude_unless:status,interview', 'nullable', 'string', 'max:5000'],
            'interview_mode' => ['exclude_unless:status,interview', 'required', Rule::in(['online', 'face_to_face'])],
            'interview_location' => ['exclude_unless:status,interview', 'required_if:interview_mode,face_to_face', 'nullable', 'string', 'max:2000'],
            'interview_meeting_link' => ['exclude_unless:status,interview', 'required_if:interview_mode,online', 'nullable', 'url:http,https', 'max:2000'],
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
