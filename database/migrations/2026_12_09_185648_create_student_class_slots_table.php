<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_class_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_timetable_id')->constrained('student_timetables')->cascadeOnDelete();
            $table->string('day', 3);
            $table->string('starts_at', 5);
            $table->string('ends_at', 5);
            $table->string('label')->nullable();
            $table->timestamps();

            $table->index(['student_timetable_id', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_class_slots');
    }
};
