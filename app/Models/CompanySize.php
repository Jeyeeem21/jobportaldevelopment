<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompanySize extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'min_employees',
        'max_employees',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'min_employees' => 'integer',
            'max_employees' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }
}
