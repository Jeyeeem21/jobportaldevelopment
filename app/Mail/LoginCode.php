<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class LoginCode extends Mailable
{
    public function __construct(public readonly string $code) {}

    public function build(): self
    {
        return $this->subject('Your job portal sign-in code')->text('emails.login-code');
    }
}
