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
    }

    public function down(): void
    {
        Schema::dropIfExists('intake_semesters');
        Schema::dropIfExists('intakes');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('degree_types');
    }
};
