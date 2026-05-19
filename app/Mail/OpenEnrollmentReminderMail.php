<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OpenEnrollmentReminderMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $employeeName,
        public string $employerName,
        public string $enrollmentUrl,
        public int $daysRemaining,
        public string $closesOnLabel,
    ) {
    }

    public function envelope(): Envelope
    {
        $subject = $this->daysRemaining === 0
            ? 'Today is the last day to complete enrollment'
            : sprintf('Reminder: %d day%s left to complete enrollment', $this->daysRemaining, $this->daysRemaining === 1 ? '' : 's');

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.open-enrollment-reminder',
        );
    }
}
