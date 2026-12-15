<?php

namespace App\Actions\Employer;

use App\Enums\Role;
use App\Models\Employer;
use App\Models\Institution;
use App\Models\User;
use App\Notifications\EmployerReported;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class ReportEmployer
{
    public function __construct(
        protected PlainTextSanitizer $sanitizer,
    ) {}

    public function handle(Employer $employer, User $actor, string $reason): void
    {
        if (! $actor->hasRole(Role::Institute->value) || $actor->institution_id === null) {
            throw ValidationException::withMessages([
                'employer' => __('Only the Career Office can report an employer.'),
            ]);
        }

        $cleanReason = $this->sanitizer->clean($reason);

        if (mb_strlen($cleanReason) < 5) {
            throw ValidationException::withMessages([
                'reason' => __('A reason of at least 5 characters is required.'),
            ]);
        }

        $institution = Institution::query()->findOrFail($actor->institution_id);

        activity()
            ->performedOn($employer)
            ->causedBy($actor)
            ->withProperties([
                'institution_id' => $institution->id,
                'reason' => $cleanReason,
            ])
            ->log('employer.reported');

        $admins = User::query()->role(Role::Superadmin->value)->get();

        if ($admins->isEmpty()) {
            return;
        }

        $notice = new EmployerReported($employer, $institution, $cleanReason);
        Notification::send($admins, $notice);

        try {
            config(['mail.mailers.smtp.timeout' => 3]);
            Notification::sendNow($admins, $notice, ['mail']);
        } catch (\Throwable $exception) {
            report($exception);
        }
    }
}
