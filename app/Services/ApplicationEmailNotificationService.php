<?php

namespace App\Services;

use App\Mail\ApplicantApplicationStatusChangedMail;
use App\Mail\ApplicantApplicationSubmittedMail;
use App\Mail\ApplicantInterviewScheduledMail;
use App\Mail\ApplicantJobOfferMail;
use App\Mail\EmployerNewApplicationMail;
use App\Models\JobApplication;
use App\Models\SiteSetting;
use App\Models\User;
use App\Notifications\PortalNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class ApplicationEmailNotificationService
{
    public function sendApplicationSubmitted(JobApplication $application): void
    {
        $application->loadMissing([
            'applicant',
            'job.company.employerProfiles.user',
            'job.postedBy',
        ]);

        $application->applicant?->notify(new PortalNotification(
            'Application submitted',
            "Your application for {$application->job?->title} was submitted successfully.",
            route('applicant.applications.show', $application),
            'file-check-2'
        ));

        foreach ($application->job?->company?->employerProfiles ?? [] as $profile) {
            $profile->user?->notify(new PortalNotification(
                'New job application',
                "{$application->applicant?->full_name} applied for {$application->job?->title}.",
                route('employer.applicants.show', $application),
                'user-plus'
            ));
        }

        User::query()->where('role', 'admin')->where('status', 'active')->each(function (User $admin) use ($application) {
            $admin->notify(new PortalNotification(
                'New application',
                "{$application->applicant?->full_name} applied for {$application->job?->title}.",
                $application->job?->postedBy?->isAdmin() ? route('admin.applications.show', $application) : route('admin.dashboard'),
                'bell-ring'
            ));
        });

        if ($this->enabled('notify_applicant_application_submitted', true)) {
            if ($application->applicant?->email) {
                Mail::to($application->applicant->email)
                    ->queue(new ApplicantApplicationSubmittedMail($application));
            }
        }

        if ($this->enabled('notify_employer_new_application', true)) {
            foreach ($this->employerRecipients($application) as $recipient) {
                Mail::to($recipient['email'])
                    ->queue(new EmployerNewApplicationMail(
                        application: $application,
                        recipientName: $recipient['name']
                    ));
            }
        }

        if ($this->enabled('notify_admin_new_application', false)) {
            $adminEmail = SiteSetting::getValue(
                'admin_notification_email',
                config('mail.from.address')
            );

            if ($adminEmail) {
                Mail::to($adminEmail)
                    ->queue(new EmployerNewApplicationMail(
                        application: $application,
                        recipientName: 'Administrator'
                    ));
            }
        }
    }

    public function sendStatusChanged(
        JobApplication $application,
        string $previousStatus,
        ?string $remarks = null
    ): void {
        $application->loadMissing(['applicant', 'job.company']);

        $application->applicant?->notify(new PortalNotification(
            'Application status updated',
            "Your application for {$application->job?->title} is now ".ucwords(str_replace('_', ' ', $application->status)).".",
            route('applicant.applications.show', $application),
            'badge-check'
        ));

        if (
            $this->enabled('notify_applicant_status_change', true) &&
            $application->applicant?->email
        ) {
            Mail::to($application->applicant->email)
                ->queue(new ApplicantApplicationStatusChangedMail(
                    application: $application,
                    previousStatus: $previousStatus,
                    remarks: $remarks
                ));
        }
    }

    public function sendInterviewScheduled(
        JobApplication $application,
        array $interview
    ): void {
        $application->loadMissing(['applicant', 'job.company']);

        if (
            ! $this->enabled('notify_applicant_interview', true) ||
            ! $application->applicant?->email
        ) {
            return;
        }

        Mail::to($application->applicant->email)
            ->queue(new ApplicantInterviewScheduledMail(
                application: $application,
                interviewDate: $interview['date'],
                interviewTime: $interview['time'],
                interviewMode: $interview['mode'],
                interviewLocation: $interview['location'] ?? null,
                meetingLink: $interview['meeting_link'] ?? null,
                notes: $interview['notes'] ?? null
            ));
    }

    public function sendJobOffer(
        JobApplication $application,
        array $offer
    ): void {
        $application->loadMissing(['applicant', 'job.company']);

        if (
            ! $this->enabled('notify_applicant_job_offer', true) ||
            ! $application->applicant?->email
        ) {
            return;
        }

        Mail::to($application->applicant->email)
            ->queue(new ApplicantJobOfferMail(
                application: $application,
                offeredSalary: $offer['offered_salary'] ?? null,
                startDate: $offer['start_date'] ?? null,
                offerMessage: $offer['message'] ?? null
            ));
    }

    private function employerRecipients(JobApplication $application): Collection
    {
        $company = $application->job?->company;

        if (! $company) {
            return collect();
        }

        $recipients = collect();

        if ($company->email) {
            $recipients->push([
                'email' => $company->email,
                'name' => $company->name,
            ]);
        }

        foreach ($company->employerProfiles ?? [] as $profile) {
            if ($profile->user?->email) {
                $recipients->push([
                    'email' => $profile->user->email,
                    'name' => $profile->user->full_name,
                ]);
            }
        }

        return $recipients
            ->unique('email')
            ->values();
    }

    private function enabled(string $key, bool $default): bool
    {
        if (! class_exists(SiteSetting::class)) {
            return $default;
        }

        return (bool) SiteSetting::getValue($key, $default);
    }
}
