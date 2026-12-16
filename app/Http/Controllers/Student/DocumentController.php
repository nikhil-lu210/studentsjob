<?php

namespace App\Http\Controllers\Student;

use App\Enums\Role;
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
        if ($request->user()?->hasRole(Role::Employer->value) && in_array($kind, ['passport', 'residence'], true)) {
            abort(403);
        }

        Gate::authorize('viewStudentDocument', [$studentProfile, $kind]);

        return $this->streamDocument($request, $studentProfile, $kind);
    }

    protected function streamDocument(Request $request, StudentProfile $studentProfile, string $kind): StreamedResponse
    {
        $path = $studentProfile->documentPath($kind);

        $disk = (string) config('student_documents.storage_disk', 'private');

        if ($path === null || ! Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        $user = $request->user();
        if ($user !== null) {
            $this->documentAccessLogger->logDownload($user, $studentProfile, $kind, $request);
        }

        $extension = pathinfo($path, PATHINFO_EXTENSION) ?: 'pdf';

        return Storage::disk($disk)->download($path, $kind.'.'.$extension);
    }
}
