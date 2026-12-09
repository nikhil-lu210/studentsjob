<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institution_email_domains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->string('domain');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('domain');
            $table->unique(['institution_id', 'domain']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_email_domains');
    }
};
