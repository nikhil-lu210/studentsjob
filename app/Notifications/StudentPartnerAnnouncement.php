<?php

namespace App\Notifications;

use App\Models\Employer;
use App\Models\Institution;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentPartnerAnnouncement extends Notification
{
    public function __construct(
        public Employer $employer,
        public Institution $institution,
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
            'title' => __(':company is now a partner', ['company' => $this->employer->company_name]),
            'body' => __(':institution is now collaborating with :company.', [
                'institution' => $this->institution->name,
                'company' => $this->employer->company_name,
            ]),
            'url' => route('student.jobs', absolute: false),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $company = $this->employer->company_name;

        return (new MailMessage)
            ->subject(__(':company is now a partner', ['company' => $company]))
            ->greeting(__('Hello :name', ['name' => $notifiable->name]))
            ->line(__(':institution is now collaborating with :company.', [
                'institution' => $this->institution->name,
                'company' => $company,
            ]))
            ->line(__('Their roles can appear on your verified job list. Apply only where the weekly hours fit your allowance.'))
            ->action(__('Browse jobs'), url(route('student.jobs', absolute: false)));
    }
}
