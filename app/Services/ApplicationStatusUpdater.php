<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ApplicationStatusUpdater
{
    public function __construct(private readonly ApplicationEmailNotificationService $emailNotifications) {}

    public function update(JobApplication $application, User $actor, array $validated): bool
    {
        $newStatus = $validated['status'];

        [$application, $oldStatus] = DB::transaction(function () use (
            $actor,
            $application,
            $validated,
            $newStatus
        ): array {
            $application = JobApplication::query()->lockForUpdate()->findOrFail($application->id);
            $oldStatus = $application->status;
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

            $interview = $newStatus === 'interview' ? [
                'interview_at' => $validated['interview_at'],
                'interview_mode' => $validated['interview_mode'],
                'interview_notes' => $validated['interview_notes'] ?? null,
                'interview_location' => $validated['interview_mode'] === 'face_to_face' ? $validated['interview_location'] : null,
                'interview_meeting_link' => $validated['interview_mode'] === 'online' ? $validated['interview_meeting_link'] : null,
            ] : [];

            $application->update(array_merge([
                'status' => $newStatus,

                'employer_notes' =>
                    $validated['employer_notes'] ?? null,

                'rejection_reason' =>
                    $newStatus === 'rejected'
                        ? ($validated['rejection_reason'] ?? null)
                        : null,
            ], $timestamps, $interview));

            /*
             * Gumawa lang ng history kapag nagbago talaga
             * ang application status.
             */
            if ($oldStatus !== $newStatus) {
                $application
                    ->statusHistories()
                    ->create([
                        'changed_by' =>
                            $actor->id,

                        'old_status' =>
                            $oldStatus,

                        'new_status' =>
                            $newStatus,

                        'remarks' =>
                            $validated['remarks'] ?? null,
                    ]);
            }
            return [$application, $oldStatus];
        });

        /*
         * I-send lang ang email pagkatapos maging
         * successful ang database transaction.
         */
        if ($newStatus === 'interview' && ($oldStatus !== $newStatus || $application->wasChanged(['interview_at', 'interview_mode', 'interview_location', 'interview_meeting_link', 'interview_notes']))) {
            $this->emailNotifications->sendInterviewScheduled($application->fresh(), [
                'date' => $application->interview_at->toDateString(),
                'time' => $application->interview_at->format('H:i'),
                'mode' => $application->interview_mode,
                'location' => $application->interview_location,
                'meeting_link' => $application->interview_meeting_link,
                'notes' => $validated['interview_notes'] ?? $validated['remarks'] ?? null,
            ]);
        } elseif ($oldStatus !== $newStatus) {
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

        return $oldStatus !== $newStatus;
    }
}
