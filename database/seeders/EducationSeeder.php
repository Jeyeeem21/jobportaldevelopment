<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\EducationLevel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        $bachelors = EducationLevel::query()
            ->where('slug', 'bachelors-degree')
            ->first();

        $courses = [
            'BS Information Technology',
            'BS Computer Science',
            'BS Information Systems',
            'BS Accountancy',
            'BS Business Administration',
            'BS Marketing Management',
            'BS Human Resource Management',
            'BS Civil Engineering',
            'BS Mechanical Engineering',
            'BS Electrical Engineering',
            'BS Nursing',
            'BS Pharmacy',
            'BS Psychology',
            'BS Education',
            'BS Hospitality Management',
            'BS Tourism Management',
            'BS Criminology',
            'BS Architecture',
            'BS Agriculture',
            'BS Biology',
            'BS Chemistry',
            'BS Mathematics',
            'AB English',
            'AB Communication',
            'AB Political Science',
            'Others',
        ];

        foreach ($courses as $index => $course) {
            Education::query()->updateOrCreate(
                ['slug' => Str::slug($course)],
                [
                    'education_level_id' => $bachelors?->id,
                    'name' => $course,
                    'description' => null,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
