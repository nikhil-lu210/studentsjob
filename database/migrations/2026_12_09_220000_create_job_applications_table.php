<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_listing_id')->constrained()->cascadeOnDelete();
            $table->string('status', 32);
            $table->text('note')->nullable();
            $table->string('rejection_reason', 500)->nullable();
            $table->unsignedTinyInteger('offered_hours_per_week')->nullable();
            $table->date('offer_starts_on')->nullable();
            $table->boolean('internship_awaiting_confirmation')->default(false);
            $table->timestamp('viewed_at')->nullable();
            $table->timestamp('offered_at')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->unique(['student_profile_id', 'job_listing_id'], 'job_applications_student_listing_unique');
            $table->index(['job_listing_id', 'status']);
            $table->index(['student_profile_id', 'status']);
            $table->index(['internship_awaiting_confirmation', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
