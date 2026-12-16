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
        return ['database', 'mail'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => __('Schedule exception needs review'),
            'body' => __('An approved schedule exception no longer matches the official class routine after a re-upload.'),
            'url' => route('student.applications', absolute: false),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Schedule exception needs review'))
            ->greeting(__('Hello'))
            ->line(__('An approved schedule exception no longer matches the official class routine after a re-upload. Career Office will review it.'));
    }
}
