<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnrollmentSubmittedMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $employeeName,
        public string $employerName,
        public string $enrollmentViewUrl,
        public ?string $coverageEffectiveLabel = null,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Enrollment submission received',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.enrollment-submitted',
        );
    }
}
