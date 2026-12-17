<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestMail extends Command
{
    protected $signature = 'mail:test {email}';

    protected $description = 'Send a test email using the configured SMTP settings';

    public function handle(): int
    {
        $recipient = $this->argument('email');

        try {
            Mail::raw(
                'Congratulations! Your MGB Online Application Portal email configuration is working correctly.',
                function ($message) use ($recipient) {
                    $message->to($recipient)
                        ->subject('MGB Online Application Portal - Email Test');
                }
            );

            $this->info('Test email sent successfully!');
            $this->info('Recipient: ' . $recipient);

            return self::SUCCESS;

        } catch (\Throwable $exception) {
            $this->error('Failed to send test email.');
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
