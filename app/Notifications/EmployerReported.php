<?php

namespace App\Notifications;

use App\Models\Employer;
use App\Models\Institution;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmployerReported extends Notification
{
    public function __construct(
        public Employer $employer,
        public Institution $institution,
        public string $reason,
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
            'title' => __('Employer reported'),
            'body' => __(':institution reported :company. :reason', [
                'institution' => $this->institution->name,
                'company' => $this->employer->company_name,
                'reason' => $this->reason,
            ]),
            'employer_id' => $this->employer->id,
            'url' => route('admin.employers', ['filter' => 'all'], false),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $data = $this->toArray($notifiable);

        return (new MailMessage)
            ->subject($data['title'].' — '.$this->employer->company_name)
            ->greeting(__('Hello'))
            ->line($data['body'])
            ->line(__('Only a Super Admin can suspend this employer.'))
            ->action(__('Review employers'), url($data['url']));
    }
}
