<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'nomor_sp')) {
                $table->string('nomor_sp', 100)->nullable()->after('reference_code')->index();
            }
        });

        // Backfill existing seeded checklist docs for the initial LSP SP
        DB::table('documents')
            ->whereNull('nomor_sp')
            ->whereIn('reference_code', ['RCV-2026-0024', 'REQ-2026-0038', 'ISS-2026-0031'])
            ->update(['nomor_sp' => 'EP-01KHAHWBYSMGB6ZNNQAJN3NY4Z']);
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'nomor_sp')) {
                $table->dropIndex(['nomor_sp']);
                $table->dropColumn('nomor_sp');
            }
        });
    }
};
