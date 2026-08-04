<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_application_id',
        'job_question_id',
        'answer_text',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(JobQuestion::class, 'job_question_id');
    }
}
