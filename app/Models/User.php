<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'email_verified_at',
        'google_id',
        'password',
        'phone',
        'avatar',
        'role',
        'status',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function applicantProfile(): HasOne
    {
        return $this->hasOne(ApplicantProfile::class);
    }

    public function jobPostingSetupMessage(): ?string
    {
        $company = $this->employerProfile?->company;

        if (! $company) {
            return 'Set up your company profile before posting a job.';
        }

        if (SiteSetting::getValue('require_company_verification', true) && $company->verification_status !== 'verified') {
            return 'An administrator must verify your company profile before you can post a job.';
        }

        return null;
    }

    public function employerProfile(): HasOne
    {
        return $this->hasOne(EmployerProfile::class);
    }

    public function createdCompanies(): HasMany
    {
        return $this->hasMany(Company::class, 'created_by');
    }

    public function postedJobs(): HasMany
    {
        return $this->hasMany(Job::class, 'posted_by');
    }

    public function approvedJobs(): HasMany
    {
        return $this->hasMany(Job::class, 'approved_by');
    }

    public function resumes(): HasMany
    {
        return $this->hasMany(Resume::class);
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(ApplicantExperience::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(
            ApplicantEducation::class,
            'user_id'
        );
    }

    public function applicantSkills(): HasMany
    {
        return $this->hasMany(ApplicantSkill::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class, 'applicant_id');
    }

    public function savedJobs(): HasMany
    {
        return $this->hasMany(SavedJob::class);
    }

    public function jobViews(): HasMany
    {
        return $this->hasMany(JobView::class);
    }

    public function applicationStatusChanges(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class, 'changed_by');
    }

    public function getFullNameAttribute(): string
    {
        return trim(collect([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
        ])->filter()->implode(' '));
    }

    public function needsRegistrationOtp(): bool
    {
        return ($this->isApplicant() || $this->isEmployer())
            && $this->status === 'pending' && ! $this->email_verified_at;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isEmployer(): bool
    {
        return $this->role === 'employer';
    }

    public function isApplicant(): bool
    {
        return $this->role === 'applicant';
    }
}
