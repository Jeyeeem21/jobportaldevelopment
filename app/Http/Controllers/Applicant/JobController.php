<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobCategory;
use App\Models\JobType;
use App\Models\WorkSetup;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(Request $request): View
    {
        $jobs = Job::query()
            ->published()
            ->with(['company', 'category', 'jobType', 'workSetup'])
            ->withCount('applications')
            ->latest('published_at')
            ->get();

        return view('applicant.jobs.index', [
            'jobs' => $jobs,
            'savedJobIds' => $request->user()->savedJobs()->pluck('job_id')->all(),
            'categories' => JobCategory::query()->where('is_active', true)->orderBy('name')->get(),
            'jobTypes' => JobType::query()->where('is_active', true)->orderBy('name')->get(),
            'workSetups' => WorkSetup::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }
}
