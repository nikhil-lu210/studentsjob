<?php

namespace App\Notifications\Academic;

use App\Models\ScheduleException;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ScheduleExceptionNeedsReviewNotification extends Notification
{
    public function __construct(
        public ScheduleException $exception,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Schedule exception needs review'))
            ->greeting(__('Hello'))
            ->line(__('An approved schedule exception no longer matches the official class routine after a re-upload. Career Office will review it.'));
    }
}
