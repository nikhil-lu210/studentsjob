<?php

namespace App\Support\Notifications;

use App\Models\MailSetting;
use App\Models\User;
use Illuminate\Notifications\Notification as BaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Throwable;

class PortalNotifier
{
    public function send(mixed $notifiables, BaseNotification $notification): void
    {
        $recipients = $this->recipients($notifiables);

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::sendNow($recipients, $notification, ['database']);

        if (! method_exists($notification, 'toMail')) {
            return;
        }

        $settings = MailSetting::current();
        $actor = Auth::user();

        if ($settings !== null && ! $settings->allowsSend($actor)) {
            return;
        }

        $mailRecipients = $settings === null
            ? $recipients
            : $recipients->filter(fn (User $user): bool => $settings->allowsReceive($user))->values();

        if ($mailRecipients->isEmpty()) {
            return;
        }

        try {
            $settings?->applyToConfig();
            config(['mail.mailers.smtp.timeout' => 3]);
            Notification::sendNow($mailRecipients, $notification, ['mail']);
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * @return Collection<int, User>
     */
    protected function recipients(mixed $notifiables): Collection
    {
        $items = $notifiables instanceof Collection ? $notifiables : collect([$notifiables]);

        return $items
            ->flatten()
            ->filter(fn ($user): bool => $user instanceof User)
            ->unique(fn (User $user): int => (int) $user->id)
            ->values();
    }
}
