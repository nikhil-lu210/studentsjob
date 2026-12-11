<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->unsignedSmallInteger('teaching_semester_count')->default(3)->after('department_label');
        });

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->string('intake_season', 16)->nullable()->after('intake_id');
            $table->unsignedSmallInteger('start_year')->nullable()->after('intake_season');
        });

        Schema::create('program_semester_routines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->unsignedSmallInteger('semester_number');
            $table->date('window_starts_on');
            $table->date('window_ends_on');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('original_filename')->nullable();
            $table->string('checksum', 64)->nullable();
            $table->timestamp('uploaded_at');
            $table->timestamps();

            $table->unique(
                ['program_id', 'semester_number', 'window_starts_on', 'window_ends_on'],
                'program_semester_routines_occurrence_unique'
            );
        });

        Schema::create('program_routine_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_semester_routine_id')
                ->constrained('program_semester_routines')
                ->cascadeOnDelete();
            $table->string('day', 3);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('course_code')->nullable();
            $table->string('course_title')->nullable();
            $table->string('location')->nullable();
            $table->timestamps();

            $table->index(['program_semester_routine_id', 'day'], 'program_routine_slots_routine_day_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_routine_slots');
        Schema::dropIfExists('program_semester_routines');

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn(['intake_season', 'start_year']);
        });

        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn('teaching_semester_count');
        });
    }
};
