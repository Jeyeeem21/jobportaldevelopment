<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeAvailableForJob(Builder $query, ?Job $job = null): Builder
    {
        return $query->where(fn (Builder $skills) => $skills->where('is_active', true)
            ->when($job, fn (Builder $available) => $available
                ->orWhereHas('jobSkills', fn (Builder $requirements) => $requirements->where('job_id', $job->id))));
    }

    public function jobs(): BelongsToMany
    {
        return $this->belongsToMany(Job::class, 'job_skills')
            ->withPivot(['is_required', 'minimum_years'])
            ->withTimestamps();
    }

    public function jobSkills(): HasMany
    {
        return $this->hasMany(JobSkill::class);
    }

    public function applicantSkills(): HasMany
    {
        return $this->hasMany(ApplicantSkill::class);
    }
}
