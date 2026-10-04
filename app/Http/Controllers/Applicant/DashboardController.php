<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Job;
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
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentApplications = $user->applications()
            ->with([
                'job.company',
                'job.jobType',
                'job.workSetup',
            ])
            ->latest('applied_at')
            ->limit(5)
            ->get();

        $recommendedJobs = Job::query()
            ->published()
            ->with([
                'company',
                'category',
                'jobType',
                'workSetup',
            ])
            ->when(
                $user->applicantProfile?->preferred_work_setup &&
                $user->applicantProfile->preferred_work_setup !== 'any',
                function ($query) use ($user) {
                    $query->whereHas('workSetup', function ($workSetupQuery) use ($user) {
                        $workSetupQuery->where(
                            'slug',
                            str_replace('_', '-', $user->applicantProfile->preferred_work_setup)
                        );
                    });
                }
            )
            ->whereDoesntHave('applications', function ($query) use ($user) {
                $query->where('applicant_id', $user->id);
            })
            ->latest('published_at')
            ->limit(6)
            ->get();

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
