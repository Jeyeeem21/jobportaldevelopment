<?php

namespace Database\Seeders;

use App\Models\ExperienceLevel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExperienceLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            [
                'name' => 'No Experience',
                'minimum_years' => 0,
                'maximum_years' => 0,
                'sort_order' => 1,
            ],
            [
                'name' => 'Fresh Graduate',
                'minimum_years' => 0,
                'maximum_years' => 1,
                'sort_order' => 2,
            ],
            [
                'name' => 'Entry Level',
                'minimum_years' => 1,
                'maximum_years' => 2,
                'sort_order' => 3,
            ],
            [
                'name' => 'Associate',
                'minimum_years' => 2,
                'maximum_years' => 4,
                'sort_order' => 4,
            ],
            [
                'name' => 'Mid Level',
                'minimum_years' => 4,
                'maximum_years' => 6,
                'sort_order' => 5,
            ],
            [
                'name' => 'Senior Level',
                'minimum_years' => 6,
                'maximum_years' => 10,
                'sort_order' => 6,
            ],
            [
                'name' => 'Lead',
                'minimum_years' => 8,
                'maximum_years' => 12,
                'sort_order' => 7,
            ],
            [
                'name' => 'Manager',
                'minimum_years' => 10,
                'maximum_years' => 15,
                'sort_order' => 8,
            ],
            [
                'name' => 'Director',
                'minimum_years' => 15,
                'maximum_years' => 20,
                'sort_order' => 9,
            ],
            [
                'name' => 'Executive',
                'minimum_years' => 20,
                'maximum_years' => null,
                'sort_order' => 10,
            ],
        ];

        foreach ($levels as $level) {
            ExperienceLevel::updateOrCreate(
                [
                    'slug' => Str::slug($level['name']),
                ],
                [
                    'name' => $level['name'],
                    'minimum_years' => $level['minimum_years'],
                    'maximum_years' => $level['maximum_years'],
                    'sort_order' => $level['sort_order'],
                ]
            );
        }
    }
}