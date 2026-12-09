<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_timetables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('academic_term_id')->constrained('academic_terms')->cascadeOnDelete();
            $table->unsignedTinyInteger('outside_hours_per_week')->default(0);
            $table->timestamps();

            $table->unique(['student_profile_id', 'academic_term_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_timetables');
    }
};
