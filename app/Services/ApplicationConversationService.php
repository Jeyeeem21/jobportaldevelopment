<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class ApplicationConversationService
{
    public function visibleTo(User $user): Builder
    {
        $query = JobApplication::query();

        return match ($user->role) {
            'admin' => $query,
            'applicant' => $query->where('applicant_id', $user->id),
            'employer' => $query->whereHas('job', fn ($job) => $job->where('company_id', $user->employerProfile?->company_id ?? 0)),
            default => $query->whereRaw('1 = 0'),
        };
    }

    public function recipients(JobApplication $application, User $sender)
    {
        $application->loadMissing('job');
        $companyId = $application->job?->company_id;

        return User::query()->where('status', 'active')->whereKeyNot($sender->id)
            ->where(function ($users) use ($application, $companyId) {
                $users->where('role', 'admin')
                    ->orWhere(fn ($applicant) => $applicant->where('role', 'applicant')->whereKey($application->applicant_id));
                if ($companyId) {
                    $users->orWhere(fn ($employers) => $employers->where('role', 'employer')
                        ->whereHas('employerProfile', fn ($profile) => $profile->where('company_id', $companyId)));
                }
            })->get();
    }
}
