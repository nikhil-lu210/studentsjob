<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institution_routine_slots', function (Blueprint $table) {
            $table->foreignId('degree_type_id')
                ->nullable()
                ->after('institution_class_routine_id')
                ->constrained('degree_types')
                ->nullOnDelete();
            $table->foreignId('program_id')
                ->nullable()
                ->after('degree_type_id')
                ->constrained('programs')
                ->nullOnDelete();
            $table->unsignedTinyInteger('semester_number')
                ->nullable()
                ->after('program_id');
            $table->string('subject_code')->nullable()->after('end_time');
            $table->string('subject')->nullable()->after('subject_code');
        });

        // Preserve any legacy display values, then drop old columns.
        if (Schema::hasColumn('institution_routine_slots', 'course_code')) {
            \Illuminate\Support\Facades\DB::statement(
                'UPDATE institution_routine_slots SET subject_code = course_code WHERE subject_code IS NULL'
            );
            \Illuminate\Support\Facades\DB::statement(
                'UPDATE institution_routine_slots SET subject = course_title WHERE subject IS NULL'
            );

            Schema::table('institution_routine_slots', function (Blueprint $table) {
                $table->dropColumn(['course_code', 'course_title']);
            });
        }

        Schema::table('institution_routine_slots', function (Blueprint $table) {
            $table->index(
                ['institution_class_routine_id', 'program_id', 'semester_number'],
                'institution_routine_slots_program_semester_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('institution_routine_slots', function (Blueprint $table) {
            $table->string('course_code')->nullable()->after('end_time');
            $table->string('course_title')->nullable()->after('course_code');
        });

        \Illuminate\Support\Facades\DB::statement(
            'UPDATE institution_routine_slots SET course_code = subject_code WHERE course_code IS NULL'
        );
        \Illuminate\Support\Facades\DB::statement(
            'UPDATE institution_routine_slots SET course_title = subject WHERE course_title IS NULL'
        );

        Schema::table('institution_routine_slots', function (Blueprint $table) {
            $table->dropIndex('institution_routine_slots_program_semester_index');
            $table->dropConstrainedForeignId('degree_type_id');
            $table->dropConstrainedForeignId('program_id');
            $table->dropColumn(['semester_number', 'subject_code', 'subject']);
        });
    }
};
