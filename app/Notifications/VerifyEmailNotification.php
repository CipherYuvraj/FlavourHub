<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * VerifyEmailNotification
 *
 * Overrides Laravel's default VerifyEmail notification to send
 * a beautifully branded HTML email matching the FlavorHub design system.
 */
class VerifyEmailNotification extends VerifyEmail
{
    /**
     * Build the mail representation of the notification.
     * We override the parent to return our custom Blade view.
     */
    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject('Verify Your FlavorHub Email Address')
            ->view('emails.verify-email', [
                'verificationUrl' => $url,
                'userName'        => $this->notifiable->name,
            ]);
    }
}
