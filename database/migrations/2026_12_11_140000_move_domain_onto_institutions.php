<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->string('domain')->nullable()->after('slug');
        });

        if (Schema::hasTable('institution_email_domains')) {
            $rows = DB::table('institution_email_domains')
                ->orderByDesc('is_active')
                ->orderBy('id')
                ->get();

            $seen = [];

            foreach ($rows as $row) {
                if (isset($seen[$row->institution_id])) {
                    continue;
                }

                $seen[$row->institution_id] = true;

                DB::table('institutions')->where('id', $row->institution_id)->update([
                    'domain' => $row->domain,
                ]);
            }

            Schema::dropIfExists('institution_email_domains');
        }

        Schema::table('institutions', function (Blueprint $table) {
            $table->unique('domain');
        });
    }

    public function down(): void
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

        $institutions = DB::table('institutions')->whereNotNull('domain')->get();

        foreach ($institutions as $institution) {
            DB::table('institution_email_domains')->insert([
                'institution_id' => $institution->id,
                'domain' => $institution->domain,
                'is_active' => (bool) $institution->is_active,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('institutions', function (Blueprint $table) {
            $table->dropUnique(['domain']);
            $table->dropColumn('domain');
        });
    }
};
