<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semester_routines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intake_semester_id')->unique()->constrained('intake_semesters')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('original_filename')->nullable();
            $table->string('checksum', 64)->nullable();
            $table->timestamp('uploaded_at');
            $table->timestamps();
        });

        Schema::create('routine_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semester_routine_id')->constrained('semester_routines')->cascadeOnDelete();
            $table->string('day', 3);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('course_code')->nullable();
            $table->string('course_title')->nullable();
            $table->string('location')->nullable();
            $table->timestamps();

            $table->index(['semester_routine_id', 'day']);
        });

        Schema::create('schedule_exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('intake_semester_id')->constrained('intake_semesters')->cascadeOnDelete();
            $table->string('status')->default('pending');
            $table->string('action');
            $table->string('day', 3)->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('course_title')->nullable();
            $table->text('reason')->nullable();
            $table->text('staff_note')->nullable();
            $table->boolean('needs_review')->default(false);
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_exceptions');
        Schema::dropIfExists('routine_slots');
        Schema::dropIfExists('semester_routines');
    }
};
