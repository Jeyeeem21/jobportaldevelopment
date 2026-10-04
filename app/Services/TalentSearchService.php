<?php

namespace App\Services;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class TalentSearchService
{
    public function search(Request $request): Collection
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'array', 'max:30'],
            'skills.*' => ['integer', 'exists:skills,id'],
        ]);

        $query = User::query()
            ->where('role', 'applicant')
            ->where('status', 'active')
            ->whereHas('applicantProfile', fn (Builder $q) => $q->where('is_searchable', true))
            ->with([
                'applicantProfile.city',
                'applicantProfile.country',
                'applicantSkills.skill',
                'resumes' => fn ($q) => $q->where('is_public', true)->latest(),
            ])
            ->orderBy('last_name')
            ->orderBy('first_name');

        foreach (preg_split('/\s+/', trim($data['q'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $term) {
            $query->where(function (Builder $names) use ($term) {
                $names->where('first_name', 'like', "%{$term}%")
                    ->orWhere('last_name', 'like', "%{$term}%")
                    ->orWhereHas('applicantProfile', fn (Builder $profile) => $profile->where('headline', 'like', "%{$term}%"));
            });
        }
        foreach (array_unique($data['skills'] ?? []) as $skillId) {
            $query->whereHas('applicantProfile', fn (Builder $profile) => $profile->where('skills_public', true))
                ->whereHas('applicantSkills', fn (Builder $skills) => $skills->where('skill_id', $skillId));
        }

        return $query->get();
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
