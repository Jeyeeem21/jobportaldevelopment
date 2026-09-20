<?php

namespace App\Services;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TalentSearchService
{
    public function search(Request $request): LengthAwarePaginator
    {
        $skillIds = collect($request->input('skills', []))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $query = User::query()
            ->where('role', 'applicant')
            ->where('status', 'active')
            ->whereHas('applicantProfile', fn (Builder $q) => $q->where('is_searchable', true))
            ->with([
                'applicantProfile.city',
                'applicantProfile.country',
                'applicantSkills.skill',
                'resumes' => fn ($q) => $q->where('is_public', true)->latest(),
            ]);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('applicantProfile', function (Builder $profile) use ($search) {
                        $profile->where('headline', 'like', "%{$search}%")
                            ->orWhere('professional_summary', 'like', "%{$search}%");
                    });
            });
        }

        // Skills can only be used for discovery when the applicant made skills public.
        if ($skillIds->isNotEmpty()) {
            $query->whereHas('applicantProfile', fn (Builder $q) => $q->where('skills_public', true));

            foreach ($skillIds as $skillId) {
                $query->whereHas('applicantSkills', fn (Builder $q) => $q->where('skill_id', $skillId));
            }
        }

        return $query
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(15)
            ->withQueryString();
    }

    public function skills()
    {
        return Skill::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    public function visibleApplicant(User $applicant): User
    {
        abort_unless(
            $applicant->role === 'applicant'
            && $applicant->status === 'active'
            && $applicant->applicantProfile?->is_searchable,
            404
        );

        return $applicant->load([
            'applicantProfile.city',
            'applicantProfile.country',
            'experiences',
            'educations',
            'applicantSkills.skill',
            'resumes' => fn ($q) => $q->where('is_public', true)->latest(),
        ]);
    }
}
