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
        foreach ($this->requiredForAllFields() as $field) {
            if (($field['attribute'] ?? null) === 'passport_no') {
                return (string) ($field['review_label'] ?? $field['label'] ?? 'Passport or national ID');
            }
        }

        return 'Passport or national ID';
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function requiredForAllFields(): array
    {
        $fields = config('student_documents.required_for_all', []);

        return is_array($fields) ? array_values($fields) : [];
    }

    /**
     * @return array<string, string>
     */
    public function identityFieldLabels(): array
    {
        $labels = [];

        foreach ($this->requiredForAllFields() as $field) {
            $attribute = $field['attribute'] ?? null;

            if ($attribute === null) {
                continue;
            }

            $labels[$attribute] = (string) ($field['label'] ?? $attribute);
        }

        return $labels;
    }

    public function residenceUploadLabel(): string
    {
        return (string) config('student_documents.residence_upload_label', 'Residence document path');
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
        ];

        $uploadRule = $requireUploads ? ['required', 'string', 'max:500'] : ['nullable', 'string', 'max:500'];

        foreach ($this->requiredForAllFields() as $field) {
            $attribute = $field['attribute'] ?? null;

            if ($attribute === null) {
                continue;
            }

            $fieldRules = $field['rules'] ?? ['string', 'max:255'];

            if (! empty($field['upload'])) {
                $rules[$attribute] = $requireUploads
                    ? array_merge(['required'], $fieldRules)
                    : array_merge(['nullable'], $fieldRules);

                continue;
            }

            $rules[$attribute] = array_merge(['required'], $fieldRules);
        }

        $residenceNumber = $this->residenceNumberAttribute();
        $residenceUpload = $this->residenceUploadAttribute();

        if ($status === null) {
            if ($residenceNumber !== null) {
                $rules[$residenceNumber] = ['nullable', 'string', 'max:64'];
            }
            if ($residenceUpload !== null) {
                $rules[$residenceUpload] = $uploadRule;
            }

            return $rules;
        }

        if ($this->requiresResidenceDocument($status)) {
            if ($residenceNumber !== null) {
                $rules[$residenceNumber] = ['required', 'string', 'max:64'];
            }
            if ($residenceUpload !== null) {
                $rules[$residenceUpload] = $uploadRule;
            }
        } else {
            if ($residenceNumber !== null) {
                $rules[$residenceNumber] = ['nullable', 'prohibited'];
            }
            if ($residenceUpload !== null) {
                $rules[$residenceUpload] = ['nullable', 'prohibited'];
            }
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
        $items = [];

        foreach ($this->requiredForAllFields() as $field) {
            if (($field['include_in_review'] ?? true) === false) {
                continue;
            }

            $attribute = $field['attribute'] ?? null;

            if ($attribute === null) {
                continue;
            }

            $label = (string) ($field['review_label'] ?? $field['label'] ?? $attribute);
            $value = $profile->getAttribute($attribute);

            if (! empty($field['mask_in_review'])) {
                $value = $value !== null && $value !== '' ? '••••' : null;
            } else {
                $value = $value === null || $value === '' ? null : (string) $value;
            }

            $items[] = [
                'label' => $label,
                'attribute' => $attribute,
                'value' => $value,
            ];
        }

        $status = $profile->student_status;

        if ($status !== null && $this->requiresResidenceDocument($status)) {
            $residence = $this->forStatus($status)['residence_document'];
            $attribute = $residence['number_attribute'] ?? 'residence_doc_no';

            $items[] = [
                'label' => (string) $this->residenceDocumentLabel($status),
                'attribute' => $attribute,
                'value' => $profile->getAttribute($attribute) !== null ? '••••' : null,
            ];
        }

        return $items;
    }

    /**
     * @return list<string>
     */
    protected function commonRequiredAttributes(): array
    {
        $attributes = [];

        foreach ($this->requiredForAllFields() as $field) {
            $attribute = $field['attribute'] ?? null;

            if ($attribute !== null) {
                $attributes[] = $attribute;
            }
        }

        return $attributes;
    }

    protected function residenceNumberAttribute(): ?string
    {
        return $this->residenceFieldKey('number_attribute');
    }

    protected function residenceUploadAttribute(): ?string
    {
        return $this->residenceFieldKey('upload_attribute');
    }

    protected function residenceFieldKey(string $key): ?string
    {
        $statuses = config('student_documents.statuses', []);

        foreach ($statuses as $statusConfig) {
            $residence = $statusConfig['residence_document'] ?? null;

            if (! is_array($residence)) {
                continue;
            }

            $attribute = $residence[$key] ?? null;

            if ($attribute !== null) {
                return $attribute;
            }
        }

        return null;
    }

    protected function attributeIsEmpty(StudentProfile $profile, string $attribute): bool
    {
        $value = $profile->getAttribute($attribute);

        return $value === null || $value === '';
    }
}