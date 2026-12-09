<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compliance_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('job_listing_id')->constrained('job_listings')->cascadeOnDelete();
            $table->string('context');
            $table->string('outcome');
            $table->text('reason');
            $table->foreignId('compliance_rule_set_id')->nullable()->constrained('compliance_rule_sets')->nullOnDelete();
            $table->string('rule_set_version')->nullable();
            $table->json('details')->nullable();
            $table->timestamps();

            $table->index(['student_profile_id', 'job_listing_id', 'context'], 'compliance_decisions_lookup_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compliance_decisions');
    }
};
