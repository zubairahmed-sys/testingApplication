<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OpenEnrollmentWelcomeMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $employeeName,
        public string $employerName,
        public string $enrollmentUrl,
        public ?string $closesOnLabel = null,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Open enrollment has started',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.open-enrollment-welcome',
        );
    }
}
