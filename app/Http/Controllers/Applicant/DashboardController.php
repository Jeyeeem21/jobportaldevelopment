<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $user->load([
            'applicantProfile.city',
            'resumes',
        ]);

        $applicationStats = $user->applications()
            ->whereNull('applicant_deleted_at')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentApplications = $user->applications()
            ->whereNull('applicant_deleted_at')
            ->with([
                'job.company',
                'job.jobType',
                'job.workSetup',
            ])
            ->latest('applied_at')
            ->limit(5)
            ->get();

        $recommendedJobs = app(\App\Services\SkillMatchingService::class)->recommendedJobs($user, PHP_INT_MAX)
            ->reject(fn ($job) => $user->applications()->where('job_id', $job->id)->exists())->take(6);

        return view('applicant.dashboard', [
            'user' => $user,
            'profile' => $user->applicantProfile,
            'applicationStats' => $applicationStats,
            'recentApplications' => $recentApplications,
            'recommendedJobs' => $recommendedJobs,
            'savedJobsCount' => $user->savedJobs()->count(),
            'resumeCount' => $user->resumes()->count(),
            'skillsCount' => $user->applicantSkills()->count(),
        ]);
    }
}
