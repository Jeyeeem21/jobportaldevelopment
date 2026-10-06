<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\EmployerProfile;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PortalAuditTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create([
            'first_name' => 'Audit', 'last_name' => ucfirst($role),
            'email' => $role.'@example.test', 'password' => 'TestPassword!123',
            'role' => $role, 'status' => 'active',
        ]);
    }

    private function exportPreview(string $url, string $name): void
    {
        if (! getenv('PORTAL_AUDIT_EXPORT')) return;
        $response = $this->get($url)->assertOk();
        $directory = storage_path('app/audit-preview');
        if (! is_dir($directory)) mkdir($directory, 0755, true);
        file_put_contents($directory.'/'.$name.'.html', str_replace('http://localhost/build/', '/build/', $response->getContent()));
    }

    public function test_all_named_links_and_controller_actions_exist(): void
    {
        foreach (Route::getRoutes() as $route) {
            $action = $route->getActionName();
            if (! str_contains($action, '@')) continue;
            [$class, $method] = explode('@', $action);
            $this->assertTrue(method_exists($class, $method), $action);
        }
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views')));
        foreach ($files as $file) {
            if (! $file->isFile()) continue;
            preg_match_all('/(?<![>\w])route\(\s*[\'"]([^\'"]+)[\'"]\s*(?=[,)])/', file_get_contents($file->getPathname()), $matches);
            foreach ($matches[1] as $name) {
                $this->assertTrue(Route::has($name), $file->getPathname().': '.$name);
            }
        }
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/jobs', '/jobs/featured', '/jobs/remote', '/categories', '/companies', '/seminars', '/resources', '/resources/resume-guide', '/resources/interview-tips', '/resources/articles/how-to-start-a-new-career', '/terms', '/privacy', '/login', '/register', '/forgot-password'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_applicant_modules_render(): void
    {
        $this->actingAs($this->user('applicant'));
        foreach (['dashboard', 'jobs', 'profile', 'resumes', 'applications', 'saved-jobs', 'settings', 'seminars', 'skills', 'recommended-jobs'] as $module) {
            $this->get('/applicant/'.$module)->assertOk();
        }
    }

    public function test_auth_statistics_follow_database_changes(): void
    {
        $employer = $this->user('employer');
        $applicant = $this->user('applicant');
        $company = Company::create(['name' => 'Stats Company', 'slug' => 'stats-company', 'status' => 'active']);
        $category = \App\Models\JobCategory::create(['name' => 'Stats Category', 'slug' => 'stats-category']);
        $type = \App\Models\JobType::create(['name' => 'Stats Type', 'slug' => 'stats-type']);
        $setup = \App\Models\WorkSetup::create(['name' => 'Stats Setup', 'slug' => 'stats-setup']);
        $job = \App\Models\Job::create([
            'company_id' => $company->id, 'posted_by' => $employer->id,
            'category_id' => $category->id, 'job_type_id' => $type->id, 'work_setup_id' => $setup->id,
            'title' => 'Stats Job', 'slug' => 'stats-job', 'reference_no' => 'STATS-001',
            'description' => 'Test job', 'location' => 'Manila', 'status' => 'published',
            'approval_status' => 'approved', 'published_at' => now(),
        ]);
        $application = \App\Models\JobApplication::create([
            'application_no' => 'STATS-APP-001', 'job_id' => $job->id,
            'applicant_id' => $applicant->id, 'status' => 'hired', 'applied_at' => now(),
        ]);
        foreach (['/login', '/register'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            foreach (['Open Jobs', 'Employers', 'Successful Hires'] as $label) {
                $this->assertMatchesRegularExpression('/<strong[^>]*>1<\/strong>\s*<small[^>]*>'.preg_quote($label, '/').'<\/small>/', $html);
            }
            $this->assertStringNotContainsString('10K+', $html);
        }
        $employer->update(['status' => 'suspended']);
        $job->update(['status' => 'closed']);
        $application->update(['status' => 'rejected']);
        foreach (['/login', '/register'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            foreach (['Open Jobs', 'Employers', 'Successful Hires'] as $label) {
                $this->assertMatchesRegularExpression('/<strong[^>]*>0<\/strong>\s*<small[^>]*>'.preg_quote($label, '/').'<\/small>/', $html);
            }
        }
    }

    public function test_employer_modules_render(): void
    {
        $user = $this->user('employer');
        $company = Company::create(['name' => 'Audit Company', 'slug' => 'audit-company', 'created_by' => $user->id, 'status' => 'active', 'verification_status' => 'verified']);
        EmployerProfile::create(['user_id' => $user->id, 'company_id' => $company->id]);
        $this->actingAs($user);
        foreach (['dashboard', 'company', 'jobs', 'jobs/create', 'applicants', 'profile', 'settings', 'talents'] as $module) {
            $this->get('/employer/'.$module)->assertOk();
        }
    }

    public function test_admin_modules_render(): void
    {
        $this->actingAs($this->user('admin'));
        foreach (['dashboard', 'users', 'companies', 'jobs', 'jobs/create', 'applications', 'activity-logs', 'profile', 'seminars', 'seminars/create', 'talents', 'reports', 'reports/companies', 'reports/youth', 'reports/jobs', 'reports/seminars'] as $module) {
            $this->get('/admin/'.$module)->assertOk();
        }
        foreach (\App\Http\Controllers\Admin\SettingController::GROUPS as $group) {
            $this->get('/admin/settings/'.$group)->assertOk();
        }
        foreach (['job-categories', 'job-types', 'work-setups', 'experience-levels', 'education-levels', 'educations'] as $type) {
            $this->get('/admin/lookups/'.$type)->assertOk();
        }
    }

    public function test_role_boundaries(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->actingAs($this->user('applicant'));
        $this->get('/admin/dashboard')->assertForbidden();
        $this->get('/employer/dashboard')->assertForbidden();
    }

    public function test_maintenance_keeps_admin_login_and_dashboard_available(): void
    {
        SiteSetting::putValue('maintenance_enabled', true, 'maintenance', 'boolean');
        $this->get('/')->assertStatus(503);
        $this->get('/login')->assertOk();
        $admin = $this->user('admin');
        $this->post('/login', ['email' => $admin->email, 'password' => 'TestPassword!123'])->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_settings_defaults_and_updates_are_not_stale(): void
    {
        $this->assertSame('First default', SiteSetting::getValue('missing', 'First default'));
        $this->assertSame('Second default', SiteSetting::getValue('missing', 'Second default'));
        SiteSetting::putValue('registration_enabled', false, 'maintenance', 'boolean');
        $this->get('/register')->assertNotFound();
        $this->get('/')->assertDontSee('href="'.route('register').'"', false);
        SiteSetting::putValue('registration_enabled', true, 'maintenance', 'boolean');
        $this->get('/register')->assertOk();
    }

    public function test_populated_modules_and_application_workflow(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        \Illuminate\Support\Facades\Storage::fake('local');
        $applicant = $this->user('applicant');
        $applicant->applicantProfile()->create(['is_searchable' => true, 'skills_public' => true]);
        $employer = $this->user('employer');
        $admin = $this->user('admin');
        $company = Company::create(['name' => 'Audit Employer', 'slug' => 'audit-employer', 'status' => 'active', 'verification_status' => 'verified']);
        EmployerProfile::create(['user_id' => $employer->id, 'company_id' => $company->id]);
        $category = \App\Models\JobCategory::create(['name' => 'Audit Category', 'slug' => 'audit-category', 'is_active' => true]);
        $jobType = \App\Models\JobType::create(['name' => 'Full time', 'slug' => 'full-time']);
        $setup = \App\Models\WorkSetup::create(['name' => 'Remote', 'slug' => 'remote']);
        $job = \App\Models\Job::create([
            'company_id' => $company->id, 'posted_by' => $employer->id,
            'category_id' => $category->id, 'job_type_id' => $jobType->id, 'work_setup_id' => $setup->id,
            'title' => 'Audit Developer', 'slug' => 'audit-developer', 'reference_no' => 'AUDIT-001',
            'description' => 'Test opportunity', 'location' => 'Manila', 'status' => 'published',
            'approval_status' => 'approved', 'application_deadline' => today(), 'published_at' => now(), 'expires_at' => now()->addDay(),
        ]);
        $resume = $applicant->resumes()->create(['title' => 'Audit Resume', 'file_name' => 'audit.pdf', 'file_path' => 'audit.pdf', 'is_default' => true]);
        \Illuminate\Support\Facades\Storage::disk('local')->put('audit.pdf', 'Test resume');
        $skill = \App\Models\Skill::create(['name' => 'Audit Skill', 'slug' => 'audit-skill', 'is_active' => true]);
        $job->jobSkills()->create(['skill_id' => $skill->id, 'is_required' => true, 'weight' => 3, 'minimum_proficiency' => 'beginner']);
        $this->get(route('jobs.show', $job))->assertOk();
        $this->get(route('companies.show', $company))->assertOk()->assertSee('Audit Developer');
        $this->get('/')->assertSee('category=audit-category', false);
        $this->actingAs($applicant);
        $this->post('/applicant/skills', ['skill_id' => $skill->id, 'proficiency_level' => 'advanced', 'years_experience' => 2])->assertSessionHasNoErrors()->assertRedirect();
        $this->post('/applicant/saved-jobs/'.$job->id)->assertRedirect();
        $this->get('/applicant/saved-jobs')->assertOk()->assertSee('Audit Developer')->assertDontSee("{'{'}", false);
        $this->get('/applicant/resumes')->assertOk()->assertSee('Audit Resume')->assertDontSee("{'{'}", false);
        $this->get('/applicant/jobs/'.$job->id.'/apply')->assertOk();
        $this->exportPreview('/applicant/resumes', 'applicant-resumes');
        $this->exportPreview('/applicant/skills', 'applicant-skills');
        $this->exportPreview('/applicant/saved-jobs', 'applicant-saved-jobs');
        $this->post('/applicant/jobs/'.$job->id.'/apply', ['resume_id' => $resume->id, 'confirmation' => 1])->assertSessionHasNoErrors()->assertRedirect();
        $application = $applicant->applications()->firstOrFail();
        $this->get('/applicant/recommended-jobs')->assertOk()->assertSee('Audit Developer')->assertSee('92% Match')->assertSee('1/1');
        $this->get('/applicant/dashboard')->assertOk()->assertSee('href="'.route('jobs.index').'"', false);
        foreach (['/applicant/applications', '/applicant/applications/'.$application->id, '/applicant/applications/'.$application->id.'/success', '/applicant/skills', '/applicant/recommended-jobs'] as $url) $this->get($url)->assertOk();
        $this->get('/applicant/resumes/'.$resume->id.'/download')->assertOk();
        $this->actingAs($employer);
        $this->get('/employer/dashboard')->assertOk();
        $this->get('/employer/talents?q=NotMatching')->assertOk()->assertViewHas('applicants', fn ($users) => $users->isEmpty());
        $this->get('/employer/talents?skills[]='.$skill->id)->assertOk()->assertViewHas('applicants', fn ($users) => $users->count() === 1);
        $applicant->applicantProfile()->update(['skills_public' => false]);
        $this->get('/employer/talents?skills[]='.$skill->id)->assertOk()->assertViewHas('applicants', fn ($users) => $users->isEmpty());
        $applicant->applicantProfile()->update(['skills_public' => true]);
        $this->exportPreview('/employer/jobs', 'employer-jobs');
        $this->exportPreview('/employer/jobs/'.$job->id.'/edit', 'employer-job-edit');
        foreach (['/employer/jobs', '/employer/jobs/'.$job->id, '/employer/jobs/'.$job->id.'/edit', '/employer/jobs/'.$job->id.'/skills', '/employer/applicants', '/employer/applicants/'.$application->id, '/employer/talents', '/employer/talents/'.$applicant->id] as $url) $this->get($url)->assertOk();
        $this->actingAs($admin);
        foreach (['dashboard', 'applications', 'reports', 'reports/companies', 'reports/youth', 'reports/jobs', 'reports/seminars'] as $module) $this->get('/admin/'.$module)->assertOk();
        $this->exportPreview('/admin/jobs', 'admin-jobs');
        $this->exportPreview('/admin/settings/security', 'admin-settings');
        $this->exportPreview('/admin/talents', 'admin-talents');
        foreach (['/admin/users', '/admin/users/'.$applicant->id, '/admin/companies/'.$company->id, '/admin/jobs/'.$job->id, '/admin/talents', '/admin/talents/'.$applicant->id] as $url) $this->assertSame(200, $this->get($url)->status(), $url);
        $this->get('/admin/applications/'.$application->id)->assertNotFound();
        $job->update(['posted_by' => $admin->id]);
        $this->get('/admin/applications/'.$application->id)->assertOk();
        $this->actingAs($employer);
        $jobData = $job->fresh()->only(['category_id', 'job_type_id', 'work_setup_id', 'location', 'description', 'number_of_positions', 'salary_currency', 'salary_period', 'status']);
        $jobData += ['title' => 'Renamed Audit Developer', 'seminar_requirement' => 'none'];
        $this->put('/employer/jobs/'.$job->id, $jobData)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('audit-developer', $job->fresh()->slug);
        $this->assertSame('pending', $job->fresh()->approval_status);
        SiteSetting::putValue('require_job_approval', false, 'recruitment', 'boolean');
        $this->put('/employer/jobs/'.$job->id, $jobData + ['resubmit_for_approval' => 1])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('approved', $job->fresh()->approval_status);
        $this->assertNotNull($job->fresh()->approved_at);
        $job->update(['expires_at' => now()->subDay()]);
        $this->get(route('jobs.show', $job))->assertNotFound();
        $this->get(route('companies.show', $company))->assertOk()->assertDontSee('Audit Developer');
        $this->actingAs($applicant);
        $this->get('/applicant/saved-jobs')->assertSee('No saved jobs yet');
        $this->get('/applicant/jobs/'.$job->id.'/apply')->assertNotFound();
    }

    public function test_suspended_sessions_are_blocked(): void
    {
        $user = $this->user('applicant');
        $user->update(['status' => 'suspended']);
        $this->actingAs($user)->get('/applicant/dashboard')->assertForbidden();
        $this->post('/logout')->assertRedirect('/');
    }

    public function test_seminar_registration_capacity_and_cancellation(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $this->travelTo(today()->setTime(8, 0));
        $seminar = \App\Models\Seminar::create([
            'title' => 'Audit Training', 'slug' => 'audit-training', 'speaker_name' => 'Audit Speaker',
            'description' => 'Test seminar', 'seminar_date' => today(), 'start_time' => '14:00', 'end_time' => '16:00',
            'timezone' => config('app.timezone'), 'capacity' => 1, 'status' => 'published',
        ]);
        $this->get(route('seminars.show', $seminar))->assertOk();
        $applicant = $this->user('applicant');
        $this->actingAs($applicant)->post(route('applicant.seminars.register', $seminar))->assertRedirect();
        $registration = \App\Models\SeminarRegistration::where('applicant_id', $applicant->id)->firstOrFail();
        $this->get('/applicant/seminar-registrations/'.$registration->id)->assertOk();
        $other = User::create(['first_name' => 'Other', 'last_name' => 'Applicant', 'email' => 'other@example.test', 'password' => 'password', 'role' => 'applicant', 'status' => 'active']);
        $this->actingAs($other)->post(route('applicant.seminars.register', $seminar))->assertStatus(422);
        $this->get('/applicant/seminar-registrations/'.$registration->id)->assertForbidden();
        $this->actingAs($applicant)->patch('/applicant/seminar-registrations/'.$registration->id.'/cancel')->assertRedirect();
        $this->assertSame('cancelled', $registration->fresh()->status);
        $this->actingAs($this->user('admin'));
        foreach (['admin.seminars.show', 'admin.seminars.edit', 'admin.seminars.attendance', 'admin.seminars.certificates.edit'] as $name) $this->get(route($name, $seminar))->assertOk();
    }

    public function test_admin_settings_reach_frontend(): void
    {
        $this->actingAs($this->user('admin'));
        $this->put('/admin/settings/homepage', ['hero_title' => 'Audit Opportunities', 'show_home_stats' => 1, 'show_featured_jobs' => 1, 'show_categories' => 0])->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Audit Opportunities')->assertDontSee('id="categories"', false);
        $this->put('/admin/settings/legal', ['terms_of_service' => 'Audit terms content', 'privacy_policy' => 'Audit privacy content'])->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/terms')->assertSee('Audit terms content');
        $this->get('/privacy')->assertSee('Audit privacy content');
    }
}
