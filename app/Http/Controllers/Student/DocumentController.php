<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function download(Request $request, StudentProfile $studentProfile, string $kind): StreamedResponse
    {
        Gate::authorize('viewOwnDocument', [$studentProfile, $kind]);

        $path = match ($kind) {
            'passport' => $studentProfile->passport_document_path,
            'residence' => $studentProfile->residence_document_path,
            default => null,
        };

        if ($path === null || ! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        return Storage::disk('local')->download($path, $kind.'-document.pdf');
    }
}
