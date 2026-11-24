<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
    'application_no',
    'job_id',
    'applicant_id',
    'resume_id',
    'cover_letter',
    'expected_salary',
    'notice_period_days',
    'available_start_date',
    'status',
    'applied_at',
    'reviewed_at',
    'shortlisted_at',
    'rejected_at',
    'hired_at',
    'employer_notes',
    'rejection_reason',
    'interview_at',
    'interview_mode',
    'interview_location',
    'interview_meeting_link',
    'interview_notes',
];

    protected function casts(): array
    {
        return [
            'expected_salary' => 'decimal:2',
            'available_start_date' => 'date',
            'applied_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'shortlisted_at' => 'datetime',
            'rejected_at' => 'datetime',
            'hired_at' => 'datetime',
            'withdrawn_at' => 'datetime',
            'interview_at' => 'datetime',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class)->withTrashed();
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'applicant_id')->withTrashed();
    }

    public function resume(): BelongsTo
    {
        return $this->belongsTo(Resume::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ApplicationAnswer::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(ApplicationStatusHistory::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ApplicationMessage::class);
    }

    public function latestMessage(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ApplicationMessage::class)->latestOfMany();
    }
}
