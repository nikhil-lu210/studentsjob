<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_preferred_sectors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sector_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['student_profile_id', 'sector_id']);
        });

        Schema::create('student_preferred_employment_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained()->cascadeOnDelete();
            $table->string('employment_type', 32);
            $table->timestamps();

            $table->unique(['student_profile_id', 'employment_type'], 'student_preferred_employment_types_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_preferred_employment_types');
        Schema::dropIfExists('student_preferred_sectors');
    }
};
