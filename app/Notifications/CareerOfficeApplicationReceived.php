<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CareerOfficeApplicationReceived extends Notification
{
    public function __construct(public JobApplication $application) {}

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
        $application = $this->application->loadMissing(['studentProfile.user', 'jobListing']);
        $student = $application->studentProfile?->user?->name ?? __('A student');
        $job = $application->jobListing?->title ?? __('a role');

        return [
            'title' => __('New application'),
            'body' => __(':student applied for :job.', ['student' => $student, 'job' => $job]),
            'application_id' => $application->id,
            'url' => route('institute.applications', ['application' => $application->id], false),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $data = $this->toArray($notifiable);

        return (new MailMessage)
            ->subject($data['title'].' — '.$this->application->jobListing?->title)
            ->greeting(__('Hello'))
            ->line($data['body'])
            ->line(__('Applied at :when.', [
                'when' => $this->application->created_at?->timezone(config('app.business_timezone'))->format('d M Y, H:i') ?? __('just now'),
            ]))
            ->action(__('Review the application'), url($data['url']));
    }
}
