<?php

namespace Database\Seeders;

use App\Models\JobType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['Full Time',1],
            ['Part Time',2],
            ['Contract',3],
            ['Project Based',4],
            ['Temporary',5],
            ['Internship',6],
            ['Freelance',7],
            ['Seasonal',8],
        ];

        foreach ($types as $type) {
            JobType::updateOrCreate(
                ['name' => $type[0]],
                [
                    'slug' => Str::slug($type[0]),
                    'sort_order' => $type[1],
                    'is_active' => true,
                ]
            );
        }
    }
}