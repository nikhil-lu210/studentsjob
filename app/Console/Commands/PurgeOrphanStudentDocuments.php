<?php

namespace App\Console\Commands;

use App\Models\StudentProfile;
use App\Services\Student\StudentDocumentStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class PurgeOrphanStudentDocuments extends Command
{
    protected $signature = 'student:purge-orphan-documents';

    protected $description = 'Find and remove student document files on the private disk with no matching profile record';

    public function handle(StudentDocumentStorage $documentStorage): int
    {
        $disk = Storage::disk($documentStorage->disk());
        $prefix = 'student-documents';

        if (! $disk->exists($prefix)) {
            $this->info('No student-documents directory on disk.');

            return self::SUCCESS;
        }

        $onDisk = collect($disk->allFiles($prefix));
        $referenced = $this->referencedDocumentPaths();

        $orphans = $onDisk->diff($referenced)->values();

        if ($orphans->isEmpty()) {
            $this->info('No orphan student document files found.');

            return self::SUCCESS;
        }

        foreach ($orphans as $path) {
            $disk->delete($path);
            $this->line('Removed orphan: '.$path);
        }

        $this->info('Removed '.$orphans->count().' orphan file(s).');

        return self::SUCCESS;
    }

    /**
     * @return Collection<int, string>
     */
    protected function referencedDocumentPaths(): Collection
    {
        return StudentProfile::query()
            ->get(['passport_document_path', 'residence_document_path'])
            ->flatMap(fn (StudentProfile $profile) => [
                $profile->passport_document_path,
                $profile->residence_document_path,
            ])
            ->filter(fn (?string $path) => $path !== null && $path !== '')
            ->unique()
            ->values();
    }
}
