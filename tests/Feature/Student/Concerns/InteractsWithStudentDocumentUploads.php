<?php

namespace Tests\Feature\Student\Concerns;

use Illuminate\Http\UploadedFile;
use Livewire\Features\SupportTesting\Testable;

trait InteractsWithStudentDocumentUploads
{
    protected function validStudentDocumentUpload(string $clientName = 'document.pdf'): UploadedFile
    {
        // Minimal PDF body that finfo reliably classifies as application/pdf.
        // Tiny "%PDF-1.4\nname" payloads have been observed as text/plain under load.
        $pdf = "%PDF-1.4\n"
            ."1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n"
            ."2 0 obj<< /Type /Pages /Kids [] /Count 0 >>endobj\n"
            ."trailer<< /Root 1 0 R >>\n"
            ."%%EOF\n";

        return UploadedFile::fake()->createWithContent($clientName, $pdf);
    }

    protected function withPassportUpload(Testable $component): Testable
    {
        return $component->set(
            'passport_document_upload',
            $this->validStudentDocumentUpload('passport.pdf'),
        );
    }

    protected function withResidenceUpload(Testable $component): Testable
    {
        return $component->set(
            'residence_document_upload',
            $this->validStudentDocumentUpload('residence.pdf'),
        );
    }

    protected function withRequiredIdentityUploads(Testable $component, bool $includeResidence = true): Testable
    {
        $component = $this->withPassportUpload($component);

        if ($includeResidence) {
            $component = $this->withResidenceUpload($component);
        }

        return $component;
    }
}
