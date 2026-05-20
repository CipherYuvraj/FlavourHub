<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;

/**
 * VerifyEmailNotification
 *
 * Sends a branded OTP verification email.
 * Contains:
 *   - A prominent 6-digit OTP code for entering on the website
 *   - A direct "Accept" verify-link button (signed URL)
 *   - A "Not me? Cancel" reject link (signed URL to delete account)
 */
class VerifyEmailNotification extends VerifyEmail
{
    /**
     * The 6-digit OTP code to display in the email.
     */
    public function __construct(protected string $otp) {}

    /**
     * Build the mail message.
     * We override toMail() so we receive $notifiable as a parameter.
     */
    public function toMail($notifiable): MailMessage
    {
        // Signed verification URL (existing Laravel flow — backup option)
        $verificationUrl = $this->verificationUrl($notifiable);

        // Signed "cancel registration" URL — only works for unverified accounts
        $cancelUrl = URL::temporarySignedRoute(
            'registration.cancel',
            now()->addHours(24),
            ['user' => $notifiable->id]
        );

        return (new MailMessage)
            ->subject('Your FlavorHub Verification Code: ' . $this->otp)
            ->view('emails.verify-email', [
                'otp'             => $this->otp,
                'verificationUrl' => $verificationUrl,
                'cancelUrl'       => $cancelUrl,
                'userName'        => $notifiable->name,
                'userEmail'       => $notifiable->email,
            ]);
    }
}
