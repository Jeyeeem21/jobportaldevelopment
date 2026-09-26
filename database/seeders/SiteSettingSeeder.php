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
            ['general','site_description','Connecting talented people with meaningful opportunities.','textarea',true],
            ['general','site_logo',null,'text',true],
            ['general','site_favicon',null,'text',true],

            ['homepage','hero_badge','Thousands of opportunities await','text',true],
            ['homepage','hero_title','Find the right job. Build the future you want.','text',true],
            ['homepage','hero_description','Discover jobs from trusted employers and growing teams.','textarea',true],
            ['homepage','featured_jobs_limit','6','integer',false],
            ['homepage','featured_companies_limit','6','integer',false],
            ['homepage','show_home_stats','1','boolean',true],
            ['homepage','show_featured_jobs','1','boolean',true],
            ['homepage','show_categories','1','boolean',true],
            ['contact','contact_email',null,'text',true],
            ['contact','support_email',null,'text',true],
            ['contact','contact_phone',null,'text',true],
            ['contact','office_address',null,'textarea',true],
            ['contact','office_hours',null,'text',true],
            ['email','mail_from_name','JobPortal','text',false],
            ['email','mail_from_address',null,'text',false],
            ['email','admin_notification_email',null,'text',false],
            ['email','notify_admin_new_employer','1','boolean',false],
            ['email','notify_admin_new_job','1','boolean',false],
            ['email','notify_employer_job_approval','1','boolean',false],
            ['email','notify_applicant_status_change','1','boolean',false],
            ['email','notify_applicant_application_submitted','1','boolean',false],
            ['email','notify_employer_new_application','1','boolean',false],
            ['email','notify_admin_new_application','0','boolean',false],
            ['email','notify_applicant_interview','1','boolean',false],
            ['email','notify_applicant_job_offer','1','boolean',false],
            ['seo','meta_title','JobPortal','text',true],
            ['seo','meta_description','Find jobs, connect with employers, and build your career.','textarea',true],
            ['seo','meta_keywords','jobs, careers, employers','textarea',true],
            ['seo','og_image',null,'text',true],
            ['seo','google_analytics_id',null,'text',false],
            ['social','facebook_url',null,'text',true],
            ['social','linkedin_url',null,'text',true],
            ['social','instagram_url',null,'text',true],
            ['social','youtube_url',null,'text',true],
            ['social','x_url',null,'text',true],
            ['recruitment','require_company_verification','1','boolean',false],
            ['recruitment','require_job_approval','1','boolean',false],
            ['recruitment','allow_employer_registration','1','boolean',true],
            ['recruitment','allow_applicant_registration','1','boolean',true],
            ['recruitment','job_expiration_days','60','integer',false],
            ['recruitment','max_resume_size_mb','5','integer',false],
            ['security','login_max_attempts','5','integer',false],
            ['security','login_lockout_minutes','1','integer',false],
            ['security','password_min_length','8','integer',false],
            ['security','require_email_verification','0','boolean',false],
            ['security','force_https','0','boolean',false],
            ['security','session_lifetime_minutes','120','integer',false],
            ['maintenance','maintenance_enabled','0','boolean',true],
            ['maintenance','maintenance_title','We’ll be back soon','text',true],
            ['maintenance','maintenance_message','The site is temporarily unavailable while maintenance is in progress.','textarea',true],
            ['maintenance','maintenance_allowed_ips',null,'textarea',false],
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
