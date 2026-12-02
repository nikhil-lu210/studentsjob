<?php

namespace App\Services\Student;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\Request;

class DocumentAccessLogger
{
    public function logDownload(User $actor, StudentProfile $studentProfile, string $kind, Request $request): void
    {
        activity('student_documents')
            ->causedBy($actor)
            ->performedOn($studentProfile)
            ->event('document_downloaded')
            ->withProperties([
                'student_profile_id' => $studentProfile->id,
                'document_kind' => $kind,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Student identity document downloaded');
    }
}
