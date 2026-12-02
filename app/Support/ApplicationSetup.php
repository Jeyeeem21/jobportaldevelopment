<?php

namespace App\Support;

use App\Models\Job;
use App\Models\SeminarRegistration;
use App\Models\User;

class ApplicationSetup
{
    public static function blocker(User $applicant, Job $job): ?array
    {
        if (($applicant->applicantProfile?->profile_completion ?? 0) < 80) {
            return [
                'message' => 'Complete at least 80% of your applicant profile before applying.',
                'url' => route('applicant.profile.edit'),
                'action' => 'Complete Profile',
            ];
        }

        if ($applicant->relationLoaded('resumes') ? $applicant->resumes->isEmpty() : ! $applicant->resumes()->exists()) {
            return [
                'message' => 'Upload at least one resume before applying for a job.',
                'url' => route('applicant.resumes.index'),
                'action' => 'Upload Resume',
            ];
        }

        if ($job->seminar_requirement === 'required' && $job->seminar_id && ! SeminarRegistration::query()
            ->where('seminar_id', $job->seminar_id)
            ->where('applicant_id', $applicant->id)
            ->where('status', 'attended')
            ->exists()) {
            return [
                'message' => 'Attend the required seminar before applying for this job.',
                'url' => route('seminars.show', $job->seminar_id),
                'action' => 'View Seminar',
            ];
        }

        return null;
    }
}
