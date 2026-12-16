<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_term_id')->constrained('academic_terms')->cascadeOnDelete();
            $table->string('label');
            $table->string('kind');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->timestamps();

            $table->index(['academic_term_id', 'starts_on', 'ends_on']);
            $table->index('kind');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_periods');
    }
};
