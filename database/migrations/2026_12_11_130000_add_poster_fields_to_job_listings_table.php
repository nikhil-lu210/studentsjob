<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->after('employer_id')->constrained('users')->nullOnDelete();
            $table->foreignId('posted_by_institution_id')->nullable()->after('created_by')->constrained('institutions')->nullOnDelete();
            $table->index('posted_by_institution_id');
        });
    }

    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('posted_by_institution_id');
            $table->dropConstrainedForeignId('created_by');
        });
    }
};
