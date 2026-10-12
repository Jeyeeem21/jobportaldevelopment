<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // JobCategorySeeder::class,
            // JobTypeSeeder::class,
            // WorkSetupSeeder::class,
            // ExperienceLevelSeeder::class,
            // EducationLevelSeeder::class,
            // SkillSeeder::class,
            // ApplicationEmailSettingSeeder::class,
            // // EducationSeeder::class,
            // SeminarSeeder::class,
            // SiteSettingSeeder::class,
            IndustrySeeder::class,
            // CompanySizeSeeder::class,
        ]);
    }
}
