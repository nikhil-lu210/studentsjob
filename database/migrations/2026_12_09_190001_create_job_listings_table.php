<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employer_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('posted_by_institution_id')->nullable()->constrained('institutions')->nullOnDelete();
            $table->string('lifecycle_status')->default('published');
            $table->foreignId('sector_id')->constrained('sectors')->restrictOnDelete();
            $table->string('title');
            $table->string('company_name');
            $table->string('location');
            $table->string('employment_type');
            $table->boolean('sponsorship_offered')->default(false);
            $table->boolean('is_unpaid')->default(false);
            $table->boolean('is_student_eligible')->default(true);
            $table->boolean('is_recommended')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->text('summary');
            $table->text('description');
            $table->json('responsibilities')->nullable();
            $table->json('requirements')->nullable();
            $table->decimal('pay_min', 10, 2)->nullable();
            $table->decimal('pay_max', 10, 2)->nullable();
            $table->char('currency', 3)->default('EUR');
            $table->string('pay_period')->nullable();
            $table->unsignedSmallInteger('scheduled_hours_per_week');
            $table->unsignedSmallInteger('positions_to_fill')->default(1);
            $table->json('work_days')->nullable();
            $table->string('work_starts_at', 5)->nullable();
            $table->string('work_ends_at', 5)->nullable();
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->string('scenario_key')->nullable()->unique();
            $table->timestamps();

            $table->index('lifecycle_status');
            $table->index('posted_by_institution_id');
            $table->index(['is_published', 'published_at']);
            $table->index('sector_id');
            $table->index('employment_type');
            $table->index('sponsorship_offered');
            $table->index('is_recommended');
            $table->index('is_student_eligible');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
