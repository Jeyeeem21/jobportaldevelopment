<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\JobApplication;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredJobsLimit = max(1, (int) SiteSetting::getValue('featured_jobs_limit', 6));
        $featuredCompaniesLimit = max(1, (int) SiteSetting::getValue('featured_companies_limit', 6));
        $featuredJobs = Job::query()
            ->published()
            ->with([
                'company',
                'category',
                'jobType',
                'workSetup',
            ])
            ->withExists([
                'savedByUsers as is_saved' => function ($query) {
                    if (auth()->check()) {
                        $query->where('user_id', auth()->id());
                    } else {
                        $query->whereRaw('1 = 0');
                    }
                },
            ])
            ->where('is_featured', true)
            ->latest('published_at')
            ->limit($featuredJobsLimit)
            ->get();

        /*
         * Kapag wala pang featured jobs, mag-display muna
         * ng latest published jobs para hindi blank ang homepage.
         */
        if ($featuredJobs->isEmpty()) {
            $featuredJobs = Job::query()
                ->published()
                ->with([
                    'company',
                    'category',
                    'jobType',
                    'workSetup',
                ])
                ->withExists([
                    'savedByUsers as is_saved' => function ($query) {
                        if (auth()->check()) {
                            $query->where('user_id', auth()->id());
                        } else {
                            $query->whereRaw('1 = 0');
                        }
                    },
                ])
                ->latest('published_at')
                ->limit($featuredJobsLimit)
                ->get();
        }

        $categories = JobCategory::query()
            ->where('is_active', true)
            ->withCount([
                'jobs as published_jobs_count' => function ($query) {
                    $query->published();
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(8)
            ->get();

        $featuredCompanies = Company::query()
            ->where('status', 'active')
            ->withCount([
                'jobs as active_jobs_count' => function ($query) {
                    $query->published();
                },
            ])
            ->orderByDesc('active_jobs_count')
            ->limit($featuredCompaniesLimit)
            ->get();


        // Unified landing-page search data. Search/filtering happens locally in the
        // browser so results appear immediately without leaving the landing page.
        $searchJobs = Job::query()
            ->published()
            ->with(['company', 'category', 'jobType', 'workSetup'])
            ->withCount('applications')
            ->latest('published_at')
            ->limit(100)
            ->get();

        $searchCompanies = Company::query()
            ->where('status', 'active')
            ->with(['industry', 'city'])
            ->withCount([
                'jobs as active_jobs_count' => fn ($query) => $query->published(),
            ])
            ->orderByDesc('verification_status')
            ->orderBy('name')
            ->limit(100)
            ->get();

        $portalStats = [
            'applicants' => User::where('role', 'applicant')->where('status', 'active')->count(),
            'companies' => Company::where('status', 'active')->whereHas('jobs', fn ($query) => $query->published())->count(),
            'jobs' => Job::published()->count(),
            'hires' => JobApplication::where('status', 'hired')->count(),
        ];

        return view('home', compact(
            'portalStats',
            'featuredJobs',
            'categories',
            'featuredCompanies',
            'searchJobs',
            'searchCompanies'
        ));
    }
}
