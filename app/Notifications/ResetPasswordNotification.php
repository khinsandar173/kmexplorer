<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public string $token) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject(__('pages.password.mail_subject'))
            ->line(__('pages.password.mail_intro'))
            ->action(__('pages.password.mail_action'), $url)
            ->line(__('pages.password.mail_expire', [
                'count' => (int) config('auth.passwords.users.expire'),
            ]))
            ->line(__('pages.password.mail_ignore'));
    }
}
