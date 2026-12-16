<?php

namespace App\Services\Student;

use App\Enums\DocumentsStatus;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\PortalNotice;
use App\Support\Notifications\PortalNotifier;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class StudentDocumentReviewer
{
    public function approve(User $reviewer, StudentProfile $profile): void
    {
        $profile->update([
            'documents_status' => DocumentsStatus::Approved,
            'documents_reviewed_at' => now(),
            'documents_reviewed_by' => $reviewer->id,
            'documents_rejection_reason' => null,
        ]);

        activity('student_documents')
            ->causedBy($reviewer)
            ->performedOn($profile)
            ->event('documents_approved')
            ->withProperties([
                'student_profile_id' => $profile->id,
            ])
            ->log('Student identity documents approved');

        $this->notifyApproved($profile);
    }

    public function notifyIfChanged(StudentProfile $profile, ?string $before, ?string $after): void
    {
        if ($before === $after) {
            return;
        }

        if ($after === DocumentsStatus::Approved->value) {
            $this->notifyApproved($profile);

            return;
        }

        if ($after === DocumentsStatus::Rejected->value) {
            $this->notifyRejected($profile);
        }
    }

    protected function notifyApproved(StudentProfile $profile): void
    {
        $profile->loadMissing('user');
        app(PortalNotifier::class)->send($profile->user, new PortalNotice(
            __('Documents approved'),
            __('Your identity documents were approved. You can apply for jobs that match your weekly hours.'),
            route('student.overview', absolute: false),
            __('Open your account'),
        ));
    }

    protected function notifyRejected(StudentProfile $profile): void
    {
        $profile->loadMissing('user');
        $reason = trim((string) $profile->documents_rejection_reason);
        $body = $reason !== ''
            ? __('Your identity documents were not approved. :reason Update them and submit again.', ['reason' => $reason])
            : __('Your identity documents were not approved. Update them and submit again.');

        app(PortalNotifier::class)->send($profile->user, new PortalNotice(
            __('Documents need changes'),
            $body,
            route('student.overview', absolute: false),
            __('Open your account'),
        ));
    }

    public function reject(User $reviewer, StudentProfile $profile, string $reason): void
    {
        $reason = trim($reason);

        $validator = Validator::make(
            ['reason' => $reason],
            ['reason' => ['required', 'string', 'max:2000']],
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $profile->update([
            'documents_status' => DocumentsStatus::Rejected,
            'documents_reviewed_at' => now(),
            'documents_reviewed_by' => $reviewer->id,
            'documents_rejection_reason' => $reason,
        ]);

        activity('student_documents')
            ->causedBy($reviewer)
            ->performedOn($profile)
            ->event('documents_rejected')
            ->withProperties([
                'student_profile_id' => $profile->id,
                'rejection_reason' => $reason,
            ])
            ->log('Student identity documents rejected');

        $this->notifyRejected($profile);
    }
}
