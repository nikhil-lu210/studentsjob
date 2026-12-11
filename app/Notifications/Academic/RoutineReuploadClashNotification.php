<?php

namespace App\Notifications\Academic;

use App\Models\IntakeSemester;
use App\Models\JobApplication;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RoutineReuploadClashNotification extends Notification
{
    public function __construct(
        public JobApplication $application,
        public IntakeSemester|string $semester,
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
        $title = $this->application->jobListing?->title ?? __('a job');
        $label = $this->semester instanceof IntakeSemester
            ? $this->semester->label
            : $this->semester;

        return (new MailMessage)
            ->subject(__('Class routine update may affect a job'))
            ->greeting(__('Hello'))
            ->line(__('A class routine was re-uploaded for :semester.', [
                'semester' => $label,
            ]))
            ->line(__('An open or accepted application for “:title” may now clash with the new timetable. Please review.', [
                'title' => $title,
            ]));
    }
}
