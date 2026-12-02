<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'posted_by',
        'category_id',
        'job_type_id',
        'work_setup_id',
        'experience_level_id',
        'education_level_id',
        'seminar_id',
        'seminar_requirement',
        'location',
        'approved_by',
        'title',
        'slug',
        'reference_no',
        'description',
        'responsibilities',
        'qualifications',
        'benefits',
        'number_of_positions',
        'salary_min',
        'salary_max',
        'salary_currency',
        'salary_period',
        'show_salary',
        'application_deadline',
        'gender_requirement',
        'start_date',
        'status',
        'approval_status',
        'approved_at',
        'rejection_reason',
        'is_featured',
        'is_urgent',
        'is_confidential',
        'views_count',
        'applications_count',
        'published_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'number_of_positions' => 'integer',
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
            'show_salary' => 'boolean',
            'application_deadline' => 'date',
            'start_date' => 'date',
            'approved_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_urgent' => 'boolean',
            'is_confidential' => 'boolean',
            'views_count' => 'integer',
            'applications_count' => 'integer',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function postedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(JobCategory::class, 'category_id');
    }

    public function jobType(): BelongsTo
    {
        return $this->belongsTo(JobType::class);
    }

    public function workSetup(): BelongsTo
    {
        return $this->belongsTo(WorkSetup::class);
    }

    public function experienceLevel(): BelongsTo
    {
        return $this->belongsTo(ExperienceLevel::class);
    }

    public function educationLevel(): BelongsTo
    {
        return $this->belongsTo(EducationLevel::class);
    }

    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class, 'seminar_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'job_skills')
            ->withPivot(['is_required', 'minimum_years'])
            ->withTimestamps();
    }

    public function jobSkills(): HasMany
    {
        return $this->hasMany(JobSkill::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function savedByUsers(): HasMany
    {
        return $this->hasMany(SavedJob::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(JobQuestion::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(JobView::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->where('approval_status', 'approved')
            ->whereHas('company', fn (Builder $company) => $company->where('status', 'active'))
            ->withinDeadline();
    }

    public function scopeWithinDeadline(Builder $query): Builder
    {
        return $query
            ->where(fn (Builder $deadline) => $deadline->whereNull('application_deadline')
                ->orWhere('application_deadline', '>=', today()->toDateString()))
            ->where(function (Builder $subQuery) {
                $subQuery
                    ->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });
    }

    public function getClosesAtAttribute(): ?\Illuminate\Support\Carbon
    {
        $legacyDeadline = $this->application_deadline?->endOfDay();

        return $legacyDeadline && (!$this->expires_at || $legacyDeadline->lt($this->expires_at))
            ? $legacyDeadline
            : $this->expires_at;
    }

    public function getPostingStatusAttribute(): string
    {
        return $this->status === 'published' && $this->closes_at?->lte(now()) ? 'expired' : $this->status;
    }

    public function scopeWithPostingStatus(Builder $query, string $status): Builder
    {
        if ($status === 'expired') {
            return $query->where(fn (Builder $expired) => $expired->where('status', 'expired')
                ->orWhere(fn (Builder $published) => $published->where('status', 'published')
                    ->where(fn (Builder $deadline) => $deadline->where('expires_at', '<=', now())
                        ->orWhere('application_deadline', '<', today()->toDateString()))));
        }

        return $status === 'published'
            ? $query->where('status', 'published')->withinDeadline()
            : $query->where('status', $status);
    }

    public function getSalaryDisplayAttribute(): string
    {
        if (! $this->show_salary || (! $this->salary_min && ! $this->salary_max)) {
            return 'Salary not disclosed';
        }

        $currency = $this->salary_currency === 'PHP'
            ? '₱'
            : $this->salary_currency.' ';

        if ($this->salary_min && $this->salary_max) {
            return $currency.number_format((float) $this->salary_min)
                .' – '
                .$currency.number_format((float) $this->salary_max)
                .' / '
                .$this->salary_period;
        }

        $amount = $this->salary_min ?: $this->salary_max;

        return $currency.number_format((float) $amount)
            .' / '
            .$this->salary_period;
    }
}
