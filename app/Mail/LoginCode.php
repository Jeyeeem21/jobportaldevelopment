<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class LoginCode extends Mailable
{
    public function __construct(public readonly string $code, public readonly bool $registration = false) {}

    public function build(): self
    {
        return $this->subject($this->registration ? 'Verify your job portal registration' : 'Your job portal sign-in code')->text('emails.login-code');
    }
}
