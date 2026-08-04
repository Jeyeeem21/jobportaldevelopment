<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = JobApplication::query()
            ->with(['applicant.applicantProfile', 'job.company', 'resume'])
            ->when($request->filled('status'), fn ($query) =>
                $query->where('status', $request->status)
            )
            ->latest('applied_at')->paginate(15)->withQueryString();

        return view('admin.applications.index', compact('applications'));
    }

    public function show(JobApplication $application): View
    {
        $application->load([
            'applicant.applicantProfile', 'job.company', 'resume',
            'answers.question', 'statusHistories.changedBy',
        ]);

        return view('admin.applications.show', compact('application'));
    }
}
