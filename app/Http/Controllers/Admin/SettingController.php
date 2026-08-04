<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\AdminActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public const GROUPS = [
        'general', 'homepage', 'contact', 'email', 'seo',
        'social', 'recruitment', 'security', 'maintenance',
    ];

    public function edit(string $group): View
    {
        abort_unless(in_array($group, self::GROUPS, true), 404);

        return view('admin.settings.edit', [
            'group' => $group,
            'settings' => SiteSetting::query()
                ->where('group', $group)
                ->pluck('value', 'key'),
            'fields' => $this->fields($group),
        ]);
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        abort_unless(in_array($group, self::GROUPS, true), 404);

        foreach ($this->fields($group) as $field) {
            $key = $field['key'];
            $type = $field['type'];

            if ($type === 'image') {
                if ($request->hasFile($key)) {
                    $old = SiteSetting::getValue($key);

                    if ($old) {
                        Storage::disk('public')->delete($old);
                    }

                    SiteSetting::putValue(
                        $key,
                        $request->file($key)->store("site/{$group}", 'public'),
                        $group,
                        'text',
                        $field['public']
                    );
                }

                continue;
            }

            SiteSetting::putValue(
                $key,
                $type === 'boolean' ? $request->boolean($key) : $request->input($key),
                $group,
                $type,
                $field['public']
            );
        }

        AdminActivity::log('settings.updated', null, "Updated {$group} settings.");

        return back()->with('success', ucfirst($group).' settings updated successfully.');
    }

    private function fields(string $group): array
    {
        $map = [
            'general' => [
                ['site_name', 'Site Name', 'text', true],
                ['site_tagline', 'Site Tagline', 'text', true],
                ['site_description', 'Site Description', 'textarea', true],
                ['site_logo', 'Site Logo', 'image', true],
                ['site_favicon', 'Favicon', 'image', true],
                ['default_currency', 'Default Currency', 'text', true],
                ['timezone', 'Timezone', 'text', false],
            ],
            'homepage' => [
                ['hero_badge', 'Hero Badge', 'text', true],
                ['hero_title', 'Hero Title', 'text', true],
                ['hero_description', 'Hero Description', 'textarea', true],
                ['hero_image', 'Hero Image', 'image', true],
                ['featured_jobs_limit', 'Featured Jobs Limit', 'integer', false],
                ['featured_companies_limit', 'Featured Companies Limit', 'integer', false],
                ['show_home_stats', 'Show Homepage Statistics', 'boolean', true],
                ['show_featured_jobs', 'Show Featured Jobs', 'boolean', true],
                ['show_categories', 'Show Categories', 'boolean', true],
            ],
            'contact' => [
                ['contact_email', 'Contact Email', 'text', true],
                ['support_email', 'Support Email', 'text', true],
                ['contact_phone', 'Contact Phone', 'text', true],
                ['office_address', 'Office Address', 'textarea', true],
                ['office_hours', 'Office Hours', 'text', true],
            ],
            'email' => [
                ['mail_from_name', 'Mail From Name', 'text', false],
                ['mail_from_address', 'Mail From Address', 'text', false],
                ['admin_notification_email', 'Admin Notification Email', 'text', false],
                ['notify_admin_new_employer', 'Notify Admin: New Employer', 'boolean', false],
                ['notify_admin_new_job', 'Notify Admin: New Job', 'boolean', false],
                ['notify_employer_job_approval', 'Notify Employer: Job Approval', 'boolean', false],
                ['notify_applicant_status_change', 'Notify Applicant: Status Change', 'boolean', false],
            ],
            'seo' => [
                ['meta_title', 'Default Meta Title', 'text', true],
                ['meta_description', 'Default Meta Description', 'textarea', true],
                ['meta_keywords', 'Meta Keywords', 'textarea', true],
                ['og_image', 'Open Graph Image', 'image', true],
                ['google_analytics_id', 'Google Analytics ID', 'text', false],
            ],
            'social' => [
                ['facebook_url', 'Facebook URL', 'text', true],
                ['linkedin_url', 'LinkedIn URL', 'text', true],
                ['instagram_url', 'Instagram URL', 'text', true],
                ['youtube_url', 'YouTube URL', 'text', true],
                ['x_url', 'X / Twitter URL', 'text', true],
            ],
            'recruitment' => [
                ['require_company_verification', 'Require Company Verification', 'boolean', false],
                ['require_job_approval', 'Require Job Approval', 'boolean', false],
                ['allow_employer_registration', 'Allow Employer Registration', 'boolean', true],
                ['allow_applicant_registration', 'Allow Applicant Registration', 'boolean', true],
                ['job_expiration_days', 'Default Job Expiration Days', 'integer', false],
                ['max_resume_size_mb', 'Maximum Resume Size (MB)', 'integer', false],
            ],
            'security' => [
                ['login_max_attempts', 'Maximum Login Attempts', 'integer', false],
                ['login_lockout_minutes', 'Login Lockout Minutes', 'integer', false],
                ['password_min_length', 'Minimum Password Length', 'integer', false],
                ['require_email_verification', 'Require Email Verification', 'boolean', false],
                ['force_https', 'Force HTTPS', 'boolean', false],
                ['session_lifetime_minutes', 'Session Lifetime Minutes', 'integer', false],
            ],
            'maintenance' => [
                ['maintenance_enabled', 'Maintenance Mode', 'boolean', true],
                ['maintenance_title', 'Maintenance Title', 'text', true],
                ['maintenance_message', 'Maintenance Message', 'textarea', true],
                ['maintenance_allowed_ips', 'Allowed IP Addresses', 'textarea', false],
                ['registration_enabled', 'Registration Enabled', 'boolean', true],
                ['job_posting_enabled', 'Job Posting Enabled', 'boolean', true],
                ['application_enabled', 'Job Application Enabled', 'boolean', true],
            ],
        ];

        return collect($map[$group])->map(fn ($field) => [
            'key' => $field[0],
            'label' => $field[1],
            'type' => $field[2],
            'public' => $field[3],
        ])->all();
    }
}
