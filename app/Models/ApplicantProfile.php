<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicantProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'city_id',
        'country_id',
        'headline',
        'professional_summary',
        'date_of_birth',
        'gender',
        'civil_status',
        'nationality',
        'address',
        'postal_code',
        'current_salary',
        'expected_salary',
        'years_of_experience',
        'employment_status',
        'preferred_work_setup',
        'preferred_job_type',
        'willing_to_relocate',
        'profile_completion',
        'is_searchable',
        'skills_public',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'current_salary' => 'decimal:2',
            'expected_salary' => 'decimal:2',
            'years_of_experience' => 'integer',
            'willing_to_relocate' => 'boolean',
            'profile_completion' => 'integer',
            'is_searchable' => 'boolean',
            'skills_public' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }

    public function getProfileCompletionAttribute($value): int
    {
        // Count the fields applicants can actually edit; age is derived from birth date.
        $fields = ['headline', 'professional_summary', 'date_of_birth', 'gender',
            'civil_status', 'nationality', 'address', 'years_of_experience',
            'employment_status', 'preferred_work_setup', 'preferred_job_type'];
        $completed = collect($fields)->filter(fn ($field) => filled($this->getAttribute($field)))->count();

        return (int) round(($completed / count($fields)) * 100);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
