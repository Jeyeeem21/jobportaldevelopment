<?php

namespace App\Jobs;

use App\Mail\SeminarCertificateAvailableMail;
use App\Models\SeminarRegistration;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class GenerateSeminarCertificateJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 120;

    public int $backoff = 10;

    public function __construct(
        public int $registrationId,
        public bool $force = false,
        public bool $sendEmail = true
    ) {
    }

    // Keep the job class and serialized properties for jobs queued before issuance was removed.
    public function handle(): void
    {
        $registration = SeminarRegistration::query()->with(['applicant', 'seminar'])->find($this->registrationId);

        if ($this->force || ! $this->sendEmail || ! $registration?->certificate_generated_at
            || ! $registration->certificate_path || $registration->certificate_emailed_at
            || blank($registration->applicant?->email)
            || ! Storage::disk('public')->exists($registration->certificate_path)) {
            return;
        }

        try {
            Mail::to($registration->applicant->email)
                ->send(
                    new SeminarCertificateAvailableMail(
                        $registration->fresh([
                            'applicant',
                            'seminar',
                        ])
                    )
                );

            $registration->update([
                'certificate_emailed_at' => now(),
            ]);
        } catch (Throwable $exception) {
            /*
             * The certificate was already generated.
             * Log the email failure without removing or
             * invalidating the generated PDF.
             */
            Log::error(
                'Seminar certificate email failed.',
                [
                    'registration_id' => $registration->id,
                    'email' => $registration->applicant?->email,
                    'error' => $exception->getMessage(),
                ]
            );

            throw $exception;
        }
    }
}
