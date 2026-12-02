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

    private function verifyLatestLoginCode(string $dashboard): void
    {
        $mail = \Illuminate\Support\Facades\Mail::sent(\App\Mail\LoginCode::class)->last();
        $this->assertNotNull($mail);
        $this->assertGuest();
        $this->get(route('login.otp'))->assertOk();
        $this->post(route('login.otp.verify'), ['otp' => $mail->code])
            ->assertSessionHasNoErrors()->assertRedirect($dashboard);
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
        $this->get('/messages')->assertOk();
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
        $this->get('/messages')->assertOk();
    }

    public function test_admin_modules_render(): void
    {
        $this->actingAs($this->user('admin'));
        foreach (['dashboard', 'users', 'companies', 'jobs', 'jobs/create', 'applications', 'activity-logs', 'profile', 'seminars', 'seminars/create', 'talents', 'reports', 'reports/companies', 'reports/youth', 'reports/jobs', 'reports/seminars'] as $module) {
            $this->get('/admin/'.$module)->assertOk();
        }
        $this->get('/messages')->assertOk();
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
        \Illuminate\Support\Facades\Mail::fake();
        SiteSetting::putValue('maintenance_enabled', true, 'maintenance', 'boolean');
        $this->get('/')->assertStatus(503);
        $this->get('/login')->assertOk();
        $admin = $this->user('admin');
        $this->post('/login', ['email' => $admin->email, 'password' => 'TestPassword!123'])->assertRedirect('/admin/dashboard');
        \Illuminate\Support\Facades\Mail::assertNothingSent();
        $this->assertNotNull($admin->fresh()->last_login_at);
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_employer_login_still_requires_email_otp(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $employer = $this->user('employer');

        $this->post('/login', ['email' => $employer->email, 'password' => 'TestPassword!123'])
            ->assertRedirect(route('login.otp'));
        $this->assertNull($employer->fresh()->last_login_at);
        $this->verifyLatestLoginCode('/employer/dashboard');
        $this->assertAuthenticatedAs($employer);
    }

    public function test_employer_without_company_sees_job_posting_setup_dialog(): void
    {
        $this->actingAs($this->user('employer'))->get(route('employer.dashboard'))
            ->assertOk()->assertSee('aria-haspopup="dialog"', false)
            ->assertSee('Set up your company profile before posting a job.');

        $this->get('/employer/jobs')->assertOk()
            ->assertSee('x-init="$el.showModal()"', false)
            ->assertSee('Set up your company profile before posting a job.');

        $this->get(route('employer.jobs.create'))->assertRedirect(route('employer.dashboard'))
            ->assertSessionHas('showJobPostingSetup');
        $this->get(route('employer.dashboard'))->assertOk()
            ->assertSee('x-init="$el.showModal()"', false);
    }

    public function test_employer_without_company_sees_applicant_setup_dialog(): void
    {
        $this->actingAs($this->user('employer'))->get('/employer/applicants')
            ->assertOk()
            ->assertSee('x-init="$el.showModal()"', false)
            ->assertSee('Set up your company profile before reviewing applicants.')
            ->assertDontSee('All job posts');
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
        $jobUrl = route('jobs.show', $job->slug);
        $this->get($jobUrl)->assertOk()->assertSee('aria-haspopup="dialog"', false);
        $this->get(route('applicant.jobs.apply.create', $job))
            ->assertRedirect($jobUrl)->assertSessionHas('showApplicationSetup');
        $this->get($jobUrl)->assertOk()
            ->assertSee('Complete at least 80% of your applicant profile before applying.')
            ->assertSee('x-init="$el.showModal()"', false);
        $this->post(route('applicant.jobs.apply.store', $job), ['resume_id' => $resume->id, 'confirmation' => 1])
            ->assertRedirect($jobUrl)->assertSessionHas('showApplicationSetup');
        $this->assertFalse($applicant->applications()->exists());
        $this->get('/applicant/skills')->assertOk()->assertSeeInOrder(['Audit Skill', 'advanced', '2 years experience']);
        $profileData = [
            'first_name' => 'Audit', 'last_name' => 'Applicant', 'phone' => '09123456789',
            'headline' => 'Applicant headline', 'professional_summary' => 'Applicant about information',
            'date_of_birth' => '2000-01-01', 'gender' => 'female', 'civil_status' => 'single',
            'nationality' => 'Filipino', 'address' => 'Complete applicant address',
            'years_of_experience' => 0, 'employment_status' => 'unemployed',
            'preferred_work_setup' => 'any', 'preferred_job_type' => 'any',
            'is_searchable' => 1,
        ];
        $this->put('/applicant/profile', $profileData)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame(100, $applicant->applicantProfile()->firstOrFail()->profile_completion);
        $this->assertSame(today()->year - 2000, $applicant->applicantProfile()->firstOrFail()->age);
        $this->get('/applicant/dashboard')->assertOk()->assertSee('100%')->assertSee('Audit Developer');
        $this->exportPreview('/applicant/dashboard', 'applicant-dashboard');
        $this->exportPreview('/applicant/profile', 'applicant-profile');
        $this->post('/applicant/saved-jobs/'.$job->id)->assertRedirect();
        $this->postJson('/applicant/saved-jobs/'.$job->id)->assertOk()->assertJson(['saved' => true]);
        $this->assertSame(1, $applicant->savedJobs()->count());
        $this->get('/jobs')->assertOk()->assertSee('aria-pressed="true"', false);
        $this->exportPreview('/jobs', 'jobs');
        $this->get('/applicant/saved-jobs')->assertOk()->assertSee('Audit Developer')->assertDontSee("{'{'}", false);
        $this->get('/applicant/resumes')->assertOk()->assertSee('Audit Resume')->assertDontSee("{'{'}", false);
        $this->get('/applicant/jobs/'.$job->id.'/apply')->assertOk();
        $this->exportPreview('/applicant/resumes', 'applicant-resumes');
        $this->exportPreview('/applicant/skills', 'applicant-skills');
        $this->get('/applicant/saved-jobs')->assertOk()
            ->assertSee('href="'.route('applicant.jobs.index').'"', false);
        $this->get(route('jobs.show', $job))->assertOk()
            ->assertSee('data-portal-role="applicant"', false)
            ->assertSee('href="'.route('applicant.jobs.index').'"', false);
        $this->exportPreview('/applicant/saved-jobs', 'applicant-saved-jobs');
        $this->post('/applicant/jobs/'.$job->id.'/apply', ['resume_id' => $resume->id, 'confirmation' => 1])->assertSessionHasNoErrors()->assertRedirect();
        $application = $applicant->applications()->firstOrFail();
        $this->get('/applicant/recommended-jobs')->assertOk()->assertSee('Audit Developer')->assertSee('92% Match')->assertSee('1/1');
        // A single shared skill must qualify even when many requirements lower the score below 15%.
        foreach (range(1, 10) as $number) {
            $missingSkill = \App\Models\Skill::create(['name' => 'Missing '.$number, 'slug' => 'missing-'.$number, 'is_active' => true]);
            $job->jobSkills()->create(['skill_id' => $missingSkill->id, 'is_required' => true, 'weight' => 5]);
        }
        $this->get('/applicant/recommended-jobs')->assertOk()->assertSee('Audit Developer');
        $this->get('/jobs')->assertOk()->assertSee('Recommended Jobs For You');
        $this->assertLessThan(15, \App\Models\JobMatchScore::where('job_id', $job->id)->firstOrFail()->match_score);
        $this->get('/applicant/dashboard')->assertOk()->assertSee('href="'.route('applicant.jobs.index').'"', false);
        foreach (['/applicant/applications', '/applicant/applications/'.$application->id, '/applicant/applications/'.$application->id.'/success', '/applicant/skills', '/applicant/recommended-jobs'] as $url) $this->get($url)->assertOk();
        $this->get('/applicant/resumes/'.$resume->id.'/download')->assertOk();
        $this->actingAs($employer);
        $this->get('/employer/dashboard')->assertOk();
        $this->patch('/employer/applicants/'.$application->id.'/status', ['status' => 'interview'])->assertSessionHasErrors(['interview_at', 'interview_mode']);
        $this->assertSame('submitted', $application->fresh()->status);
        $this->patch('/employer/applicants/'.$application->id.'/status', [
            'status' => 'interview', 'interview_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'interview_mode' => 'online', 'interview_meeting_link' => 'https://example.test/meeting',
            'interview_notes' => 'Bring your portfolio and prepare a short introduction.',
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('online', $application->fresh()->interview_mode);
        $this->exportPreview('/employer/applicants/'.$application->id, 'employer-applicant');
        $this->assertNotNull($application->fresh()->interview_at);
        $this->actingAs($applicant)->get('/applicant/applications?status=interview')->assertOk()->assertSee('Audit Developer');
        $this->actingAs($employer);
        \Illuminate\Support\Facades\Mail::assertQueued(\App\Mail\ApplicantInterviewScheduledMail::class);
        $this->actingAs($applicant)->get('/applicant/applications/'.$application->id)->assertOk()->assertSee('Join interview')->assertSee('Bring your portfolio');
        $this->actingAs($employer)->patch('/employer/applicants/'.$application->id.'/status', [
            'status' => 'interview', 'interview_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'interview_mode' => 'face_to_face', 'interview_location' => 'Office interview address',
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertNull($application->fresh()->interview_meeting_link);
        $this->patch('/employer/applicants/'.$application->id.'/status', [
            'status' => 'interview', 'interview_at' => now()->subDay()->format('Y-m-d\TH:i'),
            'interview_mode' => 'face_to_face',
        ])->assertSessionHasErrors(['interview_at', 'interview_location']);
        $otherEmployer = User::create(['first_name' => 'Other', 'last_name' => 'Employer', 'email' => 'other-employer@example.test', 'password' => 'password', 'role' => 'employer', 'status' => 'active']);
        $this->actingAs($otherEmployer)->patch('/employer/applicants/'.$application->id.'/status', ['status' => 'under_review'])->assertForbidden();
        $this->assertSame('interview', $application->fresh()->status);
        $this->actingAs($employer);
        $this->get('/employer/applicants?status=interview')->assertOk()->assertSee('Audit');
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
        $this->get('/admin/applications/'.$application->id)->assertOk();
        $this->get('/admin/applications?status=interview')->assertOk()->assertSee('Audit Developer');
        $this->get('/admin/users/'.$applicant->id)->assertOk()->assertSee('Complete applicant address')->assertSee('Filipino')->assertDontSee('name="first_name"', false);
        $this->exportPreview('/admin/users/'.$applicant->id, 'admin-user');
        $this->exportPreview('/admin/applications', 'admin-applications');
        $this->put('/admin/users/'.$applicant->id, ['role' => 'applicant', 'status' => 'active', 'first_name' => 'Tampered', 'email' => 'changed@example.test'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Audit', $applicant->fresh()->first_name);
        $this->assertSame('applicant@example.test', $applicant->fresh()->email);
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

    public function test_password_and_google_logins_record_last_login(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $applicant = $this->user('applicant');
        $this->post('/login', ['email' => $applicant->email, 'password' => 'TestPassword!123'])->assertRedirect(route('login.otp'));
        $this->assertNull($applicant->fresh()->last_login_at);
        $this->assertDatabaseHas('login_otp_attempts', [
            'user_id' => $applicant->id, 'status' => 'sent', 'failed_attempts' => 0, 'otp_code' => null,
        ]);
        $mail = \Illuminate\Support\Facades\Mail::sent(\App\Mail\LoginCode::class)->last();
        $wrongCode = $mail->code === '000000' ? '000001' : '000000';
        $this->post(route('login.otp.verify'), ['otp' => $wrongCode])->assertSessionHasErrors('otp');
        $this->assertDatabaseHas('login_otp_attempts', [
            'user_id' => $applicant->id, 'status' => 'sent', 'failed_attempts' => 1,
        ]);
        $this->assertGuest();
        $this->verifyLatestLoginCode('/applicant/dashboard');
        $this->assertNotNull($applicant->fresh()->last_login_at);
        $this->assertDatabaseHas('login_otp_attempts', [
            'user_id' => $applicant->id, 'status' => 'verified', 'failed_attempts' => 1,
        ]);
        $this->post('/logout');
        $this->post(route('login.otp.verify'), ['otp' => $mail->code])->assertRedirect(route('login'));
        $this->assertGuest();
        $applicant->forceFill(['last_login_at' => null])->save();
        $googleUser = (new \Laravel\Socialite\Two\User())->setRaw(['email_verified' => true])->map([
            'id' => 'audit-google-id', 'name' => 'Audit Applicant', 'email' => $applicant->email,
        ]);
        \Laravel\Socialite\Facades\Socialite::shouldReceive('driver')->with('google')->once()->andReturn(
            new class($googleUser) {
                public function __construct(private $googleUser) {}
                public function user() { return $this->googleUser; }
            }
        );
        $this->get(route('auth.google.callback'))->assertRedirect(route('login.otp'));
        $this->assertNull($applicant->fresh()->last_login_at);
        $this->verifyLatestLoginCode('/applicant/dashboard');
        $this->assertNotNull($applicant->fresh()->last_login_at);
    }

    public function test_login_otp_can_be_resent_after_sixty_seconds(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $this->freezeSecond();
        $applicant = $this->user('applicant');
        $this->post('/login', ['email' => $applicant->email, 'password' => 'TestPassword!123'])
            ->assertRedirect(route('login.otp'));
        $original = \Illuminate\Support\Facades\Mail::sent(\App\Mail\LoginCode::class)->last();
        $this->get(route('login.otp'))->assertViewHas('resendSeconds', 60);

        $this->travel(59)->seconds();
        $this->post(route('login.otp.resend'))->assertSessionHasErrors('resend');
        \Illuminate\Support\Facades\Mail::assertSentCount(1);

        $this->travel(1)->second();
        $this->post(route('login.otp.resend'))->assertRedirect(route('login.otp'))->assertSessionHas('otp_status');
        \Illuminate\Support\Facades\Mail::assertSentCount(2);
        $this->get(route('login.otp'))->assertViewHas('resendSeconds', 60);
        $this->assertDatabaseHas('login_otp_attempts', ['user_id' => $applicant->id, 'status' => 'superseded']);
        $this->post(route('login.otp.verify'), ['otp' => $original->code])->assertSessionHasErrors('otp');
        $this->verifyLatestLoginCode('/applicant/dashboard');
    }

    public function test_local_login_otp_preview_is_stored_in_database_and_removed_after_verification(): void
    {
        app()->instance('env', 'local');
        config(['cache.local_login_otp_preview' => true]);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        \Illuminate\Support\Facades\Mail::fake();
        $applicant = $this->user('applicant');

        $this->post('/login', ['email' => $applicant->email, 'password' => 'TestPassword!123'])
            ->assertRedirect(route('login.otp'));
        $mail = \Illuminate\Support\Facades\Mail::sent(\App\Mail\LoginCode::class)->last();
        $challengeKey = hash('sha256', session('login_challenge'));
        $this->assertDatabaseHas('login_otp_attempts', [
            'challenge_key' => $challengeKey, 'status' => 'sent', 'otp_code' => $mail->code,
        ]);
        $this->assertNull(\Illuminate\Support\Facades\Cache::store('database')
            ->get('login-otp-local-preview:'.session('login_challenge')));

        $this->post(route('login.otp.verify'), ['otp' => $mail->code])
            ->assertRedirect('/applicant/dashboard');
        $this->assertDatabaseHas('login_otp_attempts', [
            'challenge_key' => $challengeKey, 'status' => 'verified', 'otp_code' => null,
        ]);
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
        foreach (['admin.seminars.show', 'admin.seminars.edit', 'admin.seminars.attendance'] as $name) $this->get(route($name, $seminar))->assertOk();
        $excel = $this->get(route('admin.seminars.attendance.excel', $seminar))->assertOk();
        $this->assertStringStartsWith('PK', $excel->streamedContent());
        $pdf = $this->get(route('admin.seminars.attendance.pdf', $seminar))->assertOk();
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->patch(route('admin.seminars.registrations.status', [$seminar, $registration]), ['status' => 'attended'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertFalse(Route::has('admin.seminars.certificates.update'));
        $this->assertFalse(Route::has('admin.seminars.certificates.retry-failed'));
        $this->post('/admin/seminars/'.$seminar->id.'/certificate/generate-missing')->assertNotFound();
        $this->post('/admin/seminars/'.$seminar->id.'/certificate/regenerate-all')->assertNotFound();
        \Illuminate\Support\Facades\Storage::fake('public');
        (new \App\Jobs\GenerateSeminarCertificateJob($registration->id))->handle();
        $this->assertNull($registration->fresh()->certificate_generated_at);
        $this->actingAs($applicant)->get(route('applicant.seminars.show', $registration))
            ->assertOk()->assertDontSee('Certificate is being prepared');

        \Illuminate\Support\Facades\Storage::disk('public')->put('legacy/issued.pdf', '%PDF-1.4 issued certificate');
        $registration->update([
            'certificate_number' => 'LEGACY-AUDIT-001',
            'certificate_path' => 'legacy/issued.pdf',
            'certificate_generated_at' => now(),
        ]);
        $this->get(route('certificates.verify', $registration->certificate_number))->assertOk()->assertSee('Audit Training');
        $this->actingAs($applicant)->get(route('applicant.seminars.certificate.download', $registration))->assertOk();
        $this->actingAs($other)->get(route('applicant.seminars.certificate.download', $registration))->assertForbidden();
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

    public function test_resume_upload_default_visibility_and_ownership(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        \Illuminate\Support\Facades\Storage::fake('public');
        $applicant = $this->user('applicant');
        $this->actingAs($applicant);
        foreach (['First resume', 'Second resume'] as $title) {
            $this->post('/applicant/resumes', [
                'title' => $title,
                'resume' => \Illuminate\Http\UploadedFile::fake()->create('resume.pdf', 20, 'application/pdf'),
            ])->assertSessionHasNoErrors()->assertRedirect();
        }
        $first = $applicant->resumes()->oldest('id')->firstOrFail();
        $second = $applicant->resumes()->latest('id')->firstOrFail();
        $this->assertTrue($first->is_default);
        $this->patch('/applicant/resumes/'.$second->id.'/default')->assertRedirect();
        $this->assertFalse($first->fresh()->is_default);
        $this->assertTrue($second->fresh()->is_default);
        $this->put('/applicant/settings/visibility', ['public_resume_id' => $second->id, 'is_searchable' => 1, 'skills_public' => 1])->assertSessionHasNoErrors()->assertRedirect();
        $this->actingAs($this->user('employer'))->get('/talent-resumes/'.$second->id.'/download')->assertOk();
        $this->get('/talent-resumes/'.$first->id.'/download')->assertNotFound();
        $this->delete('/applicant/resumes/'.$second->id)->assertForbidden();
        $this->actingAs($applicant)->delete('/applicant/resumes/'.$second->id)->assertRedirect();
        $this->assertTrue($first->fresh()->is_default);
        \Illuminate\Support\Facades\Storage::disk('local')->assertMissing($second->file_path);
    }

    public function test_password_updates_for_all_roles(): void
    {
        foreach (['applicant', 'employer', 'admin'] as $role) {
            $user = $this->user($role);
            $url = $role === 'admin' ? '/admin/profile/password' : '/'.$role.'/settings/password';
            $this->actingAs($user)->put($url, ['current_password' => 'wrong', 'password' => 'NewPassword!123', 'password_confirmation' => 'NewPassword!123'])->assertSessionHasErrors('current_password');
            $this->put($url, ['current_password' => 'TestPassword!123', 'password' => 'NewPassword!123', 'password_confirmation' => 'NewPassword!123'])->assertSessionHasNoErrors()->assertRedirect();
            $this->assertTrue(\Illuminate\Support\Facades\Hash::check('NewPassword!123', $user->fresh()->password));
        }
    }

    public function test_admin_lookup_crud_and_colliding_slugs(): void
    {
        $this->actingAs($this->user('admin'));
        foreach ([
            'job-categories' => \App\Models\JobCategory::class,
            'job-types' => \App\Models\JobType::class,
            'work-setups' => \App\Models\WorkSetup::class,
            'experience-levels' => \App\Models\ExperienceLevel::class,
            'education-levels' => \App\Models\EducationLevel::class,
            'educations' => \App\Models\Education::class,
        ] as $type => $model) {
            $this->post('/admin/lookups/'.$type, ['name' => 'Audit Lookup', 'is_active' => 1])->assertSessionHasNoErrors()->assertRedirect();
            $item = $model::where('name', 'Audit Lookup')->firstOrFail();
            $this->put('/admin/lookups/'.$type.'/'.$item->id, ['name' => 'Updated Lookup', 'is_active' => 1])->assertSessionHasNoErrors()->assertRedirect();
            $this->get('/admin/lookups/'.$type.'?keyword=Updated')->assertOk()->assertSee('Updated Lookup');
            $this->delete('/admin/lookups/'.$type.'/'.$item->id)->assertSessionHasNoErrors()->assertRedirect();
            $this->assertNull($model::find($item->id));
        }
        foreach (['Name With Space', 'Name-With-Space'] as $name) {
            $this->post('/admin/lookups/job-types', ['name' => $name, 'is_active' => 1])->assertSessionHasNoErrors()->assertRedirect();
        }
        $this->assertSame(2, \App\Models\JobType::count());
    }

    public function test_admin_report_exports_and_date_validation(): void
    {
        $this->actingAs($this->user('admin'));
        foreach (['summary', 'companies', 'youth', 'jobs', 'seminars'] as $report) {
            $excel = $this->get('/admin/reports/export/excel?report='.$report)->assertOk();
            $this->assertStringStartsWith('PK', $excel->streamedContent());
            $pdf = $this->get('/admin/reports/export/pdf?report='.$report)->assertOk();
            $this->assertStringStartsWith('%PDF', $pdf->getContent());
        }
        $this->getJson('/admin/reports?from=invalid')->assertUnprocessable();
        $this->getJson('/admin/reports?from=2026-11-24&to=2026-11-01')->assertUnprocessable();
    }

    public function test_registration_and_password_reset_otp_workflow(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        foreach (['applicant', 'employer'] as $role) {
            $this->post('/register', [
                'role' => $role, 'first_name' => 'Registered', 'last_name' => ucfirst($role),
                'email' => 'registered-'.$role.'@example.test', 'password' => 'TestPassword!123',
                'password_confirmation' => 'TestPassword!123', 'terms' => 1,
                'headline' => 'New applicant', 'position' => 'Hiring Manager',
            ])->assertSessionHasNoErrors()->assertRedirect(route('login.otp'));
            $registered = User::where('email', 'registered-'.$role.'@example.test')->firstOrFail();
            $this->assertSame('pending', $registered->status);
            $this->assertNull($registered->email_verified_at);
            $this->get(route('login.otp'))->assertOk()->assertSee('Verify Registration');
            if ($role === 'employer') {
                $this->flushSession();
                $this->post('/login', ['email' => $registered->email, 'password' => 'TestPassword!123'])
                    ->assertRedirect(route('login.otp'));
            }
            $this->verifyLatestLoginCode('/'.$role.'/dashboard');
            $this->assertSame('active', $registered->fresh()->status);
            $this->assertNotNull($registered->fresh()->email_verified_at);
            $this->get('/'.$role.'/dashboard')->assertOk();
            $this->post('/logout')->assertRedirect();
        }
        $email = 'registered-applicant@example.test';
        $this->post('/forgot-password/send-otp', ['email' => $email])->assertSessionHasNoErrors()->assertRedirect(route('password.otp.verify.form'));
        $mail = \Illuminate\Support\Facades\Mail::sent(\App\Mail\PasswordResetOtpMail::class)->first();
        $this->assertNotNull($mail);
        $this->get('/forgot-password/verify-otp')->assertOk();
        $this->post('/forgot-password/verify-otp', ['otp' => $mail->otp])->assertSessionHasNoErrors()->assertRedirect(route('password.otp.reset.form'));
        $this->get('/forgot-password/reset')->assertOk();
        $this->post('/forgot-password/reset', ['password' => 'ResetPassword!123', 'password_confirmation' => 'ResetPassword!123'])->assertSessionHasNoErrors()->assertRedirect('/login');
        $this->assertNotNull(\App\Models\PasswordResetOtp::where('email', $email)->firstOrFail()->used_at);
        $this->post('/login', ['email' => $email, 'password' => 'ResetPassword!123'])->assertSessionHasNoErrors()->assertRedirect(route('login.otp'));
        $this->verifyLatestLoginCode('/applicant/dashboard');
    }

    public function test_admin_can_enable_login_and_registration_otp_independently(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        $admin = $this->user('admin');
        $securityUrl = route('admin.settings.edit', 'security');
        $options = [
            'login_max_attempts' => 5, 'login_lockout_minutes' => 1,
            'password_min_length' => 8, 'session_lifetime_minutes' => 120,
        ];
        SiteSetting::putValue('account_otp_enabled', false, 'security', 'boolean');
        $this->actingAs($admin)->get($securityUrl)->assertOk()
            ->assertViewHas('settings', fn ($settings) => $settings['login_otp_enabled'] === '0'
                && $settings['registration_otp_enabled'] === '0');

        foreach (['login', 'registration'] as $flow) {
            $this->actingAs($admin)->put($securityUrl, $options + [$flow.'_otp_enabled' => 1])
                ->assertSessionHasNoErrors()->assertRedirect();
            $this->assertSame($flow === 'login', SiteSetting::otpEnabled('login'));
            $this->assertSame($flow === 'registration', SiteSetting::otpEnabled('registration'));
            $this->post('/logout');

            $email = $flow.'-only@example.test';
            $this->post('/register', [
                'role' => 'applicant', 'first_name' => 'Test', 'last_name' => 'Applicant',
                'email' => $email, 'password' => 'TestPassword!123',
                'headline' => 'Applicant headline',
                'password_confirmation' => 'TestPassword!123', 'terms' => 1,
            ])->assertSessionHasNoErrors()->assertRedirect(
                $flow === 'registration' ? route('login.otp') : '/applicant/dashboard'
            );

            if ($flow === 'registration') {
                $this->verifyLatestLoginCode('/applicant/dashboard');
            } else {
                \Illuminate\Support\Facades\Mail::assertNothingSent();
            }

            $this->post('/logout');
            $this->post('/login', ['email' => $email, 'password' => 'TestPassword!123'])
                ->assertSessionHasNoErrors()->assertRedirect(
                    $flow === 'login' ? route('login.otp') : '/applicant/dashboard'
                );
            if ($flow === 'login') {
                $this->verifyLatestLoginCode('/applicant/dashboard');
            }
            $this->assertAuthenticatedAs(User::where('email', $email)->firstOrFail());
            $this->post('/logout');
        }
        \Illuminate\Support\Facades\Mail::assertSentCount(2);
    }

    public function test_admin_company_forms_save_and_display_optional_company_details(): void
    {
        $this->actingAs($this->user('admin'));
        $industry = \App\Models\Industry::create(['name' => 'Software Services', 'slug' => 'software-services']);
        $size = \App\Models\CompanySize::create(['name' => '11–50 employees']);
        $data = [
            'name' => 'Company Profile Test',
            'industry_id' => $industry->id,
            'company_size_id' => $size->id,
            'founded_year' => 2014,
            'registration_number' => 'REG-TEST-014',
            'postal_code' => '5200',
            'address' => 'Office address',
            'description' => 'Company overview',
        ];

        $this->get(route('admin.companies.create'))->assertOk()
            ->assertSee('Company Profile')->assertSee('Contact and Website')->assertSee('Office Address');
        $this->get(route('admin.jobs.create'))->assertOk()
            ->assertSee('id="company-modal"', false)->assertSee('name="founded_year"', false);
        $created = $this->postJson(route('admin.companies.quick-store'), $data)
            ->assertCreated()->assertJsonPath('company.name', $data['name']);
        $company = Company::findOrFail($created->json('company.id'));
        $this->assertDatabaseHas('companies', $data);
        $this->get(route('admin.companies.show', $company))->assertOk()
            ->assertSee('Software Services')->assertSee('11–50 employees')->assertSee('2014')->assertSee('5200');
        $this->get(route('admin.companies.edit', $company))->assertOk()->assertSee('value="2014"', false);
        $this->put(route('admin.companies.update', $company), array_replace($data, ['postal_code' => '5210']))
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.companies.show', $company));
        $this->assertSame('5210', $company->fresh()->postal_code);
    }

    public function test_company_setup_job_creation_moderation_and_skills(): void
    {
        $employer = $this->user('employer');
        $admin = $this->user('admin');
        $applicant = $this->user('applicant');
        $this->actingAs($employer)->put('/employer/company', [
            'name' => 'Workflow Company', 'description' => 'Hiring company', 'position' => 'Hiring Manager',
        ])->assertSessionHasNoErrors()->assertRedirect();
        $company = Company::where('name', 'Workflow Company')->firstOrFail();
        $this->get('/employer/jobs/create')->assertRedirect(route('employer.dashboard'))->assertSessionHas('showJobPostingSetup');
        $this->get(route('employer.dashboard'))->assertOk()
            ->assertSee('An administrator must verify your company profile before you can post a job.')
            ->assertSee('x-init="$el.showModal()"', false);
        $this->postJson(route('employer.jobs.skills.quick-store'), ['name' => 'Workflow Skill'])->assertForbidden();
        $this->actingAs($admin)->patch('/admin/companies/'.$company->id.'/status', [
            'verification_status' => 'verified', 'status' => 'active',
        ])->assertSessionHasNoErrors()->assertRedirect();
        $category = \App\Models\JobCategory::create(['name' => 'Workflow Category', 'slug' => 'workflow-category']);
        $type = \App\Models\JobType::create(['name' => 'Workflow Type', 'slug' => 'workflow-type']);
        $setup = \App\Models\WorkSetup::create(['name' => 'Workflow Setup', 'slug' => 'workflow-setup']);
        $data = [
            'title' => 'Workflow Job', 'description' => 'Workflow opportunity', 'location' => 'Manila',
            'category_id' => $category->id, 'job_type_id' => $type->id, 'work_setup_id' => $setup->id,
            'number_of_positions' => 1, 'salary_currency' => 'PHP', 'salary_period' => 'monthly',
            'status' => 'published', 'seminar_requirement' => 'none',
            'expires_at' => now()->addDay()->format('Y-m-d\TH:i'), 'gender_requirement' => 'female',
        ];
        $this->actingAs($employer->fresh())->get('/employer/jobs/create')->assertOk()
            ->assertSee('data-add-job-skill', false)->assertSee(route('employer.jobs.skills.quick-store'));
        $skillId = $this->postJson(route('employer.jobs.skills.quick-store'), ['name' => '  Workflow   Skill  '])
            ->assertCreated()->assertJsonPath('name', 'Workflow Skill')->json('id');
        $this->post('/employer/jobs', $data + ['skills' => [$skillId]])->assertSessionHasNoErrors()->assertRedirect();
        $job = \App\Models\Job::where('title', 'Workflow Job')->firstOrFail();
        $this->assertDatabaseHas('job_skills', ['job_id' => $job->id, 'skill_id' => $skillId]);
        $this->assertSame('pending', $job->approval_status);
        $this->get(route('jobs.show', $job))->assertNotFound();
        $this->actingAs($admin)->get('/admin/jobs/create')->assertOk()
            ->assertSee('data-add-job-skill', false)->assertSee(route('admin.jobs.skills.quick-store'));
        $this->postJson(route('admin.jobs.skills.quick-store'), ['name' => 'workflow skill'])
            ->assertOk()->assertJsonPath('id', $skillId);
        $adminSkillId = $this->postJson(route('admin.jobs.skills.quick-store'), ['name' => 'C++'])
            ->assertCreated()->assertJsonPath('name', 'C++')->json('id');
        $this->actingAs($applicant)->postJson(route('employer.jobs.skills.quick-store'), ['name' => 'Restricted skill'])
            ->assertForbidden();
        $this->actingAs($admin)->patch('/admin/jobs/'.$job->id.'/approval', ['approval_status' => 'approved'])->assertSessionHasNoErrors()->assertRedirect();
        $this->get(route('jobs.show', $job))->assertOk();
        $skill = \App\Models\Skill::findOrFail($skillId);
        $this->actingAs($employer)->put('/employer/jobs/'.$job->id.'/skills', ['skills' => [[
            'skill_id' => $skill->id, 'is_required' => 1, 'weight' => 3, 'minimum_proficiency' => 'beginner',
        ]]])->assertSessionHasNoErrors()->assertRedirect();
        $this->actingAs($applicant)->post('/applicant/skills', ['skill_id' => $skill->id, 'proficiency_level' => 'beginner'])->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/applicant/recommended-jobs')->assertOk()->assertSee('Workflow Job');
        $applicantSkill = $applicant->applicantSkills()->firstOrFail();
        $this->delete('/applicant/skills/'.$applicantSkill->id)->assertRedirect();
        $this->get('/applicant/recommended-jobs')->assertOk()->assertDontSee('Workflow Job');
        SiteSetting::putValue('job_posting_enabled', false, 'maintenance', 'boolean');
        $this->actingAs($employer->fresh())->get('/employer/jobs/'.$job->id.'/edit')->assertOk()->assertSee('value="Manila"', false);
        $updatedData = array_replace($data, ['location' => 'Pinamalayan, Oriental Mindoro', 'title' => 'Updated Workflow Job']);
        $this->put('/employer/jobs/'.$job->id, $updatedData)->assertSessionHasNoErrors()->assertRedirect(route('employer.jobs.show', $job));
        $this->assertSame('Pinamalayan, Oriental Mindoro', $job->fresh()->location);
        $this->get('/employer/jobs/'.$job->id.'/edit')->assertOk()->assertSee('value="Pinamalayan, Oriental Mindoro"', false);
        $job->update(['location' => '']);
        $company->update(['address' => 'Suggested company address']);
        $editUrl = '/employer/jobs/'.$job->id.'/edit';
        $this->get($editUrl)->assertOk()->assertSee('value="Suggested company address"', false)->assertSee('This job has no saved location.');
        $this->from($editUrl)->put('/employer/jobs/'.$job->id, array_replace($updatedData, ['title' => '', 'location' => 'Corrected job location']))->assertRedirect($editUrl)->assertSessionHasErrors('title');
        $this->get($editUrl)->assertOk()->assertSee('value="Corrected job location"', false);
        $this->put('/employer/jobs/'.$job->id, array_replace($updatedData, ['location' => '']))->assertRedirect()->assertSessionHasErrors('location');
        $this->put('/employer/jobs/'.$job->id, $updatedData)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Pinamalayan, Oriental Mindoro', $job->fresh()->location);
        $this->get('/employer/jobs/create')->assertStatus(503);
        $this->post('/employer/jobs', $data)->assertStatus(503);
        $this->put('/employer/jobs/'.$job->id, array_replace($updatedData, ['status' => 'closed']))->assertSessionHasNoErrors()->assertRedirect();
        $this->put('/employer/jobs/'.$job->id, $updatedData)->assertRedirect()->assertSessionHasErrors('status');
        $this->assertSame('closed', $job->fresh()->status);
        $this->put('/employer/jobs/'.$job->id, array_replace($updatedData, ['status' => 'draft']))->assertSessionHasNoErrors()->assertRedirect();
        SiteSetting::putValue('job_posting_enabled', true, 'maintenance', 'boolean');
        $this->actingAs($admin)->post('/admin/jobs', array_replace($data, ['company_id' => $company->id, 'location' => '']))->assertRedirect()->assertSessionHasErrors('location');
        $this->actingAs($admin)->post('/admin/jobs', $data + ['company_id' => $company->id, 'skills' => [$adminSkillId]])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('job_skills', [
            'job_id' => \App\Models\Job::where('title', 'Workflow Job')->firstOrFail()->id,
            'skill_id' => $adminSkillId,
        ]);
        $this->assertSame(2, \App\Models\Job::count());
        $this->actingAs($employer)->delete('/employer/jobs/'.$job->id)->assertRedirect();
        $this->get(route('jobs.show', $job))->assertNotFound();
    }

    public function test_resume_view_is_separate_from_download_and_private(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $applicant = $this->user('applicant');
        $resume = $applicant->resumes()->create(['title' => 'View resume', 'file_name' => 'resume.pdf', 'file_path' => 'resume.pdf']);
        \Illuminate\Support\Facades\Storage::disk('local')->put('resume.pdf', '%PDF-1.4 test');
        $this->actingAs($applicant)->get(route('applicant.resumes.view', $resume))->assertOk()->assertSee('Resume preview');
        $preview = $this->get(route('applicant.resumes.preview', $resume))->assertOk();
        $this->assertStringStartsWith('inline;', $preview->headers->get('Content-Disposition'));
        $download = $this->get(route('applicant.resumes.download', $resume))->assertOk();
        $this->assertStringStartsWith('attachment;', $download->headers->get('Content-Disposition'));
        $docx = $applicant->resumes()->create(['title' => 'Document resume', 'file_name' => 'resume.docx', 'file_path' => 'resume.docx']);
        $zip = new \ZipArchive();
        $zip->open(\Illuminate\Support\Facades\Storage::disk('local')->path('resume.docx'), \ZipArchive::CREATE);
        $zip->addFromString('word/document.xml', '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body><w:p><w:r><w:t>Applicant Resume Skills</w:t></w:r></w:p></w:body></w:document>');
        $zip->close();
        $this->get(route('applicant.resumes.view', $docx))->assertOk()->assertSee('Applicant Resume Skills');
        $this->exportPreview(route('applicant.resumes.view', $docx), 'resume-preview');
        $this->actingAs($this->user('employer'))->get(route('applicant.resumes.view', $docx))->assertForbidden();
        $this->get(route('applicant.resumes.preview', $resume))->assertForbidden();
    }

    public function test_seminar_speakers_can_be_added_edited_and_removed(): void
    {
        $this->actingAs($this->user('admin'));
        $data = [
            'title' => 'Multiple Speaker Seminar', 'speaker_name' => 'Primary Speaker', 'description' => 'Seminar description',
            'seminar_date' => today()->addDays(10)->toDateString(), 'start_time' => '09:00', 'end_time' => '10:00',
            'timezone' => 'Asia/Manila', 'platform' => 'Zoom', 'meeting_link' => 'https://example.test/seminar',
            'status' => 'published', 'is_free' => 1,
            'additional_speakers' => [
                ['name' => 'Second Speaker', 'title' => 'Trainer', 'company' => 'Training Company'],
                ['name' => 'Third Speaker', 'title' => 'Mentor', 'company' => 'Mentoring Company'],
            ],
        ];
        $this->post('/admin/seminars', $data)->assertSessionHasNoErrors()->assertRedirect();
        $seminar = \App\Models\Seminar::where('title', $data['title'])->firstOrFail();
        $this->assertCount(2, $seminar->additional_speakers);
        $this->assertSame('Primary Speaker, Second Speaker, Third Speaker', $seminar->speaker_names);
        $this->get(route('seminars.show', $seminar))->assertOk()->assertSee('Second Speaker')->assertSee('Third Speaker')->assertSee('3 speakers');
        $this->get(route('admin.seminars.edit', $seminar))->assertOk()->assertSee('Add Speaker');
        $this->exportPreview(route('admin.seminars.edit', $seminar), 'seminar-edit');
        $this->exportPreview(route('seminars.show', $seminar), 'seminar-public');
        $this->exportPreview(route('admin.seminars.show', $seminar), 'seminar-details');
        $data['additional_speakers'][0]['name'] = 'Updated Speaker';
        $this->put(route('admin.seminars.update', $seminar), $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->get(route('seminars.show', $seminar))->assertOk()->assertSee('Updated Speaker')->assertDontSee('Second Speaker');
        $data['additional_speakers'] = [4 => $data['additional_speakers'][1]];
        $this->put(route('admin.seminars.update', $seminar), $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('Third Speaker', $seminar->fresh()->additional_speakers[0]['name']);
        $this->get(route('admin.seminars.show', $seminar))->assertOk()->assertSee('Third Speaker')->assertDontSee('Updated Speaker');
        unset($data['additional_speakers']);
        $this->put(route('admin.seminars.update', $seminar), $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame([], $seminar->fresh()->additional_speakers);
        $this->get(route('seminars.show', $seminar))->assertOk()->assertSee('1 speaker');
        $this->put(route('admin.seminars.update', $seminar), array_replace($data, ['additional_speakers' => [['name' => '']]]))->assertSessionHasErrors('additional_speakers.0.name');
        $this->put(route('admin.seminars.update', $seminar), array_replace($data, ['additional_speakers' => array_fill(0, 11, ['name' => 'Too many'])]))->assertSessionHasErrors('additional_speakers');
        $this->put(route('admin.seminars.update', $seminar), array_replace($data, ['timezone' => 'Invalid Timezone']))->assertSessionHasErrors('timezone');
    }
}
