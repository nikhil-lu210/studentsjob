<?php

namespace Tests\Feature\Student;

use App\Models\StudentProfile;
use App\Models\User;
use App\Services\Identifiers\IdentifierHasher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class IdentifierUniquenessTest extends TestCase
{
    use RefreshDatabase;

    private const UNIQUENESS_MESSAGE = 'These details could not be used. Please contact Career Services.';

    public function test_duplicate_passport_numbers_reject_formatting_variants(): void
    {
        StudentProfile::factory()->for(User::factory())->create([
            'passport_no' => 'AB 123',
        ]);

        $this->expectException(ValidationException::class);

        try {
            StudentProfile::factory()->for(User::factory())->create([
                'passport_no' => 'ab-123',
            ]);
        } catch (ValidationException $exception) {
            $this->assertSame(
                [self::UNIQUENESS_MESSAGE],
                $exception->errors()['passport_no'] ?? null,
            );

            throw $exception;
        }
    }

    public function test_duplicate_residence_document_numbers_use_normalized_hash(): void
    {
        StudentProfile::factory()->for(User::factory())->create([
            'residence_doc_no' => 'EU.99 001',
        ]);

        $this->expectException(ValidationException::class);

        try {
            StudentProfile::factory()->for(User::factory())->create([
                'residence_doc_no' => 'eu99001',
            ]);
        } catch (ValidationException $exception) {
            $this->assertSame(
                [self::UNIQUENESS_MESSAGE],
                $exception->errors()['residence_doc_no'] ?? null,
            );

            throw $exception;
        }
    }

    public function test_setting_identifier_stores_normalized_encrypted_value_and_hash(): void
    {
        $hasher = app(IdentifierHasher::class);

        $profile = StudentProfile::factory()->for(User::factory())->create([
            'passport_no' => 'ab.1 23',
        ]);

        $profile->refresh();

        $this->assertSame('AB123', $profile->passport_no);
        $this->assertSame($hasher->hash('AB123'), $profile->passport_no_hash);
    }

    public function test_same_profile_can_keep_its_own_identifier_on_update(): void
    {
        $profile = StudentProfile::factory()->for(User::factory())->create([
            'passport_no' => 'XY 9',
        ]);

        $profile->update([
            'passport_no' => 'xy-9',
        ]);

        $profile->refresh();

        $this->assertSame('XY9', $profile->passport_no);
    }
}
