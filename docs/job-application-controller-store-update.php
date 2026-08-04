<?php

/*
|--------------------------------------------------------------------------
| Update Applicant\JobApplicationController
|--------------------------------------------------------------------------
|
| Add this import:
|
| use App\Services\ApplicationEmailNotificationService;
|
| Inject the service:
*/

public function __construct(
    private ApplicationEmailNotificationService $emailNotifications
) {
}

/*
|--------------------------------------------------------------------------
| After the application has been created successfully:
|--------------------------------------------------------------------------
*/

$this->emailNotifications->sendApplicationSubmitted($application);

/*
|--------------------------------------------------------------------------
| Recommended final part of store():
|--------------------------------------------------------------------------
*/

$this->emailNotifications->sendApplicationSubmitted($application);

return redirect()
    ->route('applicant.applications.success', $application)
    ->with('success', 'Application submitted successfully. Email notifications have been queued.');
