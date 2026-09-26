<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobSkill extends Model
{
    protected $fillable = [
        'job_id','skill_id','is_required','minimum_years','weight',
        'minimum_proficiency','minimum_years_experience',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'minimum_years' => 'integer',
            'weight' => 'integer',
            'minimum_years_experience' => 'decimal:2',
        ];
    }

    public function job() { return $this->belongsTo(Job::class); }
    public function skill() { return $this->belongsTo(Skill::class); }
}
