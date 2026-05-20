<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * ResetPasswordNotification
 *
 * Overrides Laravel's default ResetPassword notification to send
 * a beautifully branded HTML email matching FlavorHub's design system.
 */
class ResetPasswordNotification extends ResetPassword
{
    /**
     * Build the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('Reset Your FlavorHub Password')
            ->view('emails.reset-password', [
                'resetUrl'       => $url,
                'expireMinutes'  => config('auth.passwords.'.config('auth.defaults.passwords').'.expire'),
                'userName'       => $notifiable->name,
            ]);
    }
}
