<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->unsignedInteger('planned_qty')->default(0);
            $table->unsignedInteger('used_qty')->default(0);
            $table->unsignedInteger('sisa_baik')->default(0);
            $table->unsignedInteger('sisa_rusak')->default(0);
            $table->unsignedInteger('sisa_usang')->default(0);
            $table->string('ket')->nullable();
            $table->date('recorded_at')->nullable();
            $table->string('kajur_name')->nullable();
            $table->string('bmn_operator_name')->nullable();
            $table->timestamps();
            $table->unique(['activity_id', 'item_id']);
        });

        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('nomor_sp', 100)->nullable();
            $table->date('order_date')->nullable();
            $table->date('receipt_date');
            $table->string('pekerjaan')->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('bagian')->nullable();
            $table->string('receiver_name')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('draft');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receipt_id')->constrained('receipts')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->unsignedInteger('qty');
            $table->decimal('price', 15, 2)->nullable();
            $table->string('condition', 60)->default('Baik');
            $table->timestamps();
        });

        Schema::create('material_requests', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->date('request_date');
            $table->string('jenis', 30)->default('pelatihan');
            $table->foreignId('activity_id')->nullable()->constrained('activities')->nullOnDelete();
            $table->string('nomor_sp', 100)->nullable();
            $table->string('requester_name');
            $table->string('bagian', 100);
            $table->text('keperluan');
            $table->string('status', 30)->default('diajukan');
            $table->text('cancel_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('material_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_request_id')->constrained('material_requests')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->unsignedInteger('requested_qty');
            $table->unsignedInteger('fulfilled_qty')->default(0);
            $table->string('ket')->nullable();
            $table->timestamps();
        });

        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->date('issue_date');
            $table->foreignId('material_request_id')->nullable()->constrained('material_requests')->nullOnDelete();
            $table->foreignId('activity_id')->nullable()->constrained('activities')->nullOnDelete();
            $table->string('nomor_sp', 100)->nullable();
            $table->string('bagian', 100)->nullable();
            $table->string('pihak_pertama_nama');
            $table->string('pihak_pertama_nip', 50)->nullable();
            $table->string('pihak_pertama_jabatan')->nullable();
            $table->string('pihak_kedua_nama');
            $table->string('pihak_kedua_nip', 50)->nullable();
            $table->string('pihak_kedua_jabatan')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('diposting');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('issue_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('issue_id')->constrained('issues')->cascadeOnDelete();
            $table->foreignId('material_request_item_id')->nullable()->constrained('material_request_items')->nullOnDelete();
            $table->foreignId('item_id')->constrained('items');
            $table->unsignedInteger('qty');
            $table->string('ket')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('location_id')->constrained('locations')->cascadeOnDelete();
            $table->integer('qty')->default(0);
            $table->unsignedInteger('total_in')->default(0);
            $table->unsignedInteger('total_out')->default(0);
            $table->timestamps();
            $table->unique(['item_id', 'location_id']);
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->date('movement_date');
            $table->string('reference_code', 60);
            $table->string('movement_type', 40);
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('location_id')->constrained('locations');
            $table->unsignedInteger('qty_in')->default(0);
            $table->unsignedInteger('qty_out')->default(0);
            $table->integer('balance_after')->default(0);
            $table->string('description');
            $table->string('actor_name');
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('doc_type');
            $table->string('process_type', 40);
            $table->string('process_label');
            $table->string('title');
            $table->string('reference_code', 60)->nullable();
            $table->string('status', 30)->default('belum_tersedia');
            $table->string('file_name')->nullable();
            $table->string('file_path')->nullable();
            $table->string('uploaded_by')->nullable();
            $table->date('uploaded_at')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('user_name');
            $table->string('module', 80);
            $table->string('action', 80);
            $table->text('description');
            $table->json('before_data')->nullable();
            $table->json('after_data')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('module_key', 80)->unique();
            $table->string('module_label');
            $table->boolean('super_admin')->default(true);
            $table->boolean('admin_gudang')->default(true);
            $table->boolean('panitia')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stock_balances');
        Schema::dropIfExists('issue_items');
        Schema::dropIfExists('issues');
        Schema::dropIfExists('material_request_items');
        Schema::dropIfExists('material_requests');
        Schema::dropIfExists('receipt_items');
        Schema::dropIfExists('receipts');
        Schema::dropIfExists('activity_materials');
    }
};
