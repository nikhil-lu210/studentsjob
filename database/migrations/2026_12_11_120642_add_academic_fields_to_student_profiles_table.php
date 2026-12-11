<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->foreignId('degree_type_id')->nullable()->after('institution_id')->constrained('degree_types')->nullOnDelete();
            $table->foreignId('program_id')->nullable()->after('degree_type_id')->constrained('programs')->nullOnDelete();
            $table->foreignId('intake_id')->nullable()->after('program_id')->constrained('intakes')->nullOnDelete();
            $table->unsignedSmallInteger('max_weekly_hours')->default(20)->after('is_first_semester');
        });
    }

    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('degree_type_id');
            $table->dropConstrainedForeignId('program_id');
            $table->dropConstrainedForeignId('intake_id');
            $table->dropColumn('max_weekly_hours');
        });
    }
};
