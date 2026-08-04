<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicantApplicationStatusChangedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public JobApplication $application,
        public string $previousStatus,
        public ?string $remarks = null
    ) {
        $this->application->loadMissing(['job.company', 'applicant']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Application Status Updated'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.applications.applicant-status-changed'
        );
    }
}
