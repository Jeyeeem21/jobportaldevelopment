<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Company;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'applicants' => User::where('role', 'applicant')->count(),
                'employers' => User::where('role', 'employer')->count(),
                'companies' => Company::count(),
                'verifiedCompanies' => Company::where('verification_status', 'verified')->count(),
                'jobs' => Job::count(),
                'activeJobs' => Job::where('status', 'published')->where('approval_status', 'approved')->count(),
                'pendingJobs' => Job::where('approval_status', 'pending')->count(),
                'applications' => JobApplication::count(),
            ],
            'pendingCompanies' => Company::with('industry')
                ->where('verification_status', 'pending')
                ->latest()->limit(5)->get(),
            'pendingJobs' => Job::with('company')
                ->where('approval_status', 'pending')
                ->latest()->limit(5)->get(),
            'recentUsers' => User::latest()->limit(6)->get(),
            'activities' => AdminActivityLog::with('admin')
                ->latest('created_at')->limit(8)->get(),
        ]);
    }
}
