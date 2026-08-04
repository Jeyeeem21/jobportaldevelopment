<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class ApplicationEmailSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['notify_applicant_application_submitted', '1'],
            ['notify_employer_new_application', '1'],
            ['notify_admin_new_application', '0'],
            ['notify_applicant_status_change', '1'],
            ['notify_applicant_interview', '1'],
            ['notify_applicant_job_offer', '1'],
        ];

        foreach ($settings as [$key, $value]) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'group' => 'email',
                    'value' => $value,
                    'type' => 'boolean',
                    'is_public' => false,
                ]
            );
        }
    }
}
