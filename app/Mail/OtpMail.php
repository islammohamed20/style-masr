<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $otp,
        public string $type = 'registration',
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->type === 'login'
            ? 'رمز التحقق لتسجيل الدخول - Style Masr'
            : 'رمز التحقق للتسجيل - Style Masr';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.otp',
            with: [
                'otp' => $this->otp,
                'type' => $this->type,
            ],
        );
    }
}
