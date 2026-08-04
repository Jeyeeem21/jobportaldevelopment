<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicantJobOfferMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public JobApplication $application,
        public ?float $offeredSalary = null,
        public ?string $startDate = null,
        public ?string $offerMessage = null
    ) {
        $this->application->loadMissing(['job.company', 'applicant']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'You Received a Job Offer'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.applications.applicant-job-offer'
        );
    }
}
