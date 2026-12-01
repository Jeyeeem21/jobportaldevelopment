<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateApplicationStatusRequest;
use App\Models\JobApplication;
use App\Services\ApplicationStatusUpdater;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicantController extends Controller
{
    public function __construct(
        private readonly ApplicationStatusUpdater $statusUpdater
    ) {
    }

    public function index(Request $request): View
    {
        $company = $this->company($request);

        $applications = JobApplication::query()
            ->whereNull('employer_deleted_at')
            ->select('job_applications.*')
            ->join('users as applicant_users', 'applicant_users.id', '=', 'job_applications.applicant_id')
            ->with([
                'applicant.applicantProfile',
                'job',
                'resume',
            ])
            ->whereHas(
                'job',
                fn ($query) => $query->where(
                    'company_id',
                    $company->id
                )
            )
            ->when(
                $request->filled('status'),
                function ($query) use ($request) {
                    $query->where(
                        'job_applications.status',
                        $request->status
                    );
                }
            )
            ->when(
                $request->filled('job_id'),
                function ($query) use ($request) {
                    $query->where(
                        'job_id',
                        $request->job_id
                    );
                }
            )
            ->orderBy('applicant_users.last_name')
            ->orderBy('applicant_users.first_name')
            ->get();

        return view('employer.applicants.index', [
            'company' => $company,
            'applications' => $applications,
            'jobs' => $company->jobs()
                ->orderBy('title')
                ->get(['id', 'title']),
        ]);
    }

    public function show(
        Request $request,
        JobApplication $application
    ): View {
        abort_if($application->employer_deleted_at, 404);
        $this->authorizeApplication(
            $request,
            $application
        );

        $application->load([
            'applicant.applicantProfile.city',
            'applicant.resumes',
            'applicant.experiences',
            'applicant.educations.educationLevel',
            'applicant.applicantSkills.skill',
            'job.company',
            'job.category',
            'job.jobType',
            'job.workSetup',
            'resume',
            'answers.question',
            'statusHistories.changedBy',
        ]);

        return view(
            'employer.applicants.show',
            compact('application')
        );
    }

    public function updateStatus(
        UpdateApplicationStatusRequest $request,
        JobApplication $application
    ): RedirectResponse {
        $this->authorizeApplication(
            $request,
            $application
        );

        $validated = $request->validated();

        $statusChanged = $this->statusUpdater->update($application, $request->user(), $validated);

        return back()->with(
            'success',
            $statusChanged
                ? 'Application status updated and email notification queued successfully.'
                : 'Application details updated successfully.'
        );
    }

    public function destroy(Request $request, JobApplication $application)
    {
        $this->authorizeApplication($request, $application);
        abort_unless($application->status === 'rejected', 422, 'Only rejected applications can be removed.');
        $application->forceFill(['employer_deleted_at' => now()])->save();
        return redirect()->route('employer.applicants.index')->with('success', 'Rejected application removed from your list.');
    }

    private function company(Request $request)
    {
        $company = $request
            ->user()
            ->employerProfile
            ?->company;

        abort_unless(
            $company,
            403,
            'Please complete your company profile first.'
        );

        return $company;
    }

    private function authorizeApplication(
        Request $request,
        JobApplication $application
    ): void {
        $companyId = $request
            ->user()
            ->employerProfile
            ?->company_id;

        abort_unless(
            $companyId
            && $application->job()
                ->where('company_id', $companyId)
                ->exists(),
            403
        );
    }
}
