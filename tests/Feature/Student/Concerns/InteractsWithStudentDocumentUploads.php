<?php

namespace Tests\Feature\Student\Concerns;

use Illuminate\Http\UploadedFile;
use Livewire\Features\SupportTesting\Testable;

trait InteractsWithStudentDocumentUploads
{
    protected function validStudentDocumentUpload(string $clientName = 'document.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $clientName,
            "%PDF-1.4\n".$clientName,
        );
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
