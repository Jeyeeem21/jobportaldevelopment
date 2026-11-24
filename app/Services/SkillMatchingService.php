<?php

namespace App\Services;

use App\Models\Job;
use App\Models\JobMatchScore;
use App\Models\User;

class SkillMatchingService
{
    private const FACTORS = [
        'beginner' => 0.40,
        'intermediate' => 0.70,
        'advanced' => 0.90,
        'expert' => 1.00,
    ];

    private const RANKS = [
        'beginner' => 1,
        'intermediate' => 2,
        'advanced' => 3,
        'expert' => 4,
    ];

    public function calculate(Job $job, User $applicant): array
    {
        $job->loadMissing([
            'jobSkills.skill',
        ]);

        $applicant->loadMissing([
            'applicantSkills.skill',
        ]);

        $jobSkills = $job->jobSkills;

        $applicantSkills = $applicant
            ->applicantSkills
            ->keyBy('skill_id');

        if ($jobSkills->isEmpty()) {
            return $this->emptyResult();
        }

        $earned = 0.0;
        $possible = 0.0;

        $matched = [];
        $missingRequired = [];
        $missingPreferred = [];

        $matchedRequired = 0;
        $totalRequired = 0;

        foreach ($jobSkills as $jobSkill) {
            $weight = max(
                1,
                min(5, (int) ($jobSkill->weight ?: 3))
            );

            $possible += $weight;

            if ($jobSkill->is_required) {
                $totalRequired++;
            }

            $applicantSkill = $applicantSkills->get(
                $jobSkill->skill_id
            );

            if ($applicantSkill === null) {
                if ($jobSkill->is_required === true) {
                    array_push(
                        $missingRequired,
                        $jobSkill->skill_id
                    );
                } else {
                    array_push(
                        $missingPreferred,
                        $jobSkill->skill_id
                    );
                }

                continue;
            }

            array_push(
                $matched,
                $jobSkill->skill_id
            );

            if ($jobSkill->is_required === true) {
                $matchedRequired++;
            }

            $proficiency = $this->proficiencyScore(
                $applicantSkill->proficiency_level,
                $jobSkill->minimum_proficiency ?: 'beginner'
            );

            $experience = $this->experienceScore(
                $applicantSkill->years_experience ?? $applicantSkill->years_of_experience,
                $jobSkill->minimum_years_experience ?? $jobSkill->minimum_years
            );

            $factor =
                ($proficiency * 0.80)
                +
                ($experience * 0.20);

            $earned +=
                $weight * $factor;
        }

        if ($possible > 0) {
            $score =
                ($earned / $possible) * 100;
        } else {
            $score = 0;
        }

        if ($totalRequired > 0) {
            $coverage =
                $matchedRequired / $totalRequired;

            $score =
                $score
                *
                (
                    0.70
                    +
                    (0.30 * $coverage)
                );
        }

        $score = round(
            max(
                0,
                min(100, $score)
            ),
            2
        );

        return [
            'match_score' =>
                $score,

            'matched_skills' =>
                count($matched),

            'total_job_skills' =>
                $jobSkills->count(),

            'matched_required_skills' =>
                $matchedRequired,

            'total_required_skills' =>
                $totalRequired,

            'matched_skill_ids' =>
                array_values(
                    array_unique($matched)
                ),

            'missing_required_skill_ids' =>
                array_values(
                    array_unique($missingRequired)
                ),

            'missing_preferred_skill_ids' =>
                array_values(
                    array_unique($missingPreferred)
                ),

            'match_level' =>
                $this->matchLevel($score),
        ];
    }

    public function calculateAndStore(
        Job $job,
        User $applicant
    ): JobMatchScore {
        $result = $this->calculate(
            $job,
            $applicant
        );

        return JobMatchScore::query()
            ->updateOrCreate(
                [
                    'job_id' =>
                        $job->id,

                    'applicant_id' =>
                        $applicant->id,
                ],
                array_merge(
                    $result,
                    [
                        'calculated_at' =>
                            now(),
                    ]
                )
            );
    }

