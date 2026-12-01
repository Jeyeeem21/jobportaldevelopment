<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('employerProfile.company');

        $company = $user->employerProfile?->company;

        $jobsQuery = $company
            ? $company->jobs()
            : null;

        $applicationsQuery = $company
            ? JobApplication::query()
                ->whereNull('employer_deleted_at')
                ->whereHas('job', fn ($query) => $query->where('company_id', $company->id))
            : null;

        $recentApplicants = $applicationsQuery
            ? (clone $applicationsQuery)
                ->with([
                    'applicant.applicantProfile',
                    'job',
                    'resume',
                ])
                ->latest('applied_at')
                ->limit(6)
                ->get()
            : collect();

        $recentJobs = $jobsQuery
            ? (clone $jobsQuery)
                ->withCount('applications')
                ->latest()
                ->limit(5)
                ->get()
            : collect();

        return view('employer.dashboard', [
            'user' => $user,
            'company' => $company,
            'totalJobs' => $jobsQuery ? (clone $jobsQuery)->count() : 0,
            'activeJobs' => $jobsQuery
                ? (clone $jobsQuery)->withPostingStatus('published')->count()
                : 0,
            'pendingJobs' => $jobsQuery
                ? (clone $jobsQuery)->where('approval_status', 'pending')->count()
                : 0,
            'totalApplicants' => $applicationsQuery
                ? (clone $applicationsQuery)->count()
                : 0,
            'shortlistedApplicants' => $applicationsQuery
                ? (clone $applicationsQuery)->where('status', 'shortlisted')->count()
                : 0,
            'recentApplicants' => $recentApplicants,
            'recentJobs' => $recentJobs,
        ]);
    }
}
