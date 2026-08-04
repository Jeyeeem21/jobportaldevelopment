<?php

namespace Database\Seeders;

use App\Models\Seminar;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SeminarSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()
            ->where('role', 'admin')
            ->first();

        $title = 'Building a Successful Career in Technology';

        Seminar::query()->updateOrCreate(
            ['slug' => Str::slug($title)],
            [
                'created_by' => $admin?->id,
                'title' => $title,
                'speaker_name' => 'Maria Santos',
                'speaker_title' => 'Senior Engineering Manager',
                'speaker_company' => 'TechNova Solutions',
                'short_description' => 'Learn practical strategies for building a sustainable and successful technology career.',
                'description' => "This online seminar covers career planning, skills development, portfolio building, interview preparation, and professional growth in the technology industry.",
                'learning_outcomes' => "Create a practical career roadmap\nIdentify high-value technical and soft skills\nImprove your resume and professional profile\nPrepare effectively for job interviews",
                'requirements' => "Stable internet connection\nNotebook or note-taking application\nInterest in technology careers",
                'seminar_date' => now()->addDays(14)->toDateString(),
                'start_time' => '14:00',
                'end_time' => '16:00',
                'timezone' => 'Asia/Manila',
                'platform' => 'Zoom',
                'meeting_link' => 'https://zoom.us/j/example',
                'capacity' => 100,
                'registration_deadline' => now()->addDays(13),
                'is_free' => true,
                'registration_fee' => 0,
                'status' => 'published',
                'is_featured' => true,
            ]
        );
    }
}
