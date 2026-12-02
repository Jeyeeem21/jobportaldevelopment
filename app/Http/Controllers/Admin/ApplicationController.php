<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Http\Requests\UpdateApplicationStatusRequest;
use App\Services\ApplicationStatusUpdater;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = JobApplication::query()
            ->select('job_applications.*')
            ->join('users as applicant_users', 'applicant_users.id', '=', 'job_applications.applicant_id')
            ->with(['applicant.applicantProfile', 'job.company', 'job.postedBy', 'resume'])
            ->when($request->filled('status'), fn ($query) =>
                $query->where('job_applications.status', $request->status)
            )
            ->orderBy('applicant_users.last_name')
            ->orderBy('applicant_users.first_name')
            ->get();

        return view('admin.applications.index', compact('applications'));
    }

    public function updateStatus(UpdateApplicationStatusRequest $request, JobApplication $application, ApplicationStatusUpdater $updater): RedirectResponse
    {
        $updater->update($application, $request->user(), $request->validated());

        return back()->with('success', 'Application updated successfully.');
    }

    public function show(JobApplication $application): View
    {
        $application->load([
            'applicant.applicantProfile', 'job.company', 'job.postedBy', 'resume',
            'answers.question', 'statusHistories.changedBy',
        ]);

        return view('admin.applications.show', compact('application'));
    }
}
