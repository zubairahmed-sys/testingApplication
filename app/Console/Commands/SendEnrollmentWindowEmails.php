<?php

namespace App\Console\Commands;

use App\Services\EnrollmentNotificationDispatcher;
use Illuminate\Console\Command;

class SendEnrollmentWindowEmails extends Command
{
    protected $signature = 'enrollment:send-window-emails';

    protected $description = 'Send open-enrollment welcome and reminder emails based on client enrollment dates';

    public function handle(EnrollmentNotificationDispatcher $dispatcher): int
    {
        $result = $dispatcher->dispatchWindowEmails();

        $this->info(sprintf(
            'Enrollment emails: %d welcome, %d reminders.',
            $result['welcome_sent'],
            $result['reminders_sent']
        ));

        return self::SUCCESS;
    }
}
