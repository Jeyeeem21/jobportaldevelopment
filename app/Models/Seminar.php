<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Seminar extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'created_by',
        'title',
        'slug',
        'speaker_name',
        'speaker_title',
        'speaker_company',
        'speaker_photo',
        'additional_speakers',
        'short_description',
        'description',
        'learning_outcomes',
        'requirements',
        'seminar_date',
        'start_time',
        'end_time',
        'timezone',
        'platform',
        'meeting_link',
        'meeting_id',
        'meeting_password',
        'capacity',
        'registration_deadline',
        'is_free',
        'registration_fee',
        'cover_image',
        'status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'seminar_date' => 'date',
            'additional_speakers' => 'array',
            'registration_deadline' => 'datetime',
            'is_free' => 'boolean',
            'is_featured' => 'boolean',
            'registration_fee' => 'decimal:2',
            'capacity' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getSpeakersAttribute(): \Illuminate\Support\Collection
    {
        $additionalSpeakers = $this->additional_speakers;
        
        // Ensure additional_speakers is always an array
        if (!is_array($additionalSpeakers)) {
            $additionalSpeakers = [];
        }
        
        // Filter out any invalid entries from additional_speakers
        $additionalSpeakers = array_filter($additionalSpeakers, function($speaker) {
            return is_array($speaker) && !empty($speaker['name']);
        });
        
        return collect([[
            'name' => $this->speaker_name, 
            'title' => $this->speaker_title,
            'company' => $this->speaker_company, 
            'photo' => $this->speaker_photo,
        ]])->concat($additionalSpeakers);
    }

    public function getSpeakerNamesAttribute(): string
    {
        return $this->speakers->pluck('name')->filter()->implode(', ');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(SeminarRegistration::class);
    }

    public function activeRegistrations(): HasMany
    {
        return $this->registrations()
            ->whereNotIn('status', ['cancelled']);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getIsFullAttribute(): bool
    {
        if (! $this->capacity) {
            return false;
        }

        $count = $this->active_registrations_count
            ?? $this->activeRegistrations()->count();

        return $count >= $this->capacity;
    }

    public function getIsRegistrationOpenAttribute(): bool
    {
        if ($this->status !== 'published') {
            return false;
        }

        if ($this->registration_deadline?->isPast()) {
            return false;
        }

        if ($this->seminarStartAt()->isPast()) {
            return false;
        }

        return ! $this->is_full;
    }
    public function seminarStartAt(): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat(
            'Y-m-d H:i:s',
            $this->seminar_date->format('Y-m-d')
                .' '
                .$this->normalizeTime($this->start_time),
            $this->timezone ?: config('app.timezone')
        );
    }

    public function seminarEndAt(): CarbonImmutable
    {
        $start = $this->seminarStartAt();

        $end = CarbonImmutable::createFromFormat(
            'Y-m-d H:i:s',
            $this->seminar_date->format('Y-m-d')
                .' '
                .$this->normalizeTime($this->end_time),
            $this->timezone ?: config('app.timezone')
        );

        if ($end->lessThanOrEqualTo($start)) {
            $end = $end->addDay();
        }

        return $end;
    }

    public function joinAvailableAt(): CarbonImmutable
    {
        return $this->seminarStartAt()->subMinutes(15);
    }

    public function getCanJoinAttribute(): bool
    {
        if (
            $this->status !== 'published'
            || blank($this->meeting_link)
        ) {
            return false;
        }

        $now = CarbonImmutable::now(
            $this->timezone ?: config('app.timezone')
        );

        return $now->betweenIncluded(
            $this->joinAvailableAt(),
            $this->seminarEndAt()
        );
    }

    public function getJoinStatusAttribute(): string
    {
        if ($this->status === 'cancelled') {
            return 'cancelled';
        }

        if ($this->status === 'completed') {
            return 'ended';
        }

        $now = CarbonImmutable::now(
            $this->timezone ?: config('app.timezone')
        );

        if ($now->lessThan($this->joinAvailableAt())) {
            return 'not_yet_available';
        }

        if ($now->greaterThan($this->seminarEndAt())) {
            return 'ended';
        }

        if (blank($this->meeting_link)) {
            return 'link_unavailable';
        }

        return 'available';
    }

    private function normalizeTime(?string $time): string
    {
        $time = trim((string) $time);

        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            return $time.':00';
        }

        return $time;
    }
    

    public function certificate(): HasOne
    {
        return $this->hasOne(SeminarCertificate::class);
    }
}
