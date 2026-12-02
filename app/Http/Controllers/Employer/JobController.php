<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Employer\SaveJobRequest;
use App\Models\EducationLevel;
use App\Models\ExperienceLevel;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\JobType;
use App\Models\Skill;
use App\Models\SiteSetting;
use App\Models\Seminar;
use App\Models\WorkSetup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(Request $request): View
    {
        $company = $request->user()->employerProfile?->company;

        $jobs = $company?->jobs()
            ->with(['category', 'jobType', 'workSetup'])
            ->withCount('applications')
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->withPostingStatus($request->status);
            })
            ->when($request->filled('approval_status'), function ($query) use ($request) {
                $query->where('approval_status', $request->approval_status);
            })
            ->orderBy('title')
            ->get() ?? collect();

        return view('employer.jobs.index', compact('company', 'jobs'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $message = $request->user()->jobPostingSetupMessage();

        if ($message) {
            return redirect()->route('employer.dashboard')->with('showJobPostingSetup', true);
        }

        abort_if(SiteSetting::getValue('job_posting_enabled', true) === false, 503, 'Job posting is temporarily unavailable.');
        $company = $this->company($request);

        return view('employer.jobs.create', array_merge(
            ['company' => $company, 'job' => new Job()],
            $this->formData()
        ));
    }

    public function store(SaveJobRequest $request): RedirectResponse
    {
        $company = $this->company($request);
        abort_if(SiteSetting::getValue('job_posting_enabled', true) === false, 503, 'Job posting is temporarily unavailable.');
        abort_if(SiteSetting::getValue('require_company_verification', true) && $company->verification_status !== 'verified', 403, 'Your company must be verified before posting jobs.');
        $seminarRequirement = $this->validateSeminarRequirement($request);

        $job = DB::transaction(function () use ($request, $company, $seminarRequirement): Job {
            $data = $this->jobData($request);
            $data['company_id'] = $company->id;
            $data['posted_by'] = $request->user()->id;
            $data['slug'] = $this->uniqueSlug($request->validated('title'));
            $data['reference_no'] = $this->referenceNumber();
            $requiresApproval = SiteSetting::getValue('require_job_approval', true);
            $data['approval_status'] = $requiresApproval ? 'pending' : 'approved';
            $data['approved_by'] = null;
            $data['approved_at'] = $requiresApproval ? null : now();

            if ($data['status'] === 'published') {
                $data['published_at'] = now();
                $data['expires_at'] ??= now()->addDays(max(1, (int) SiteSetting::getValue('job_expiration_days', 60)));
            }

            $job = Job::create($data);
            $this->syncSkills($job, $request);
            $this->syncSeminarRequirement($job, $seminarRequirement);

            return $job;
        });

        return redirect()
            ->route('employer.jobs.show', $job)
            ->with('success', 'Job post created successfully.');
    }

    public function show(Request $request, Job $job): View
    {
        $this->authorizeJob($request, $job);

        $job->load([
            'company',
            'category',
            'jobType',
            'workSetup',
            'experienceLevel',
            'educationLevel',
            'skills',
            'seminar',
        ])->loadCount('applications');

        return view('employer.jobs.show', compact('job'));
    }

    public function edit(Request $request, Job $job): View
    {
        $this->authorizeJob($request, $job);

        $job->load('skills');

        return view('employer.jobs.edit', array_merge(
            ['company' => $job->company, 'job' => $job],
            $this->formData($job)
        ));
    }

    public function update(SaveJobRequest $request, Job $job): RedirectResponse
    {
        $this->authorizeJob($request, $job);
        // Pausing new job posts must not prevent maintaining existing listings.
        if (! SiteSetting::getValue('job_posting_enabled', true)
            && $job->posting_status !== 'published' && $request->validated('status') === 'published') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'status' => 'Job posting is paused. You can save your changes, but cannot publish this job right now.',
            ]);
        }
        abort_if(SiteSetting::getValue('require_company_verification', true) && $job->company?->verification_status !== 'verified', 403, 'Your company must be verified before posting jobs.');
        $seminarRequirement = $this->validateSeminarRequirement($request);

        DB::transaction(function () use ($request, $job, $seminarRequirement): void {
            $data = $this->jobData($request);
            $data['slug'] = $job->slug;
            if ($request->filled('expires_at') && $job->application_deadline) {
                $data['application_deadline'] = null;
            }

            if (
                $data['status'] === 'published' &&
                ! $job->published_at
            ) {
                $data['published_at'] = now();
                $data['expires_at'] ??= $job->expires_at ?? now()->addDays(max(1, (int) SiteSetting::getValue('job_expiration_days', 60)));
            }

            $job->fill($data);
            $contentChanged = $job->isDirty(array_diff(array_keys($data), ['status']))
                || $job->seminar_requirement !== $seminarRequirement['seminar_requirement']
                || (int) $job->seminar_id !== (int) ($seminarRequirement['seminar_id'] ?? null)
                || $job->skills()->pluck('skills.id')->sort()->values()->all() !== collect($request->validated('skills', []))->map(fn ($id) => (int) $id)->sort()->values()->all();

            if (($contentChanged && SiteSetting::getValue('require_job_approval', true)) || $request->boolean('resubmit_for_approval')) {
                $requiresApproval = SiteSetting::getValue('require_job_approval', true);
                $data['approval_status'] = $requiresApproval ? 'pending' : 'approved';
                $data['approved_by'] = null;
                $data['approved_at'] = $requiresApproval ? null : now();
                $data['rejection_reason'] = null;
            }

            $job->update($data);
            $this->syncSkills($job, $request);
            $this->syncSeminarRequirement($job, $seminarRequirement);
        });

        return redirect()
            ->route('employer.jobs.show', $job)
            ->with('success', 'Job post updated successfully.');
    }

    public function destroy(Request $request, Job $job): RedirectResponse
    {
        $this->authorizeJob($request, $job);

        abort_if(
            $job->applications()->exists() && $job->approval_status !== 'rejected'
                && !in_array($job->posting_status, ['closed', 'expired'], true),
            422,
            'This job cannot be deleted because it already has applications.'
        );

        $job->delete();

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Job post deleted successfully.');
    }

    private function company(Request $request)
    {
        $company = $request->user()->employerProfile?->company;

        abort_unless(
            $company,
            403,
            'Please complete your company profile before managing jobs.'
        );

        return $company;
    }

    private function authorizeJob(Request $request, Job $job): void
    {
        abort_unless(
            $job->company_id === $request->user()->employerProfile?->company_id,
            403
        );
    }

    private function jobData(SaveJobRequest $request): array
    {
        $data = $request->safe()->except([
            'skills',
            'resubmit_for_approval',
        ]);

        $data['show_salary'] = $request->boolean('show_salary');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_urgent'] = $request->boolean('is_urgent');
        $data['is_confidential'] = $request->boolean('is_confidential');

        return $data;
    }

    private function syncSkills(Job $job, SaveJobRequest $request): void
    {
        $skills = collect($request->validated('skills', []))
            ->filter()
            ->mapWithKeys(fn ($skillId) => [
                $skillId => [
                    'is_required' => true,
                    'minimum_years' => null,
                ],
            ])
            ->all();

        $job->skills()->sync($skills);
    }

    private function validateSeminarRequirement(Request $request): array
    {
        return $request->validate([
            'seminar_requirement' => ['required', 'in:none,optional,required'],
            'seminar_id' => [
                'nullable',
                'required_unless:seminar_requirement,none',
                'integer',
                'exists:seminars,id',
            ],
        ]);
    }

    private function syncSeminarRequirement(Job $job, array $data): void
    {
        $requirement = $data['seminar_requirement'] ?? 'none';

        $job->forceFill([
            'seminar_requirement' => $requirement,
            'seminar_id' => $requirement === 'none'
                ? null
                : ($data['seminar_id'] ?? null),
        ])->save();
    }

    private function formData(?Job $job = null): array
    {
        return [
            'categories' => JobCategory::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'jobTypes' => JobType::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'workSetups' => WorkSetup::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'experienceLevels' => ExperienceLevel::query()
                ->orderBy('sort_order')
                ->get(),
            'educationLevels' => EducationLevel::query()
                ->orderBy('sort_order')
                ->get(),
            'skills' => Skill::query()
                ->availableForJob($job)
                ->orderBy('name')
                ->get(),
            // Includes both face-to-face and online seminars.
            'seminars' => Seminar::query()
                ->whereIn('status', ['published', 'completed'])
                ->orderBy('title')
                ->get(),
        ];
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (
            Job::query()
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function referenceNumber(): string
    {
        do {
            $reference = 'JOB-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Job::where('reference_no', $reference)->exists());

        return $reference;
    }
}
