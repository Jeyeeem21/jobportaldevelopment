<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\JobCategory;
use App\Models\JobType;
use App\Models\WorkSetup;
use App\Services\SkillMatchingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class JobController extends Controller
{
    public function __construct(
        private readonly SkillMatchingService $matching
    ) {
    }

    public function index(Request $request): View
    {
        $jobs = $this->baseQuery()
            ->when($request->filled('keyword'), function (Builder $query) use ($request) {
                $keyword = trim((string) $request->keyword);

                $query->where(function (Builder $subQuery) use ($keyword) {
                    $subQuery
                        ->where('title', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhere('responsibilities', 'like', "%{$keyword}%")
                        ->orWhere('qualifications', 'like', "%{$keyword}%")
                        ->orWhereHas('company', function (Builder $companyQuery) use ($keyword) {
                            $companyQuery->where('name', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('skills', function (Builder $skillQuery) use ($keyword) {
                            $skillQuery->where('name', 'like', "%{$keyword}%");
                        });
                });
            })
            ->when($request->filled('location'), function (Builder $query) use ($request) {
                $location = trim((string) $request->location);
                $query->where('location', 'like', "%{$location}%");
            })
            ->when($request->filled('category'), function (Builder $query) use ($request) {
                $query->whereHas('category', function (Builder $categoryQuery) use ($request) {
                    $categoryQuery->where('slug', $request->category);
                });
            })
            ->when($request->filled('job_type'), function (Builder $query) use ($request) {
                $query->whereHas('jobType', function (Builder $jobTypeQuery) use ($request) {
                    $jobTypeQuery->where('slug', $request->job_type);
                });
            })
            ->when($request->filled('work_setup'), function (Builder $query) use ($request) {
                $query->whereHas('workSetup', function (Builder $workSetupQuery) use ($request) {
                    $workSetupQuery->where('slug', $request->work_setup);
                });
            })
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        $jobs = $this->attachApplicantMatches($jobs, $request);

        return view('jobs.index', [
            'pageTitle' => 'Find Jobs',
            'pageDescription' => 'Explore opportunities from trusted employers and find a role that matches your goals.',
            'jobs' => $jobs,
            'categories' => JobCategory::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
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
        ]);
    }

    public function featured(Request $request): View
    {
        $jobs = $this->baseQuery()
            ->where('is_featured', true)
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        $jobs = $this->attachApplicantMatches($jobs, $request);

        return view('jobs.index', [
            'pageTitle' => 'Featured Jobs',
            'pageDescription' => 'Discover selected opportunities from leading companies and growing teams.',
            'jobs' => $jobs,
            'categories' => JobCategory::query()->where('is_active', true)->orderBy('name')->get(),
            'jobTypes' => JobType::query()->where('is_active', true)->orderBy('name')->get(),
            'workSetups' => WorkSetup::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function remote(Request $request): View
    {
        $jobs = $this->baseQuery()
            ->whereHas('workSetup', function (Builder $query) {
                $query->where('slug', 'remote');
            })
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        $jobs = $this->attachApplicantMatches($jobs, $request);

        return view('jobs.index', [
            'pageTitle' => 'Remote Jobs',
            'pageDescription' => 'Work from anywhere with remote opportunities from companies around the world.',
            'jobs' => $jobs,
            'categories' => JobCategory::query()->where('is_active', true)->orderBy('name')->get(),
            'jobTypes' => JobType::query()->where('is_active', true)->orderBy('name')->get(),
            'workSetups' => WorkSetup::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function show(Job $job): View
    {
        abort_unless(
            $job->status === 'published'
            && $job->approval_status === 'approved',
            404
        );

        $job->load([
            'company',
            'category',
            'jobType',
            'workSetup',
            'experienceLevel',
            'educationLevel',
            'skills',
        ]);

        $existingApplication = null;

        if (
            auth()->check()
            && auth()->user()->isApplicant()
        ) {
            $existingApplication = JobApplication::query()
                ->where('job_id', $job->id)
                ->where('applicant_id', auth()->id())
                ->first();
        }

        $relatedJobs = Job::query()
            ->with([
                'company',
                'category',
                'jobType',
                'workSetup',
            ])
            ->whereKeyNot($job->id)
            ->where('status', 'published')
            ->where('approval_status', 'approved')
            ->where(function ($query) use ($job) {
                $query
                    ->where('category_id', $job->category_id)
                    ->orWhere('company_id', $job->company_id);
            })
            ->when(
                $job->application_deadline,
                function ($query) {
                    $query->where(function ($dateQuery) {
                        $dateQuery
                            ->whereNull('application_deadline')
                            ->orWhereDate(
                                'application_deadline',
                                '>=',
                                today()
                            );
                    });
                }
            )
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('jobs.show', compact(
            'job',
            'existingApplication',
            'relatedJobs'
        ));
    }

    private function attachApplicantMatches(
        LengthAwarePaginator $jobs,
        Request $request
    ): LengthAwarePaginator {
        $applicant = $request->user();

        if (! $applicant || ! $applicant->isApplicant()) {
            return $jobs;
        }

        // Load the applicant skills once. SkillMatchingService::calculate()
        // will then reuse the already-loaded relationship.
        $applicant->loadMissing('applicantSkills.skill');

        $collection = $jobs
            ->getCollection()
            ->map(function (Job $job) use ($applicant) {
                $job->current_match = $this->matching->calculateAndStore(
                    $job,
                    $applicant
                );

                return $job;
            })
            ->sortByDesc(function (Job $job) {
                return (float) ($job->current_match?->match_score ?? 0);
            })
            ->values();

        $jobs->setCollection($collection);

        return $jobs;
    }

    private function baseQuery(): Builder
    {
        return Job::query()
            ->with([
                'company',
                'category',
                'jobType',
                'workSetup',
                'jobSkills.skill',
            ])
            ->where('status', 'published')
            ->where('approval_status', 'approved')
            ->where(function (Builder $query) {
                $query
                    ->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            });
    }
}