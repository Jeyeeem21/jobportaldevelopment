<?php

namespace Database\Seeders;

use App\Models\EducationLevel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EducationLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['Elementary', 1],
            ['Junior High School', 2],
            ['Senior High School', 3],
            ['Vocational', 4],
            ['Associate Degree', 5],
            ["Bachelor's Degree", 6],
            ["Master's Degree", 7],
            ['Doctorate (PhD)', 8],
            ['Professional License', 9],
        ];

        foreach ($levels as $level) {
            EducationLevel::updateOrCreate(
                [
                    'slug' => Str::slug($level[0]),
                ],
                [
                    'name' => $level[0],
                    'slug' => Str::slug($level[0]),
                    'sort_order' => $level[1],
                ]
            );
        }
    }
}