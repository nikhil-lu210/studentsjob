<?php

namespace App\Actions\Employer;

use App\Models\Employer;
use App\Models\Institution;
use App\Notifications\EmployerCollaborationNotice;
use Illuminate\Support\Facades\Notification;

class NotifyEmployerOfCollaboration
{
    public function requestSent(Employer $employer, Institution $institution): void
    {
        $this->send(
            $employer,
            __('Collaboration request sent'),
            __('Your collaboration request was sent to :institution.', [
                'institution' => $institution->name,
            ]),
        );
    }

    public function started(Employer $employer, Institution $institution): void
    {
        $this->send(
            $employer,
            __('Collaboration started'),
            __(':institution added you as a partner.', [
                'institution' => $institution->name,
            ]),
        );
    }

    public function accepted(Employer $employer, Institution $institution): void
    {
        $this->send(
            $employer,
            __('Collaboration accepted'),
            __(':institution accepted your collaboration request.', [
                'institution' => $institution->name,
            ]),
        );
    }

    public function declined(Employer $employer, Institution $institution, string $reason): void
    {
        $this->send(
            $employer,
            __('Collaboration declined'),
            __(':institution declined your collaboration request. :reason', [
                'institution' => $institution->name,
                'reason' => $reason,
            ]),
        );
    }

    public function ended(Employer $employer, Institution $institution, string $reason): void
    {
        $this->send(
            $employer,
            __('Collaboration ended'),
            __(':institution ended the collaboration. :reason', [
                'institution' => $institution->name,
                'reason' => $reason,
            ]),
        );
    }

    protected function send(Employer $employer, string $title, string $body): void
    {
        $user = $employer->user;

        if ($user === null) {
            return;
        }

        $notice = new EmployerCollaborationNotice($title, $body);
        Notification::send($user, $notice);

        try {
            config(['mail.mailers.smtp.timeout' => 3]);
            Notification::sendNow($user, $notice, ['mail']);
        } catch (\Throwable $exception) {
            report($exception);
        }
    }
}
