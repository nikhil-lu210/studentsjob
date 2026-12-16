<?php

namespace Tests\Feature\Student;

use App\Enums\Role;
use App\Livewire\Student\Onboarding;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\Student\StudentDocumentStorage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class DocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RoleModel::findOrCreate(Role::Student->value);

        config([
            'livewire.temporary_file_upload.disk' => 'private',
            'student_documents.storage_disk' => 'private',
        ]);

        Storage::fake('private');
    }

    protected function studentWithProfile(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::Student->value);
        StudentProfile::factory()->incomplete()->for($user)->create();

        return $user;
    }

    protected function validPdfUpload(string $clientName = 'passport-scan.pdf'): UploadedFile
    {
        $pdf = "%PDF-1.4\n"
            ."1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n"
            ."2 0 obj<< /Type /Pages /Kids [] /Count 0 >>endobj\n"
            ."trailer<< /Root 1 0 R >>\n"
            ."%%EOF\n";

        return UploadedFile::fake()->createWithContent(
            $clientName,
            $pdf,
        );
    }

    public function test_passport_upload_uses_opaque_storage_path(): void
    {
        $user = $this->studentWithProfile();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('passport_document_upload', $this->validPdfUpload('evil;../name.pdf'))
            ->call('saveDraft')
            ->assertHasNoErrors();

        $path = $user->studentProfile->fresh()->passport_document_path;

        $this->assertNotNull($path);
        $this->assertStringStartsWith('student-documents/'.$user->id.'/', $path);
        $this->assertStringNotContainsString('evil', $path);
        $this->assertStringNotContainsString('name.pdf', $path);
        $this->assertMatchesRegularExpression(
            '/student-documents\/\d+\/[0-9a-f\-]{36}\.pdf$/',
            $path,
        );
        Storage::disk('private')->assertExists($path);
    }

    public function test_draft_save_persists_pending_temp_upload(): void
    {
        $user = $this->studentWithProfile();

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('passport_document_upload', $this->validPdfUpload())
            ->call('saveDraft');

        $this->assertNotNull($user->studentProfile->fresh()->passport_document_path);
    }

    public function test_rejects_invalid_mime_type(): void
    {
        $user = $this->studentWithProfile();

        $textFile = UploadedFile::fake()->createWithContent('looks-like.pdf', 'plain text body');

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('passport_document_upload', $textFile)
            ->call('saveDraft')
            ->assertHasErrors(['passport_document_upload']);
    }

    public function test_rejects_script_or_text_renamed_as_pdf(): void
    {
        $user = $this->studentWithProfile();

        $scriptAsPdf = UploadedFile::fake()->createWithContent(
            'passport.pdf',
            "<script>alert('xss')</script>\nnot a real pdf",
        );

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('passport_document_upload', $scriptAsPdf)
            ->call('saveDraft')
            ->assertHasErrors(['passport_document_upload'])
            ->assertSee(__('The file must be a PDF, JPG, or PNG.'), false);

        $this->assertNull($user->studentProfile->fresh()->passport_document_path);
    }

    public function test_mime_detection_falls_back_to_content_when_path_unreadable(): void
    {
        $pdf = "%PDF-1.4\n"
            ."1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n"
            ."2 0 obj<< /Type /Pages /Kids [] /Count 0 >>endobj\n"
            ."trailer<< /Root 1 0 R >>\n"
            ."%%EOF\n";

        $file = \Mockery::mock(TemporaryUploadedFile::class);
        $file->shouldReceive('getRealPath')->andReturn(sys_get_temp_dir().DIRECTORY_SEPARATOR.'missing-livewire-upload-'.uniqid('', true).'.pdf');
        $file->shouldReceive('get')->andReturn($pdf);

        $storage = app(StudentDocumentStorage::class);
        $method = new \ReflectionMethod(StudentDocumentStorage::class, 'detectMimeWithFinfo');
        $method->setAccessible(true);

        $this->assertSame('application/pdf', $method->invoke($storage, $file));
    }

    public function test_replacing_reviewed_document_stores_previous_file_hash(): void
    {
        $user = $this->studentWithProfile();
        $oldContents = '%PDF-1.4 old-reviewed';
        $oldPath = 'student-documents/'.$user->id.'/'.Str::uuid()->toString().'.pdf';

        Storage::disk('private')->put($oldPath, $oldContents);

        $profile = $user->studentProfile;
        $profile->update([
            'passport_document_path' => $oldPath,
            'documents_reviewed_at' => now(),
        ]);

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('passport_document_path', $oldPath)
            ->set('passport_document_upload', $this->validPdfUpload())
            ->call('saveDraft')
            ->assertHasNoErrors();

        $profile = $profile->fresh();

        $this->assertSame(hash('sha256', $oldContents), $profile->documents_last_reviewed_file_hash);
        $this->assertNotSame($oldPath, $profile->passport_document_path);
        Storage::disk('private')->assertMissing($oldPath);
    }

    public function test_rejects_file_larger_than_five_megabytes(): void
    {
        $user = $this->studentWithProfile();
        $padding = StudentDocumentStorage::MAX_BYTES - strlen("%PDF-1.4\n") + 1;
        $tooLarge = UploadedFile::fake()->createWithContent(
            'oversize.pdf',
            "%PDF-1.4\n".str_repeat('x', $padding),
        );

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('passport_document_upload', $tooLarge)
            ->call('saveDraft')
            ->assertHasErrors(['passport_document_upload']);
    }

    public function test_storage_rejects_foreign_document_path_for_user(): void
    {
        $user = $this->studentWithProfile();
        $storage = app(StudentDocumentStorage::class);
        $ownedPath = 'student-documents/'.$user->id.'/a0eebc99-9c0b-4ef8-bb6d-6bb9bd380a11.pdf';

        $this->assertSame($ownedPath, $storage->resolveExistingPath($user->id, 'student-documents/99999/evil.pdf', $ownedPath));
        $this->assertNull($storage->resolveExistingPath($user->id, 'student-documents/99999/evil.pdf', null));
    }

    public function test_upload_rate_limit_uses_caller_error_key(): void
    {
        $user = $this->studentWithProfile();
        $key = 'student-document-upload|'.$user->id;

        for ($i = 0; $i < 10; $i++) {
            RateLimiter::hit($key, 60);
        }

        Livewire::actingAs($user)
            ->test(Onboarding::class)
            ->set('residence_document_upload', $this->validPdfUpload())
            ->call('saveDraft')
            ->assertHasErrors(['residence_document_upload']);
    }
}
