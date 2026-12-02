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
            'admin' => $query->whereHas('job', fn ($job) => $job->where('posted_by', $user->id)),
            'applicant' => $query->where('applicant_id', $user->id),
            'employer' => $query->whereHas('job', fn ($job) => $job->where('company_id', $user->employerProfile?->company_id ?? 0)
                ->whereDoesntHave('postedBy', fn ($poster) => $poster->withTrashed()->where('role', 'admin'))),
            default => $query->whereRaw('1 = 0'),
        };
    }

    public function recipients(JobApplication $application, User $sender)
    {
        $application->loadMissing('job');
        $poster = $application->job?->postedBy()->withTrashed()->first();
        $companyId = $application->job?->company_id;

        return User::query()->where('status', 'active')->whereKeyNot($sender->id)
            ->where(function ($users) use ($application, $companyId, $poster) {
                $users->where(fn ($applicant) => $applicant->where('role', 'applicant')->whereKey($application->applicant_id));
                if ($poster?->isAdmin()) {
                    $users->orWhere(fn ($admin) => $admin->where('role', 'admin')->whereKey($poster->id));
                } elseif ($companyId) {
                    $users->orWhere(fn ($employers) => $employers->where('role', 'employer')
                        ->whereHas('employerProfile', fn ($profile) => $profile->where('company_id', $companyId)));
                }
            })->get();
    }
}
