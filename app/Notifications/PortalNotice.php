<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PortalNotice extends Notification
{
    public function __construct(
        public string $title,
        public string $body,
        public string $url,
        public string $action = '',
    ) {
        if ($this->action === '') {
            $this->action = __('Open');
        }
    }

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
            'title' => $this->title,
            'body' => $this->body,
            'url' => $this->url,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->title)
            ->greeting(__('Hello :name', ['name' => $notifiable->name ?? '']))
            ->line($this->body)
            ->action($this->action, url($this->url));
    }
}
