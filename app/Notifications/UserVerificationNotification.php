<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class UserVerificationNotification extends Notification
{
    public function __construct(private readonly string $otp) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);
        $actionText = __('تأیید و فعال‌سازی حساب کاربری');
        $expires = config('app.verification_expire', 30);

        return (new MailMessage)
            ->subject("کد تأیید ۶ رقمی نپتون: {$this->otp} (فعال‌سازی حساب کاربری)")
            ->action($actionText, $verificationUrl)
            ->view('auth.verify-account', [
                'appName' => __(config('app.name')),
                'appUrl' => config('app.url'),
                'actionUrl' => $verificationUrl,
                'actionText' => $actionText,
                'otp' => $this->otp,
                'expiresInMinutes' => $expires,
            ]);
    }

    private function verificationUrl(object $notifiable): string
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(config('app.verification_expire', 30)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ],
        );
    }
}
