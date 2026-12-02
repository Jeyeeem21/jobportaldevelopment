<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreJobRequest;
use App\Models\Company;
use App\Models\EducationLevel;
use App\Models\ExperienceLevel;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\JobType;
use App\Models\Seminar;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\WorkSetup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class JobCreateController extends Controller
{
    public function create(): View
    {
        return view('admin.jobs.create', array_merge(
            [
                'job' => new Job(),
            ],
            $this->formData()
        ));
    }

    public function store(StoreJobRequest $request): RedirectResponse
    {
        $seminarRequirement = $request->validate([
            'seminar_requirement' => ['required', 'in:none,optional,required'],
            'seminar_id' => ['nullable', 'required_unless:seminar_requirement,none', 'integer', 'exists:seminars,id'],
        ]);

        $job = DB::transaction(function () use ($request, $seminarRequirement): Job {
            $data = $request->safe()->except([
                'skills',
            ]);

            $data['seminar_requirement'] = $seminarRequirement['seminar_requirement'];
            $data['seminar_id'] = $seminarRequirement['seminar_requirement'] === 'none'
                ? null
                : ($seminarRequirement['seminar_id'] ?? null);

            $data['posted_by'] = $request->user()->id;
            $data['slug'] = $this->uniqueSlug($request->validated('title'));
            $data['reference_no'] = $this->referenceNumber();

            // Jobs created by an administrator do not need to wait
            // for a second admin approval.
            $data['approval_status'] = 'approved';
            $data['approved_by'] = $request->user()->id;
            $data['approved_at'] = now();
            $data['rejection_reason'] = null;

            $data['show_salary'] = $request->boolean('show_salary');
            $data['is_featured'] = $request->boolean('is_featured');
            $data['is_urgent'] = $request->boolean('is_urgent');
            $data['is_confidential'] = $request->boolean('is_confidential');

            if ($data['status'] === 'published') {
                $data['published_at'] = now();
                $data['expires_at'] ??= now()->addDays(max(1, (int) SiteSetting::getValue('job_expiration_days', 60)));
            } else {
                $data['published_at'] = null;
            }

            $job = Job::create($data);

            $this->syncSkills($job, $request->validated('skills', []));

            return $job;
        });

        return redirect()
            ->route('admin.jobs.show', $job)
            ->with('success', 'Job listing created successfully.');
    }

    private function syncSkills(Job $job, array $skillIds): void
    {
        $skills = collect($skillIds)
            ->filter()
            ->unique()
            ->mapWithKeys(fn ($skillId) => [
                $skillId => [
                    'is_required' => true,
                    'minimum_years' => null,
                ],
            ])
            ->all();

        $job->skills()->sync($skills);
    }

    private function formData(): array
    {
        return [
            'companies' => Company::query()
                ->orderBy('name')
                ->get(),

            'categories' => JobCategory::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),

            'jobTypes' => JobType::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),

            'workSetups' => WorkSetup::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),

            'experienceLevels' => ExperienceLevel::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),

            'educationLevels' => EducationLevel::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),

            'skills' => Skill::query()
                ->availableForJob()
                ->orderBy('name')
                ->get(),

            'seminars' => Seminar::query()
                ->whereIn('status', ['published', 'completed'])
                ->orderBy('title')
                ->get(),
        ];
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (Job::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function referenceNumber(): string
    {
        do {
            $reference =
                'JOB-'
                . now()->format('Ymd')
                . '-'
                . strtoupper(Str::random(6));
        } while (
            Job::query()
                ->where('reference_no', $reference)
                ->exists()
        );

        return $reference;
    }
}
