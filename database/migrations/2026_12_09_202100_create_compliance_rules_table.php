<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compliance_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compliance_rule_set_id')->constrained('compliance_rule_sets')->cascadeOnDelete();
            $table->string('check_key');
            $table->string('student_status')->nullable();
            $table->string('period_kind')->nullable();
            $table->foreignId('sector_id')->nullable()->constrained('sectors')->nullOnDelete();
            $table->json('config')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->string('unverified_label')->nullable();
            $table->timestamps();

            $table->index(['compliance_rule_set_id', 'check_key']);
            $table->index('is_verified');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compliance_rules');
    }
};
