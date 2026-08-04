<?php

namespace App\Jobs;

use App\Mail\SeminarCertificateAvailableMail;
use App\Models\SeminarRegistration;
use App\Services\SeminarCertificateService;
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

    public function handle(
        SeminarCertificateService $service
    ): void {
        $registration = SeminarRegistration::query()
            ->with([
                'applicant',
                'seminar.certificate',
            ])
            ->findOrFail($this->registrationId);

        /*
         * Certificate generation.
         */
        try {
            $registration = $service->generate(
                registration: $registration,
                force: $this->force
            );

            $registration->update([
                'certificate_generation_failed_at' => null,
                'certificate_generation_error' => null,
            ]);
        } catch (Throwable $exception) {
            $registration->update([
                'certificate_generation_failed_at' => now(),
                'certificate_generation_error' =>
                    $exception->getMessage(),
            ]);

            Log::error(
                'Seminar certificate generation failed.',
                [
                    'registration_id' => $registration->id,
                    'seminar_id' => $registration->seminar_id,
                    'error' => $exception->getMessage(),
                ]
            );

            throw $exception;
        }

        /*
         * Do not send an email when disabled or when the
         * applicant has no email address.
         */
        if (
            ! $this->sendEmail
            || blank($registration->applicant?->email)
        ) {
            return;
        }

        /*
         * Use send(), not queue(), because this class is
         * already running inside a queued job.
         *
         * This also ensures certificate_emailed_at is only
         * updated after the email is actually sent.
         */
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

    public function failed(
        ?Throwable $exception
    ): void {
        $registration = SeminarRegistration::query()
            ->find($this->registrationId);

        if (! $registration) {
            return;
        }

        /*
         * Do not overwrite a successful certificate
         * generation when only the email failed.
         */
        if (! $registration->certificate_generated_at) {
            $registration->update([
                'certificate_generation_failed_at' => now(),
                'certificate_generation_error' =>
                    $exception?->getMessage()
                    ?? 'Certificate generation failed.',
            ]);
        }

        Log::error(
            'GenerateSeminarCertificateJob permanently failed.',
            [
                'registration_id' => $this->registrationId,
                'error' => $exception?->getMessage(),
            ]
        );
    }
}