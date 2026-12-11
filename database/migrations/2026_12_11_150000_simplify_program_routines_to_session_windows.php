<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_semester_routines', function (Blueprint $table) {
            // MySQL may use the unique composite as the supporting index for program_id FK.
            $table->index('program_id', 'program_semester_routines_program_id_index');
        });

        Schema::table('program_semester_routines', function (Blueprint $table) {
            $table->dropUnique('program_semester_routines_occurrence_unique');
        });

        $duplicates = DB::table('program_semester_routines')
            ->select('program_id', 'window_starts_on', 'window_ends_on', DB::raw('MIN(id) as keep_id'))
            ->groupBy('program_id', 'window_starts_on', 'window_ends_on')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $group) {
            DB::table('program_semester_routines')
                ->where('program_id', $group->program_id)
                ->where('window_starts_on', $group->window_starts_on)
                ->where('window_ends_on', $group->window_ends_on)
                ->where('id', '!=', $group->keep_id)
                ->delete();
        }

        DB::table('program_semester_routines')->update(['semester_number' => 0]);

        Schema::table('program_semester_routines', function (Blueprint $table) {
            $table->unique(
                ['program_id', 'window_starts_on', 'window_ends_on'],
                'program_semester_routines_session_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('program_semester_routines', function (Blueprint $table) {
            $table->dropUnique('program_semester_routines_session_unique');
            $table->unique(
                ['program_id', 'semester_number', 'window_starts_on', 'window_ends_on'],
                'program_semester_routines_occurrence_unique'
            );
            $table->dropIndex('program_semester_routines_program_id_index');
        });
    }
};
