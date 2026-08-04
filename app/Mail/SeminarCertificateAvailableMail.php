<?php
namespace App\Mail;
use App\Models\SeminarRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
class SeminarCertificateAvailableMail extends Mailable implements ShouldQueue {
    use Queueable, SerializesModels;
    public int $tries=3;
    public function __construct(public SeminarRegistration $registration) { $this->registration->loadMissing(['applicant','seminar']); }
    public function envelope(): Envelope { return new Envelope(subject:'Your Seminar E-Certificate is Ready'); }
    public function content(): Content { return new Content(view:'emails.seminars.certificate-available'); }
}
