<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use App\Services\Student\DocumentAccessLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function __construct(
        private readonly DocumentAccessLogger $documentAccessLogger,
    ) {}

    public function download(Request $request, StudentProfile $studentProfile, string $kind): StreamedResponse
    {
        Gate::authorize('viewOwnDocument', [$studentProfile, $kind]);

        return $this->streamDocument($request, $studentProfile, $kind);
    }

    public function staffDownload(Request $request, StudentProfile $studentProfile, string $kind): StreamedResponse
    {
        Gate::authorize('viewStudentDocument', [$studentProfile, $kind]);

        return $this->streamDocument($request, $studentProfile, $kind);
    }

    protected function streamDocument(Request $request, StudentProfile $studentProfile, string $kind): StreamedResponse
    {
        $path = match ($kind) {
            'passport' => $studentProfile->passport_document_path,
            'residence' => $studentProfile->residence_document_path,
            default => null,
        };

        $disk = (string) config('student_documents.storage_disk', 'private');

        if ($path === null || ! Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        $user = $request->user();
        if ($user !== null) {
            $this->documentAccessLogger->logDownload($user, $studentProfile, $kind, $request);
        }

        return Storage::disk($disk)->download($path, $kind.'-document.pdf');
    }
}
