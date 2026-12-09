<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('role_permissions')
            ->where('module_key', 'training_materials')
            ->update([
                'module_label' => 'Atur Rencana Bahan (Form 1) & Sisa Bahan (Form 4)',
                'panitia' => true,
            ]);
    }

    public function down(): void
    {
        DB::table('role_permissions')
            ->where('module_key', 'training_materials')
            ->update(['panitia' => false]);
    }
};
