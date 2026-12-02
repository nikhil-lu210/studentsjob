<?php

namespace App\Services\Student;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentAccountPurger
{
    public function purge(User $user): void
    {
        $profile = $user->studentProfile;

        if ($profile !== null) {
            $this->anonymiseDocumentAccessActivity($profile);
            $profile->delete();
        }

        $this->purgeUserDocumentDirectory($user->id);
    }

    protected function anonymiseDocumentAccessActivity(StudentProfile $profile): void
    {
        DB::table('activity_log')
            ->where('log_name', 'student_documents')
            ->where('subject_type', $profile->getMorphClass())
            ->where('subject_id', $profile->id)
            ->update([
                'subject_type' => null,
                'subject_id' => null,
                'properties' => '{}',
                'description' => 'Anonymised after account deletion',
            ]);
    }

    protected function purgeUserDocumentDirectory(int $userId): void
    {
        $disk = Storage::disk(app(StudentDocumentStorage::class)->disk());
        $directory = 'student-documents/'.$userId;

        if ($disk->exists($directory)) {
            $disk->deleteDirectory($directory);
        }
    }
}
