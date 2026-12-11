<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('start_month');
            $table->unsignedTinyInteger('end_month');
            $table->unsignedTinyInteger('break_start_month')->nullable();
            $table->unsignedTinyInteger('break_end_month')->nullable();
            $table->boolean('is_teaching')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['institution_id', 'name']);
        });

        Schema::create('institution_class_routines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->foreignId('academic_session_id')->constrained('academic_sessions')->cascadeOnDelete();
            $table->unsignedSmallInteger('session_year');
            $table->date('window_starts_on');
            $table->date('window_ends_on');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('original_filename')->nullable();
            $table->string('checksum', 64)->nullable();
            $table->timestamp('uploaded_at');
            $table->timestamps();

            $table->unique(
                ['institution_id', 'academic_session_id', 'session_year'],
                'institution_class_routines_session_year_unique'
            );
        });

        Schema::create('institution_routine_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_class_routine_id')
                ->constrained('institution_class_routines')
                ->cascadeOnDelete();
            $table->string('day', 3);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('course_code')->nullable();
            $table->string('course_title')->nullable();
            $table->string('location')->nullable();
            $table->timestamps();

            $table->index(['institution_class_routine_id', 'day'], 'institution_routine_slots_day_index');
        });

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->foreignId('academic_session_id')
                ->nullable()
                ->after('start_year')
                ->constrained('academic_sessions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('academic_session_id');
        });

        Schema::dropIfExists('institution_routine_slots');
        Schema::dropIfExists('institution_class_routines');
        Schema::dropIfExists('academic_sessions');
    }
};
