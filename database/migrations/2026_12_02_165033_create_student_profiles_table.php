<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('student_status')->nullable();
            $table->text('passport_no')->nullable();
            $table->string('passport_no_hash', 64)->nullable()->unique();
            $table->text('residence_doc_no')->nullable();
            $table->string('residence_doc_no_hash', 64)->nullable()->unique();
            $table->string('residence_doc_type')->nullable();
            $table->string('student_id')->nullable()->unique();
            $table->text('house_address')->nullable();
            $table->string('passport_document_path')->nullable();
            $table->string('residence_document_path')->nullable();
            $table->string('cv_path')->nullable();
            $table->string('certificate_path')->nullable();
            $table->string('transcript_path')->nullable();
            $table->string('phone')->nullable();
            $table->string('secondary_phone')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('preferred_contact_method')->nullable();
            $table->boolean('has_no_job_experience')->default(false);
            $table->unsignedTinyInteger('onboarding_step')->default(1);
            $table->timestamp('profile_completed_at')->nullable();
            $table->string('documents_status')->nullable();
            $table->timestamp('documents_reviewed_at')->nullable();
            $table->foreignId('documents_reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('documents_last_reviewed_file_hash', 64)->nullable();
            $table->text('documents_rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
