<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountCredentials extends Notification
{
    public function __construct(
        public string $temporaryPassword,
        public string $accountLabel,
        public ?string $detail = null,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => __('Your :app account is ready', ['app' => config('app.name')]),
            'body' => __('Sign in with the email and temporary password we sent to :email.', [
                'email' => $notifiable->email ?? '',
            ]),
            'url' => route('login'),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Your :app sign-in details', ['app' => config('app.name')]))
            ->markdown('mail.account.credentials', [
                'user' => $notifiable,
                'temporaryPassword' => $this->temporaryPassword,
                'accountLabel' => $this->accountLabel,
                'detail' => $this->detail,
                'loginUrl' => route('login'),
            ]);
    }
}
