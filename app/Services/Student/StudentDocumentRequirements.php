<?php

namespace App\Services\Student;

use App\Enums\StudentStatus;
use App\Models\StudentProfile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class StudentDocumentRequirements
{
    public function identityDocumentLabel(): string
    {
        return (string) config('student_documents.identity_document.label');
    }

    /**
     * @return array{residence_document: array<string, string>|null}
     */
    public function forStatus(StudentStatus $status): array
    {
        $statuses = config('student_documents.statuses', []);
        $key = $status->value;

        if (! array_key_exists($key, $statuses)) {
            return ['residence_document' => null];
        }

        return $statuses[$key];
    }

    public function requiresResidenceDocument(StudentStatus $status): bool
    {
        return $this->forStatus($status)['residence_document'] !== null;
    }

    public function residenceDocumentType(StudentStatus $status): ?string
    {
        $residence = $this->forStatus($status)['residence_document'];

        if ($residence === null) {
            return null;
        }

        return $residence['type'] ?? null;
    }

    public function residenceDocumentLabel(StudentStatus $status): ?string
    {
        $residence = $this->forStatus($status)['residence_document'];

        if ($residence === null) {
            return null;
        }

        return $residence['label'] ?? null;
    }

    /**
     * @return array<string, list<ValidationRule|string>>
     */
    public function identityValidationRules(?StudentStatus $status, bool $requireUploads = true): array
    {
        $rules = [
            'student_status' => ['required', Rule::enum(StudentStatus::class)],
            'passport_no' => ['required', 'string', 'max:64'],
            'student_id' => ['required', 'string', 'max:64'],
            'house_address' => ['required', 'string', 'max:500'],
        ];

        $uploadRule = $requireUploads ? ['required', 'string', 'max:500'] : ['nullable', 'string', 'max:500'];

        $rules['passport_document_path'] = $uploadRule;

        if ($status === null) {
            $rules['residence_doc_no'] = ['nullable', 'string', 'max:64'];
            $rules['residence_document_path'] = $uploadRule;

            return $rules;
        }

        if ($this->requiresResidenceDocument($status)) {
            $rules['residence_doc_no'] = ['required', 'string', 'max:64'];
            $rules['residence_document_path'] = $uploadRule;
        } else {
            $rules['residence_doc_no'] = ['nullable', 'prohibited'];
            $rules['residence_document_path'] = ['nullable', 'prohibited'];
        }

        return $rules;
    }

    public function profileMeetsIdentityRequirements(StudentProfile $profile): bool
    {
        return $this->missingIdentityAttributes($profile) === [];
    }

    /**
     * @return list<string>
     */
    public function missingIdentityAttributes(StudentProfile $profile): array
    {
        $missing = [];

        if ($profile->student_status === null) {
            $missing[] = 'student_status';
        }

        foreach ($this->commonRequiredAttributes() as $attribute) {
            if ($this->attributeIsEmpty($profile, $attribute)) {
                $missing[] = $attribute;
            }
        }

        $status = $profile->student_status;

        if ($status === null) {
            return $missing;
        }

        if ($this->requiresResidenceDocument($status)) {
            $residence = $this->forStatus($status)['residence_document'];

            foreach (['number_attribute', 'upload_attribute'] as $key) {
                $attribute = $residence[$key] ?? null;

                if ($attribute !== null && $this->attributeIsEmpty($profile, $attribute)) {
                    $missing[] = $attribute;
                }
            }
        }

        return $missing;
    }

    /**
     * @return list<array{label: string, attribute: string, value: ?string}>
     */
    public function reviewSummary(StudentProfile $profile): array
    {
        $items = [
            [
                'label' => $this->identityDocumentLabel(),
                'attribute' => 'passport_no',
                'value' => $profile->passport_no !== null ? '••••' : null,
            ],
            [
                'label' => (string) config('student_documents.student_id.label'),
                'attribute' => 'student_id',
                'value' => $profile->student_id,
            ],
            [
                'label' => (string) config('student_documents.house_address.label'),
                'attribute' => 'house_address',
                'value' => $profile->house_address,
            ],
        ];

        $status = $profile->student_status;

        if ($status !== null && $this->requiresResidenceDocument($status)) {
            $items[] = [
                'label' => (string) $this->residenceDocumentLabel($status),
                'attribute' => 'residence_doc_no',
                'value' => $profile->residence_doc_no !== null ? '••••' : null,
            ];
        }

        return $items;
    }

    /**
     * @return list<string>
     */
    protected function commonRequiredAttributes(): array
    {
        $identity = config('student_documents.identity_document', []);

        return [
            $identity['number_attribute'] ?? 'passport_no',
            $identity['upload_attribute'] ?? 'passport_document_path',
            config('student_documents.student_id.attribute') ?? 'student_id',
            config('student_documents.house_address.attribute') ?? 'house_address',
        ];
    }

    protected function attributeIsEmpty(StudentProfile $profile, string $attribute): bool
    {
        $value = $profile->getAttribute($attribute);

        return $value === null || $value === '';
    }
}
