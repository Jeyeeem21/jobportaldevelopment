<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['general','site_name','JobPortal','text',true],
            ['general','site_tagline','Find Opportunities. Build Futures.','text',true],
            ['general','default_currency','PHP','text',true],
            ['general','timezone','Asia/Manila','text',false],
            ['homepage','hero_badge','Thousands of opportunities await','text',true],
            ['homepage','hero_title','Find the right job. Build the future you want.','text',true],
            ['homepage','hero_description','Discover jobs from trusted employers and growing teams.','textarea',true],
            ['homepage','featured_jobs_limit','6','integer',false],
            ['homepage','featured_companies_limit','6','integer',false],
            ['homepage','show_home_stats','1','boolean',true],
            ['homepage','show_featured_jobs','1','boolean',true],
            ['homepage','show_categories','1','boolean',true],
            ['recruitment','require_company_verification','1','boolean',false],
            ['recruitment','require_job_approval','1','boolean',false],
            ['recruitment','allow_employer_registration','1','boolean',true],
            ['recruitment','allow_applicant_registration','1','boolean',true],
            ['recruitment','job_expiration_days','60','integer',false],
            ['recruitment','max_resume_size_mb','5','integer',false],
            ['security','login_max_attempts','5','integer',false],
            ['security','login_lockout_minutes','1','integer',false],
            ['security','password_min_length','8','integer',false],
            ['security','session_lifetime_minutes','120','integer',false],
            ['maintenance','maintenance_enabled','0','boolean',true],
            ['maintenance','registration_enabled','1','boolean',true],
            ['maintenance','job_posting_enabled','1','boolean',true],
            ['maintenance','application_enabled','1','boolean',true],
        ];

        foreach ($items as [$group,$key,$value,$type,$public]) {
            SiteSetting::query()->updateOrCreate(
                ['key'=>$key],
                ['group'=>$group,'value'=>$value,'type'=>$type,'is_public'=>$public]
            );
        }
    }
}
