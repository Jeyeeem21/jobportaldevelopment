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

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
