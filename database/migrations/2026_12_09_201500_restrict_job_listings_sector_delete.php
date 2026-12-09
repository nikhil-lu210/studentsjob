<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropForeign(['sector_id']);
        });

        Schema::table('job_listings', function (Blueprint $table) {
            $table->foreign('sector_id')
                ->references('id')
                ->on('sectors')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropForeign(['sector_id']);
        });

        Schema::table('job_listings', function (Blueprint $table) {
            $table->foreign('sector_id')
                ->references('id')
                ->on('sectors')
                ->cascadeOnDelete();
        });
    }
};
