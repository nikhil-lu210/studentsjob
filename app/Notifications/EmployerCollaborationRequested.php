<?php

namespace App\Notifications;

use App\Models\Employer;
use App\Models\EmployerInstitution;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmployerCollaborationRequested extends Notification
{
    public function __construct(
        public Employer $employer,
        public EmployerInstitution $collaboration,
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
        $employer = $this->employer;
        $user = $employer->user;

        return (new MailMessage)
            ->subject(__('New employer collaboration request'))
            ->greeting(__('Hello'))
            ->line(__('An employer has verified their email and requested to collaborate with your institution.'))
            ->line(__('Company: :name', ['name' => $employer->company_name]))
            ->line(__('Registration ID: :id', ['id' => $employer->registration_id]))
            ->line(__('Contact email: :email', ['email' => $user?->email ?? __('N/A')]))
            ->line(__('Phone: :phone', ['phone' => $employer->phone ?? __('N/A')]))
            ->action(__('Review employer requests'), route('institute.approvals.employers', absolute: true));
    }
}