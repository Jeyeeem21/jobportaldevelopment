<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeminarRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'seminar_id',
        'applicant_id',
        'registration_no',
        'status',
        'notes',
        'registered_at',
        'confirmed_at',
        'attended_at',
        'cancelled_at',
        'certificate_number',
        'certificate_path',
        'certificate_generated_at',
        'certificate_emailed_at',
        'certificate_generation_failed_at',
        'certificate_generation_error',
    ];

    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'attended_at' => 'datetime',
            'cancelled_at' => 'datetime',

            'certificate_generated_at' => 'datetime',
            'certificate_emailed_at' => 'datetime',
            'certificate_generation_failed_at' => 'datetime',
        ];
    }

    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class);
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'applicant_id');
    }
}
