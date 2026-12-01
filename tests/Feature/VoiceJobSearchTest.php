<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ExperienceLevel;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\JobType;
use App\Models\User;
use App\Models\WorkSetup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoiceJobSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_voice_phrases_use_the_existing_published_jobs_search(): void
    {
        $employer = $this->user('employer');
        $company = Company::create(['name' => 'Search Company', 'slug' => 'search-company', 'status' => 'active']);
        $category = JobCategory::create(['name' => 'Technology', 'slug' => 'technology']);
        $type = JobType::create(['name' => 'Full Time', 'slug' => 'full-time']);
        $level = ExperienceLevel::create(['name' => 'Fresh Graduate', 'slug' => 'fresh-graduate']);
        $senior = ExperienceLevel::create(['name' => 'Senior Level', 'slug' => 'senior-level']);
        $remote = WorkSetup::create(['name' => 'Remote', 'slug' => 'remote']);
        $home = WorkSetup::create(['name' => 'Work From Home', 'slug' => 'work-from-home']);
        $hybrid = WorkSetup::create(['name' => 'Hybrid', 'slug' => 'hybrid']);

        $base = [
            'company_id' => $company->id, 'posted_by' => $employer->id,
            'category_id' => $category->id, 'job_type_id' => $type->id,
            'work_setup_id' => $remote->id, 'experience_level_id' => $level->id,
            'description' => 'Provide technical support.', 'location' => 'Manila',
            'status' => 'published', 'approval_status' => 'approved', 'published_at' => now(),
        ];
        $variants = [
            'remote' => ['is_featured' => true],
            'home' => ['work_setup_id' => $home->id],
            'hybrid' => ['work_setup_id' => $hybrid->id],
            'senior' => ['experience_level_id' => $senior->id],
            'cebu' => ['location' => 'Cebu'],
            'closed' => ['status' => 'closed'],
            'expired' => ['application_deadline' => today()->subDay()],
        ];
        $jobs = [];
        foreach ($variants as $name => $attributes) {
            $jobs[$name] = Job::create($attributes + [
                'title' => "IT Support $name", 'slug' => "it-support-$name", 'reference_no' => "VOICE-$name",
            ] + $base);
        }

        $phpJob = Job::create([
            'title' => 'PHP Developer', 'slug' => 'php-developer', 'reference_no' => 'VOICE-PHP',
        ] + $base);
        foreach ([
            'available ba na Php developer',
            'May available bang Php developer?',
            'available for php developer',
            'Are there any openings available for php developer?',
            'php developer',
        ] as $query) {
            $search = route('jobs.index', ['keyword' => str_contains($query, 'Php') ? 'Php developer' : 'php developer']);
            $this->post(route('jobs.voice-search'), ['job_search_phrase' => $query])->assertRedirect($search);
            $this->get($search)->assertOk()->assertViewHas('jobs', fn ($results) =>
                $results->getCollection()->pluck('id')->all() === [$phpJob->id]
            );
        }

        $filters = [
            'keyword' => 'IT support', 'location' => 'Manila',
            'work_setup' => 'any-remote', 'experience_level' => 'fresh-graduate',
        ];
        $phrase = 'May work-from-home ba na IT support sa Manila para sa fresh grad?';
        $this->post(route('jobs.voice-search'), ['job_search_phrase' => $phrase])
            ->assertRedirect(route('jobs.index', $filters))
            ->assertSessionHas('job_search_phrase', $phrase);

        $this->get(route('jobs.index', $filters))->assertOk()
            ->assertSee($phrase)
            ->assertSee('data-speech-toggle', false)
            ->assertDontSee('Voice search language')
            ->assertViewHas('jobs', fn ($results) => $results->total() === 2
                && $results->getCollection()->pluck('id')->sort()->values()->all() === [$jobs['remote']->id, $jobs['home']->id]);

        foreach (['featured', 'remote'] as $scope) {
            $this->post(route('jobs.voice-search'), ['job_search_phrase' => $phrase, 'scope' => $scope])
                ->assertRedirect(route("jobs.$scope", $filters));
            $this->get(route("jobs.$scope", $filters))->assertOk()
                ->assertViewHas('jobs', fn ($results) => $results->total() === 1
                    && $results->getCollection()->first()->id === $jobs['remote']->id);
        }

        $this->actingAs($this->user('applicant'))
            ->post(route('applicant.jobs.voice-search'), [
                'job_search_phrase' => 'Find remote IT support jobs in Manila for recent graduates',
            ])
            ->assertRedirect(route('applicant.jobs.index', $filters));
        $this->get(route('applicant.jobs.index', $filters))->assertOk()
            ->assertViewHas('jobs', fn ($results) => $results->total() === 2);
    }

    public function test_an_unusable_phrase_returns_an_error(): void
    {
        $this->post(route('jobs.voice-search'), ['job_search_phrase' => 'May trabaho ba?'])
            ->assertRedirect(route('jobs.index'))
            ->assertSessionHasErrors('job_search_phrase');
    }

    private function user(string $role): User
    {
        return User::create([
            'first_name' => 'Voice', 'last_name' => 'Search',
            'email' => "$role@example.test", 'password' => 'TestPassword!123',
            'role' => $role, 'status' => 'active',
        ]);
    }
}
