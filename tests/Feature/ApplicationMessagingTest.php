<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\EmployerProfile;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\JobCategory;
use App\Models\JobType;
use App\Models\User;
use App\Models\WorkSetup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationMessagingTest extends TestCase
{
    use RefreshDatabase;

    private User $applicant;
    private User $employer;
    private User $admin;
    private JobApplication $application;

    protected function setUp(): void
    {
        parent::setUp();
        $this->applicant = $this->makeUser('applicant');
        $this->employer = $this->makeUser('employer');
        $this->admin = $this->makeUser('admin');
        $company = Company::create(['name' => 'Messaging Company', 'slug' => 'messaging-company', 'status' => 'active']);
        EmployerProfile::create(['user_id' => $this->employer->id, 'company_id' => $company->id]);
        $category = JobCategory::create(['name' => 'Messaging Category', 'slug' => 'messaging-category']);
        $type = JobType::create(['name' => 'Messaging Type', 'slug' => 'messaging-type']);
        $setup = WorkSetup::create(['name' => 'Remote', 'slug' => 'remote']);
        $job = Job::create([
            'company_id' => $company->id, 'posted_by' => $this->employer->id,
            'category_id' => $category->id, 'job_type_id' => $type->id, 'work_setup_id' => $setup->id,
            'title' => 'Messaging Developer', 'slug' => 'messaging-developer', 'reference_no' => 'MSG-JOB-001',
            'description' => 'Messaging test', 'location' => 'Manila', 'status' => 'published', 'approval_status' => 'approved',
        ]);
        $this->application = JobApplication::create([
            'job_id' => $job->id, 'applicant_id' => $this->applicant->id,
            'application_no' => 'MSG-APPLICATION-001', 'status' => 'under_review', 'applied_at' => now(),
        ]);
    }

    private function makeUser(string $role, string $suffix = ''): User
    {
        return User::create([
            'first_name' => 'Messaging', 'last_name' => ucfirst($role).$suffix,
            'email' => $role.$suffix.'@example.test', 'password' => 'TestPassword!123',
            'role' => $role, 'status' => 'active',
        ]);
    }

    public function test_all_three_roles_can_converse_and_read_notifications(): void
    {
        foreach ([$this->applicant, $this->employer, $this->admin] as $sender) {
            $this->actingAs($sender)->get('/messages')->assertOk()->assertSee('Messaging Developer');
            $this->post(route('messages.store', $this->application), ['body' => 'Reply from '.$sender->role])
                ->assertSessionHasNoErrors()->assertRedirect(route('messages.show', $this->application));
        }
        $this->assertSame(3, $this->application->messages()->count());
        foreach ([$this->applicant, $this->employer, $this->admin] as $reader) {
            $this->actingAs($reader)->get(route('messages.show', $this->application))->assertOk()
                ->assertSee('Reply from applicant')->assertSee('Reply from employer')->assertSee('Reply from admin');
            $notification = $reader->notifications()->firstOrFail();
            $this->post(route('notifications.read', $notification->id))->assertRedirect(route('messages.show', $this->application));
            $this->assertNotNull($notification->fresh()->read_at);
            if (getenv('PORTAL_AUDIT_EXPORT')) {
                $directory = storage_path('app/audit-preview');
                if (! is_dir($directory)) mkdir($directory, 0755, true);
                foreach (['messages' => route('messages.show', $this->application), 'inbox' => route('messages.index')] as $name => $url) {
                    $html = $this->get($url)->assertOk()->getContent();
                    file_put_contents($directory.'/'.$name.'-'.$reader->role.'.html', str_replace('http://localhost/build/', '/build/', $html));
                }
            }
        }
    }

    public function test_other_applicants_and_employers_cannot_access_or_receive_conversations(): void
    {
        $otherApplicant = $this->makeUser('applicant', '-other');
        $otherEmployer = $this->makeUser('employer', '-other');
        $otherCompany = Company::create(['name' => 'Other Company', 'slug' => 'other-company', 'status' => 'active']);
        EmployerProfile::create(['user_id' => $otherEmployer->id, 'company_id' => $otherCompany->id]);
        $this->actingAs($this->applicant)->post(route('messages.store', $this->application), ['body' => 'Private conversation'])->assertRedirect();
        foreach ([$otherApplicant, $otherEmployer] as $outsider) {
            $this->actingAs($outsider)->get('/messages')->assertOk()->assertDontSee('Messaging Developer')->assertDontSee('Private conversation');
            $this->get(route('messages.show', $this->application))->assertForbidden();
            $this->post(route('messages.store', $this->application), ['body' => 'Unauthorized'])->assertForbidden();
            $this->assertSame(0, $outsider->notifications()->count());
        }
        $this->assertSame(1, $this->application->messages()->count());
        $this->actingAs($this->employer)->post(route('messages.store', $this->application), [
            'body' => 'Genuine sender', 'sender_id' => $otherApplicant->id, 'job_application_id' => 999,
        ])->assertRedirect();
        $this->assertSame($this->employer->id, $this->application->messages()->latest('id')->firstOrFail()->sender_id);
    }

    public function test_status_changes_close_sending_but_preserve_history(): void
    {
        $this->actingAs($this->applicant)->post(route('messages.store', $this->application), ['body' => 'History remains visible'])->assertRedirect();
        foreach (['submitted', 'shortlisted', 'interview', 'offered', 'hired', 'rejected', 'withdrawn'] as $status) {
            $this->application->update(['status' => $status]);
            foreach ([$this->applicant, $this->employer, $this->admin] as $user) {
                $this->actingAs($user)->get(route('messages.show', $this->application))->assertOk()->assertSee('History remains visible')->assertSee('read-only')->assertDontSee('name="body"', false);
                $this->postJson(route('messages.store', $this->application), ['body' => 'Closed conversation'])->assertUnprocessable();
            }
        }
        $this->application->update(['status' => 'under_review']);
        $this->post(route('messages.store', $this->application), ['body' => 'Reopened conversation'])->assertRedirect();
        $this->assertSame(2, $this->application->messages()->count());
    }

    public function test_unread_counts_search_and_pagination_are_per_user(): void
    {
        foreach (range(1, 35) as $number) {
            $this->application->messages()->create(['sender_id' => $this->applicant->id, 'body' => 'Message '.$number]);
        }
        $this->actingAs($this->employer)->get('/messages?q=Developer')->assertOk()->assertSee('35 unread');
        $this->get('/messages?q=NoMatchingConversation')->assertOk()->assertDontSee('Messaging Developer');
        $this->get(route('messages.show', $this->application))->assertOk()->assertSee('Message 35')->assertDontSee('>Message 1<', false);
        $this->get(route('messages.show', $this->application).'?page=2')->assertOk()->assertSee('Message 1');
        $this->get('/messages')->assertOk()->assertDontSee(' unread</span>', false);
        $this->actingAs($this->admin)->get('/messages')->assertOk()->assertSee('35 unread');
        $this->actingAs($this->applicant)->get('/messages')->assertOk()->assertDontSee('35 unread');
    }

    public function test_validation_escaping_guest_and_suspended_access(): void
    {
        $this->get('/messages')->assertRedirect('/login');
        $this->post(route('messages.store', $this->application), ['body' => 'Guest'])->assertRedirect('/login');
        $this->actingAs($this->applicant);
        foreach (['   ', str_repeat('a', 5001), ['invalid']] as $body) {
            $this->postJson(route('messages.store', $this->application), ['body' => $body])->assertUnprocessable()->assertJsonValidationErrors('body');
        }
        $this->post(route('messages.store', $this->application), ['body' => '<script>alert("unsafe")</script>'])->assertRedirect();
        $this->get(route('messages.show', $this->application))->assertOk()->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(', false);
        $this->applicant->update(['status' => 'suspended']);
        $this->get('/messages')->assertForbidden();
        $this->post(route('messages.store', $this->application), ['body' => 'Suspended'])->assertForbidden();
        $this->assertSame(1, $this->application->messages()->count());
    }

    public function test_all_application_status_filters_and_role_scoped_delete_actions(): void
    {
        foreach (['submitted', 'under_review', 'shortlisted', 'interview', 'offered', 'hired', 'rejected', 'withdrawn'] as $status) {
            $this->application->update(['status' => $status]);
            $this->actingAs($this->applicant)->get('/applicant/applications?status='.$status)->assertOk()->assertSee('Messaging Developer');
            $this->actingAs($this->employer)->get('/employer/applicants?status='.$status)->assertOk()->assertSee('Messaging Developer');
            $this->actingAs($this->admin)->get('/admin/applications?status='.$status)->assertOk()->assertSee('Messaging Developer');
        }
        $other = $this->makeUser('applicant', '-outsider');
        $this->actingAs($other)->delete(route('applicant.applications.destroy', $this->application))->assertForbidden();
        $this->actingAs($this->employer)->delete(route('employer.applicants.destroy', $this->application))->assertUnprocessable();
        $this->application->update(['status' => 'rejected']);
        $this->actingAs($this->applicant)->delete(route('applicant.applications.destroy', $this->application))->assertRedirect();
        $this->get('/applicant/applications')->assertOk()->assertDontSee('Messaging Developer');
        $this->actingAs($this->employer)->get('/employer/applicants')->assertOk()->assertSee('Messaging Developer')->assertSee('data-confirm-delete', false);
        $this->delete(route('employer.applicants.destroy', $this->application))->assertRedirect();
        $this->get('/employer/applicants')->assertOk()->assertViewHas('applications', fn ($applications) => $applications->isEmpty());
        $this->actingAs($this->admin)->get('/admin/applications')->assertOk()->assertSee('Messaging Developer');
        $this->assertDatabaseHas('job_applications', ['id' => $this->application->id, 'status' => 'rejected', 'deleted_at' => null]);
    }

    public function test_rejected_job_deletion_retains_application_history(): void
    {
        $job = $this->application->job;
        $this->actingAs($this->employer)->delete(route('employer.jobs.destroy', $job))->assertUnprocessable();
        $job->update(['approval_status' => 'rejected']);
        $this->get('/employer/jobs?approval_status=rejected')->assertOk()->assertSee('data-confirm-delete', false);
        $this->delete(route('employer.jobs.destroy', $job))->assertRedirect();
        $this->assertSoftDeleted($job);
        $this->actingAs($this->applicant)->get(route('applicant.applications.show', $this->application))->assertOk()->assertSee('Messaging Developer');
        $this->actingAs($this->admin)->get(route('admin.applications.show', $this->application))->assertOk()->assertSee('Messaging Developer');
        $job->refresh()->restore();
        $this->delete(route('admin.jobs.destroy', $job))->assertRedirect();
        $this->assertSoftDeleted($job);
        $company = $job->company;
        $this->delete(route('admin.companies.destroy', $company))->assertUnprocessable();
        $company->update(['verification_status' => 'rejected']);
        $this->delete(route('admin.companies.destroy', $company))->assertRedirect();
        $this->assertSoftDeleted($company);
    }

    public function test_admin_can_only_change_status_and_can_delete_other_users(): void
    {
        $this->actingAs($this->admin)->put(route('admin.users.update', $this->applicant), [
            'status' => 'suspended', 'role' => 'admin', 'first_name' => 'Changed',
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('applicant', $this->applicant->fresh()->role);
        $this->assertSame('Messaging', $this->applicant->fresh()->first_name);
        $this->assertSame('suspended', $this->applicant->fresh()->status);
        $this->get(route('admin.users.show', $this->applicant))->assertOk()->assertDontSee('name="role"', false);
        $this->delete(route('admin.users.destroy', $this->admin))->assertUnprocessable();
        $this->delete(route('admin.users.destroy', $this->applicant))->assertRedirect();
        $this->assertSoftDeleted($this->applicant);
        $this->get('/admin/applications')->assertOk()->assertSee('Messaging Applicant');
        $this->get(route('admin.users.show', $this->applicant))->assertNotFound();
    }

    public function test_find_jobs_retains_applicant_shell_and_recommendations_paginate(): void
    {
        $skill = \App\Models\Skill::create(['name' => 'Shared Skill', 'slug' => 'shared-skill', 'is_active' => true]);
        $this->applicant->applicantSkills()->create(['skill_id' => $skill->id, 'proficiency_level' => 'beginner']);
        $job = $this->application->job;
        $job->jobSkills()->create(['skill_id' => $skill->id, 'is_required' => true, 'weight' => 3]);
        foreach (range(2, 14) as $number) {
            $copy = $job->replicate();
            $copy->title = 'Opportunity '.$number;
            $copy->slug = 'opportunity-'.$number;
            $copy->reference_no = 'OPPORTUNITY-'.$number;
            $copy->save();
            $copy->jobSkills()->create(['skill_id' => $skill->id, 'is_required' => true, 'weight' => 3]);
        }
        $this->actingAs($this->applicant)->get('/applicant/jobs')->assertOk()->assertSee('Applicant Portal')->assertViewHas('jobs', fn ($jobs) => $jobs->total() === 14 && $jobs->count() === 12);
        $this->get('/applicant/jobs?keyword=NotMatchingAnyJob')->assertOk()->assertSee('No jobs found')->assertSee('Applicant Portal');
        $this->get('/applicant/recommended-jobs')->assertOk()->assertViewHas('recommendedJobs', fn ($jobs) => $jobs->total() === 14 && $jobs->count() === 12);
        $this->get('/applicant/recommended-jobs?page=2')->assertOk()->assertViewHas('recommendedJobs', fn ($jobs) => $jobs->count() === 2);
        if (getenv('PORTAL_AUDIT_EXPORT')) {
            foreach (['find-jobs' => '/applicant/jobs', 'applicant-applications' => '/applicant/applications'] as $name => $url) {
                $html = $this->get($url)->assertOk()->getContent();
                file_put_contents(storage_path('app/audit-preview/'.$name.'.html'), str_replace('http://localhost/build/', '/build/', $html));
            }
        }
    }
}
