<?php
/*
ADD this check near the start of BOTH create() and store(), after you have $job and authenticated $request.
This enforces the "required seminar before applying" rule.

$this->ensureRequiredSeminarAttended($request, $job);

Then add this private method inside JobApplicationController:
*/

private function ensureRequiredSeminarAttended(\Illuminate\Http\Request $request, \App\Models\Job $job): void
{
    if (($job->seminar_requirement ?? 'none') !== 'required' || ! $job->seminar_id) {
        return;
    }

    $hasAttended = \App\Models\SeminarRegistration::query()
        ->where('seminar_id', $job->seminar_id)
        ->where('applicant_id', $request->user()->id)
        ->where('status', 'attended')
        ->exists();

    abort_unless(
        $hasAttended,
        403,
        'You must attend the required seminar before you can apply for this job.'
    );
}
