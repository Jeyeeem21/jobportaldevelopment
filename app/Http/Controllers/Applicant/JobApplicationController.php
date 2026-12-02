<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Applicant\SubmitJobApplicationRequest;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\SiteSetting;
use App\Support\ApplicationSetup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Services\ApplicationEmailNotificationService;
class JobApplicationController extends Controller
{
    public function __construct(
        private ApplicationEmailNotificationService $emailNotifications
    ) {
    }

    public function create(Request $request, Job $job): View|RedirectResponse
    {
        $this->ensureJobCanAcceptApplications($job);

        $user = $request->user()->load([
            'applicantProfile',
            'resumes' => fn ($query) => $query
                ->latest('is_default')
                ->latest(),
        ]);

        $existingApplication = JobApplication::query()
            ->where('job_id', $job->id)
            ->where('applicant_id', $user->id)
            ->first();

        if ($existingApplication) {
            $existingApplication->forceFill(['applicant_deleted_at' => null])->save();
            return redirect()
                ->route('applicant.applications.show', $existingApplication)
                ->with('info', 'You have already applied for this job.');
        }

        if (ApplicationSetup::blocker($user, $job)) {
            return redirect()->route('jobs.show', $job->slug)->with('showApplicationSetup', true);
        }

        $job->load([
            'company',
            'category',
            'jobType',
            'workSetup',
            'experienceLevel',
            'educationLevel',
            'skills',
        ]);

        

        return view('applicant.jobs.apply', [
            'job' => $job,
            'user' => $user,
            'resumes' => $user->resumes,
            'defaultResume' => $user->resumes->firstWhere('is_default', true)
                ?? $user->resumes->first(),
        ]);
    }

    public function store(
        SubmitJobApplicationRequest $request,
        Job $job
    ): RedirectResponse {
        $this->ensureJobCanAcceptApplications($job);

        $user = $request->user();
        $existingApplication = JobApplication::query()
        ->where('job_id', $job->id)
        ->where('applicant_id', $user->id)
        ->first();

        if ($existingApplication) {
            $existingApplication->forceFill(['applicant_deleted_at' => null])->save();
            return redirect()
                ->route('applicant.applications.show', $existingApplication)
                ->with('info', 'You have already applied for this job.');
        }

        if (ApplicationSetup::blocker($user, $job)) {
            return redirect()->route('jobs.show', $job->slug)->with('showApplicationSetup', true);
        }

        $resume = $user->resumes()
            ->whereKey($request->validated('resume_id'))
            ->firstOrFail();

        $application = DB::transaction(function () use (
            $request,
            $job,
            $user,
            $resume
        ): JobApplication {
            Job::query()->lockForUpdate()->findOrFail($job->id);
            $this->ensureJobCanAcceptApplications($job);

            $data = [
                'job_id' => $job->id,
                'applicant_id' => $user->id,
                'resume_id' => $resume->id,
                'application_no' => $this->generateApplicationNumber(),
                'cover_letter' => $request->validated('cover_letter'),
                'expected_salary' => $request->validated('expected_salary'),
                'notice_period_days' => $request->validated('notice_period_days'),
                'available_start_date' => $request->validated('available_start_date'),
                'status' => 'submitted',
                'applied_at' => now(),
            ];

            /*
             * Remove optional fields that do not exist in the current schema.
             * This makes the implementation compatible with earlier migrations.
             */
            $data = collect($data)
                ->filter(function ($value, $column) {
                    return Schema::hasColumn('job_applications', $column);
                })
                ->all();

            return JobApplication::query()->create($data);
        });

        $this->emailNotifications
        ->sendApplicationSubmitted($application);
        
        return redirect()
            ->route('applicant.applications.success', $application);
    }

    public function success(
        Request $request,
        JobApplication $application
    ): View {
        $this->authorizeApplicantApplication($request, $application);

        $application->load([
            'job.company',
            'resume',
        ]);

        return view('applicant.jobs.application-success', compact('application'));
    }

    private function ensureJobCanAcceptApplications(Job $job): void
    {
        abort_unless(
            Job::query()->published()->whereKey($job->id)->exists(),
            404
        );

        abort_if(
            class_exists(SiteSetting::class)
            && SiteSetting::getValue('application_enabled', true) === false,
            503,
            'Job applications are temporarily unavailable.'
        );
    }

    private function authorizeApplicantApplication(
        Request $request,
        JobApplication $application
    ): void {
        abort_unless(
            (int) $application->applicant_id
                === (int) $request->user()->id,
            403
        );
    }


    private function generateApplicationNumber(): string
    {
        do {
            $number = 'APP-'
                .now()->format('Ymd')
                .'-'
                .strtoupper(Str::random(7));
        } while (
            JobApplication::query()
                ->where('application_no', $number)
                ->exists()
        );

        return $number;
    }
}
