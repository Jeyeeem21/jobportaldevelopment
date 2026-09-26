<?php

namespace App\Http\Requests\Applicant;

use App\Models\SiteSetting;

use Illuminate\Foundation\Http\FormRequest;

class StoreResumeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isApplicant() === true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'resume' => [
                'required',
                'file',
                'mimes:pdf,doc,docx',
                'max:'.(max(1, (int) SiteSetting::getValue('max_resume_size_mb', 5)) * 1024),
            ],
            'is_default' => ['nullable', 'boolean'],
        ];
    }
}
