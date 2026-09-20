<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Employer\UpdateApplicationStatusRequest;
use App\Models\JobApplication;
use App\Services\ApplicationEmailNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ApplicantController extends Controller
{
    public function __construct(
        private readonly ApplicationEmailNotificationService $emailNotifications
    ) {
    }

    public function index(Request $request): View
    {
        $company = $this->company($request);

        $applications = JobApplication::query()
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
                        'status',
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
            ->paginate(12)
            ->withQueryString();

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

        $oldStatus = $application->status;
        $newStatus = $validated['status'];

        DB::transaction(function () use (
            $request,
            $application,
            $validated,
            $oldStatus,
            $newStatus
        ): void {
            $timestamps = [
                'reviewed_at' => in_array(
                    $newStatus,
                    [
                        'under_review',
                        'shortlisted',
                        'interview',
                        'offered',
                        'hired',
                        'rejected',
                    ],
                    true
                )
                    ? now()
                    : $application->reviewed_at,

                'shortlisted_at' =>
                    $newStatus === 'shortlisted'
                        ? now()
                        : $application->shortlisted_at,

                'rejected_at' =>
                    $newStatus === 'rejected'
                        ? now()
                        : $application->rejected_at,

                'hired_at' =>
                    $newStatus === 'hired'
                        ? now()
                        : $application->hired_at,
            ];

            $application->update(array_merge([
                'status' => $newStatus,

                'employer_notes' =>
                    $validated['employer_notes'] ?? null,

                'rejection_reason' =>
                    $newStatus === 'rejected'
                        ? ($validated['rejection_reason'] ?? null)
                        : null,
            ], $timestamps));

            /*
             * Gumawa lang ng history kapag nagbago talaga
             * ang application status.
             */
            if ($oldStatus !== $newStatus) {
                $application
                    ->statusHistories()
                    ->create([
                        'changed_by' =>
                            $request->user()->id,

                        'old_status' =>
                            $oldStatus,

                        'new_status' =>
                            $newStatus,

                        'remarks' =>
                            $validated['remarks'] ?? null,
                    ]);
            }
        });

        /*
         * I-send lang ang email pagkatapos maging
         * successful ang database transaction.
         */
        if ($oldStatus !== $newStatus) {
            $this->emailNotifications
                ->sendStatusChanged(
                    application: $application->fresh([
                        'applicant',
                        'job.company',
                    ]),

                    previousStatus: $oldStatus,

                    remarks:
                        $validated['remarks']
                        ?? $validated['employer_notes']
                        ?? $validated['rejection_reason']
                        ?? null
                );
        }

        return back()->with(
            'success',
            $oldStatus !== $newStatus
                ? 'Application status updated and email notification queued successfully.'
                : 'Application details updated successfully.'
        );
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