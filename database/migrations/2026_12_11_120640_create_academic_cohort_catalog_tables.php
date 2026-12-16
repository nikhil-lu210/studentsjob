<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('degree_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['institution_id', 'name']);
        });

        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->foreignId('degree_type_id')->constrained('degree_types')->cascadeOnDelete();
            $table->string('name');
            $table->string('department_label')->nullable();
            $table->unsignedSmallInteger('teaching_semester_count')->default(3);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['degree_type_id', 'name']);
        });

        Schema::create('intakes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->string('label');
            $table->date('starts_on')->nullable();
            $table->boolean('is_open')->default(true);
            $table->timestamps();

            $table->unique(['program_id', 'label']);
        });

        Schema::create('intake_semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intake_id')->constrained('intakes')->cascadeOnDelete();
            $table->string('label');
            $table->string('kind');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['intake_id', 'label']);
            $table->index(['intake_id', 'starts_on', 'ends_on']);
        });

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->foreignId('institution_id')->nullable()->after('user_id')->constrained('institutions')->nullOnDelete();
            $table->foreignId('degree_type_id')->nullable()->after('institution_id')->constrained('degree_types')->nullOnDelete();
            $table->foreignId('program_id')->nullable()->after('degree_type_id')->constrained('programs')->nullOnDelete();
            $table->foreignId('intake_id')->nullable()->after('program_id')->constrained('intakes')->nullOnDelete();
            $table->string('intake_season', 16)->nullable()->after('intake_id');
            $table->unsignedSmallInteger('start_year')->nullable()->after('intake_season');
            $table->boolean('is_first_semester')->default(false)->after('student_status');
            $table->unsignedSmallInteger('max_weekly_hours')->default(20)->after('is_first_semester');
        });
    }

    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('institution_id');
            $table->dropConstrainedForeignId('degree_type_id');
            $table->dropConstrainedForeignId('program_id');
            $table->dropConstrainedForeignId('intake_id');
            $table->dropColumn(['intake_season', 'start_year', 'is_first_semester', 'max_weekly_hours']);
        });

        Schema::dropIfExists('intake_semesters');
        Schema::dropIfExists('intakes');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('degree_types');
    }
};
