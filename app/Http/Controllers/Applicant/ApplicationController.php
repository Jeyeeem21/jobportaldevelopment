<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = $request->user()
            ->applications()
            ->with([
                'job.company',
                'job.jobType',
                'job.workSetup',
                'resume',
            ])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->select('job_applications.*')
            ->join('jobs as application_jobs', 'application_jobs.id', '=', 'job_applications.job_id')
            ->orderBy('application_jobs.title')
            ->paginate(10)
            ->withQueryString();

        return view('applicant.applications.index', compact('applications'));
    }

    public function show(Request $request, JobApplication $application): View
    {
        abort_unless($application->applicant_id === $request->user()->id, 403);

        $application->load([
            'job.company',
            'job.category',
            'job.jobType',
            'job.workSetup',
            'resume',
            'statusHistories.changedBy',
        ]);

        return view('applicant.applications.show', compact('application'));
    }
}
