<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->string('lifecycle_status')->default('published')->after('employer_id');
            $table->json('work_days')->nullable()->after('scheduled_hours_per_week');
            $table->string('work_starts_at', 5)->nullable()->after('work_days');
            $table->string('work_ends_at', 5)->nullable()->after('work_starts_at');

            $table->foreign('employer_id')
                ->references('id')
                ->on('employers')
                ->nullOnDelete();

            $table->index('lifecycle_status');
        });

        DB::table('job_listings')->whereNull('lifecycle_status')->update([
            'lifecycle_status' => 'published',
        ]);
    }

    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropForeign(['employer_id']);
            $table->dropIndex(['lifecycle_status']);
            $table->dropColumn([
                'lifecycle_status',
                'work_days',
                'work_starts_at',
                'work_ends_at',
            ]);
        });
    }
};
