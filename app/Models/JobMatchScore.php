<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobMatchScore extends Model
{
    protected $fillable = [
        'job_id','applicant_id','match_score','matched_skills',
        'total_job_skills','matched_required_skills','total_required_skills',
        'matched_skill_ids','missing_required_skill_ids',
        'missing_preferred_skill_ids','match_level','calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'match_score' => 'decimal:2',
            'matched_skill_ids' => 'array',
            'missing_required_skill_ids' => 'array',
            'missing_preferred_skill_ids' => 'array',
            'calculated_at' => 'datetime',
        ];
    }

    public function job() { return $this->belongsTo(Job::class); }
    public function applicant() { return $this->belongsTo(User::class,'applicant_id'); }
}