    public function recommendedJobs(
        User $applicant,
        int $limit = 20,
        float $minimum = 0
    ) {
        $applicant->loadMissing('applicantSkills.skill');
        $jobs = Job::query()
            ->published()
            ->whereHas('jobSkills', fn ($query) => $query->whereIn('skill_id', $applicant->applicantSkills->pluck('skill_id')))
            ->with([
                'company',
                'category',
                'jobType',
                'workSetup',
                'jobSkills.skill',
            ])
            ->where(
                'status',
                'published'
            )
            ->where(
                'approval_status',
                'approved'
            )
            ->where(function ($query) {
                $query
                    ->whereNull(
                        'application_deadline'
                    )
                    ->orWhereDate(
                        'application_deadline',
                        '>=',
                        today()
                    );
            })
            ->get();

        $jobs = $jobs->map(
            function (Job $job) use ($applicant) {
                $match =
                    $this->calculateAndStore(
                        $job,
                        $applicant
                    );

                $job->setRelation(
                    'current_match',
                    $match
                );

                return $job;
            }
        );

        return $jobs
            ->filter(
                function (Job $job) use ($minimum) {
                    return $job->current_match->matched_skills > 0 && (float) $job
                        ->current_match
                        ->match_score
                        >= $minimum;
                }
            )
            ->sortByDesc(
                function (Job $job) {
                    return (float) $job
                        ->current_match
                        ->match_score;
                }
            )
            ->take($limit)
            ->values();
    }

    public function refreshApplicantScores(
        User $applicant
    ): void {
        $applicant->unsetRelation('applicantSkills');
        JobMatchScore::query()
            ->where(
                'applicant_id',
                $applicant->id
            )
            ->delete();
    }

    public function refreshJobScores(
        Job $job
    ): void {
        $job->unsetRelation('jobSkills');
        JobMatchScore::query()
            ->where(
                'job_id',
                $job->id
            )
            ->delete();
    }

    public function matchLevel(
        float $score
    ): string {
        if ($score >= 90) {
            return 'Excellent Match';
        }

        if ($score >= 75) {
            return 'Strong Match';
        }

        if ($score >= 60) {
            return 'Good Match';
        }

        if ($score >= 40) {
            return 'Partial Match';
        }

        return 'Low Match';
    }

    private function proficiencyScore(
        ?string $applicant,
        ?string $minimum
    ): float {
        if (! $applicant) {
            $applicant = 'beginner';
        }

        if (! $minimum) {
            $minimum = 'beginner';
        }

        $factor =
            self::FACTORS[$applicant]
            ?? 0.40;

        $applicantRank =
            self::RANKS[$applicant]
            ?? 1;

        $minimumRank =
            self::RANKS[$minimum]
            ?? 1;

        if (
            $applicantRank
            >=
            $minimumRank
        ) {
            return $factor;
        }

        return round(
            $factor
            *
            (
                $applicantRank
                /
                $minimumRank
            ),
            4
        );
    }

    private function experienceScore(
        mixed $applicantYears,
        mixed $minimumYears
    ): float {
        if (
            $minimumYears === null
            ||
            (float) $minimumYears <= 0
        ) {
            return 1.0;
        }

        $applicantYears =
            max(
                0,
                (float) (
                    $applicantYears
                    ?? 0
                )
            );

        $minimumYears =
            max(
                0.01,
                (float) $minimumYears
            );

        return min(
            1.0,
            $applicantYears
            /
            $minimumYears
        );
    }

    private function emptyResult(): array
    {
        return [
            'match_score' => 0,
            'matched_skills' => 0,
            'total_job_skills' => 0,
            'matched_required_skills' => 0,
            'total_required_skills' => 0,
            'matched_skill_ids' => [],
            'missing_required_skill_ids' => [],
            'missing_preferred_skill_ids' => [],
            'match_level' =>
                'No Skills Configured',
        ];
    }
}
