<?php

namespace App\Services\Student;

use App\Models\StudentProfile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class StudentDocumentStorage
{
    public const MAX_BYTES = 5 * 1024 * 1024;

    /** @var list<string> */
    public const ALLOWED_MIMES = [
        'application/pdf',
        'image/jpeg',
        'image/png',
    ];

    public function disk(): string
    {
        return (string) config('student_documents.storage_disk', 'private');
    }

    public function storePassport(
        StudentProfile $profile,
        TemporaryUploadedFile $file,
        ?string $existingPath = null,
    ): string {
        return $this->storeForProfile(
            $profile,
            $file,
            $this->resolveExistingPath($profile->user_id, $existingPath, $profile->passport_document_path),
            'passport_document_upload',
        );
    }

    public function storeResidence(
        StudentProfile $profile,
        TemporaryUploadedFile $file,
        ?string $existingPath = null,
    ): string {
        return $this->storeForProfile(
            $profile,
            $file,
            $this->resolveExistingPath($profile->user_id, $existingPath, $profile->residence_document_path),
            'residence_document_upload',
        );
    }

    public function isValidPathForUser(int $userId, ?string $path): bool
    {
        if ($path === null || $path === '') {
            return false;
        }

        $pattern = '/\Astudent-documents\/'.preg_quote((string) $userId, '/').'\/[0-9a-f\-]{36}\.(pdf|jpg|png)\z/i';

        return (bool) preg_match($pattern, $path);
    }

    public function resolveExistingPath(int $userId, ?string $clientPath, ?string $storedPath): ?string
    {
        if ($this->isValidPathForUser($userId, $clientPath)) {
            return $clientPath;
        }

        if ($this->isValidPathForUser($userId, $storedPath)) {
            return $storedPath;
        }

        return null;
    }

    public function storeForProfile(
        StudentProfile $profile,
        TemporaryUploadedFile $file,
        ?string $existingPath,
        string $errorKey,
    ): string {
        $this->assertUploadRateLimit($profile->user_id, $errorKey);

        $mime = $this->detectMimeWithFinfo($file);

        if ($file->getSize() > self::MAX_BYTES) {
            throw ValidationException::withMessages([
                $errorKey => [__('The file may not be greater than 5MB.')],
            ]);
        }

        if (! in_array($mime, self::ALLOWED_MIMES, true)) {
            throw ValidationException::withMessages([
                $errorKey => [__('The file must be a PDF, JPG, or PNG.')],
            ]);
        }

        $extension = $this->extensionForMime($mime);
        $storedName = Str::uuid()->toString().'.'.$extension;
        $storedPath = 'student-documents/'.$profile->user_id.'/'.$storedName;

        $disk = Storage::disk($this->disk());

        $file->storeAs(
            'student-documents/'.$profile->user_id,
            $storedName,
            ['disk' => $this->disk()],
        );

        if ($existingPath !== null && $existingPath !== '' && $disk->exists($existingPath)) {
            if ($profile->documents_reviewed_at !== null) {
                $profile->documents_last_reviewed_file_hash = hash('sha256', $disk->get($existingPath));
                $profile->save();
            }

            $disk->delete($existingPath);
        }

        return $storedPath;
    }

    protected function detectMimeWithFinfo(TemporaryUploadedFile $file): string
    {
        $path = $file->getRealPath();

        if (! is_readable($path)) {
            return 'application/octet-stream';
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($path);

        return is_string($mime) && $mime !== '' ? $mime : 'application/octet-stream';
    }

    protected function extensionForMime(string $mime): string
    {
        return match ($mime) {
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => 'bin',
        };
    }

    protected function assertUploadRateLimit(int $userId, string $errorKey): void
    {
        $key = 'student-document-upload|'.$userId;

        if (RateLimiter::tooManyAttempts($key, 10)) {
            throw ValidationException::withMessages([
                $errorKey => [__('Too many uploads. Please wait a moment and try again.')],
            ]);
        }

        RateLimiter::hit($key, 60);
    }
}
