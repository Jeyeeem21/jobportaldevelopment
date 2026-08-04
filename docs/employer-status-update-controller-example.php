<?php

use App\Services\ApplicationEmailNotificationService;

/*
|--------------------------------------------------------------------------
| Inject in Employer\ApplicantController
|--------------------------------------------------------------------------
*/

public function __construct(
    private ApplicationEmailNotificationService $emailNotifications
) {
}

/*
|--------------------------------------------------------------------------
| In the method that updates application status:
|--------------------------------------------------------------------------
*/

$previousStatus = $application->status;

$application->update([
    'status' => $validated['status'],
    'employer_notes' => $validated['remarks'] ?? null,
]);

$this->emailNotifications->sendStatusChanged(
    application: $application->fresh(),
    previousStatus: $previousStatus,
    remarks: $validated['remarks'] ?? null
);

/*
|--------------------------------------------------------------------------
| When interview is scheduled:
|--------------------------------------------------------------------------
*/

$this->emailNotifications->sendInterviewScheduled(
    $application->fresh(),
    [
        'date' => $validated['interview_date'],
        'time' => $validated['interview_time'],
        'mode' => $validated['interview_mode'],
        'location' => $validated['interview_location'] ?? null,
        'meeting_link' => $validated['meeting_link'] ?? null,
        'notes' => $validated['interview_notes'] ?? null,
    ]
);

/*
|--------------------------------------------------------------------------
| When job offer is sent:
|--------------------------------------------------------------------------
*/

$this->emailNotifications->sendJobOffer(
    $application->fresh(),
    [
        'offered_salary' => $validated['offered_salary'] ?? null,
        'start_date' => $validated['start_date'] ?? null,
        'message' => $validated['offer_message'] ?? null,
    ]
);
