<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExperienceLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'minimum_years',
        'maximum_years',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'minimum_years' => 'integer',
            'maximum_years' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }
}
