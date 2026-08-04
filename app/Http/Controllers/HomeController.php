<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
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
            ->limit(6)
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
                ->limit(6)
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
            ->limit(6)
            ->get();

        return view('home', compact(
            'featuredJobs',
            'categories',
            'featuredCompanies'
        ));
    }
}