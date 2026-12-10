<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityMaterial;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Document;
use App\Models\Employee;
use App\Models\Issue;
use App\Models\IssueItem;
use App\Models\Item;
use App\Models\Location;
use App\Models\MaterialRequest;
use App\Models\MaterialRequestItem;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\RolePermission;
use App\Models\StockBalance;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Support\ExcelReferenceData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $users = [
            ['username' => 'kabag.umum', 'name' => 'Arne Saputra, S.T., M.M.', 'email' => 'kabag.umum@bbpvp-semarang.id', 'role' => 'super_admin', 'status' => 'aktif'],
            ['username' => 'admin.gudang', 'name' => 'Jumadi', 'email' => 'admin.gudang@bbpvp-semarang.id', 'role' => 'admin_gudang', 'status' => 'aktif'],
            ['username' => 'petugas.gudang', 'name' => 'Wisnu Joko Widodo', 'email' => 'petugas.gudang@bbpvp-semarang.id', 'role' => 'admin_gudang', 'status' => 'aktif'],
            ['username' => 'operator.bmn', 'name' => 'Debi Hartanti, S.Pd.', 'email' => 'operator.bmn@bbpvp-semarang.id', 'role' => 'admin_gudang', 'status' => 'aktif'],
            ['username' => 'pemohon.lsp', 'name' => 'Nur Tri Anggraini, S.Pd.', 'email' => 'pemohon.lsp@bbpvp-semarang.id', 'role' => 'pegawai', 'status' => 'aktif'],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(['username' => $u['username']], array_merge($u, ['password' => $password]));
        }

        $categoriesData = [
            ['kode' => 'KAT-ATK', 'nama' => 'Alat Tulis Kantor (ATK)', 'deskripsi' => 'Kertas HVS, ballpoint, binder clip, toner, lakband, stapler, map, dll. (34 item SP LSP)', 'status' => 'aktif'],
            ['kode' => 'KAT-LSP', 'nama' => 'Bahan Sertifikasi (LSP)', 'deskripsi' => 'Perlengkapan uji kompetensi dan administrasi LSP BBPVP Semarang', 'status' => 'aktif'],
            ['kode' => 'KAT-LAS', 'nama' => 'Bahan Pelatihan Kejuruan Las', 'deskripsi' => 'Perlengkapan dan bahan praktik Kejuruan Las', 'status' => 'aktif'],
            ['kode' => 'KAT-TIK', 'nama' => 'Bahan Pelatihan Kejuruan TIK', 'deskripsi' => 'Perlengkapan dan bahan praktik Kejuruan TIK', 'status' => 'aktif'],
            ['kode' => 'KAT-FSN', 'nama' => 'Bahan Pelatihan Kejuruan Fashion', 'deskripsi' => 'Perlengkapan dan bahan praktik Kejuruan Fashion Technology', 'status' => 'aktif'],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $cat) {
            $model = Category::updateOrCreate(['kode' => $cat['kode']], $cat);
            $categoryMap[$cat['nama']] = $model->id;
        }

        $unitMap = [];
        foreach (ExcelReferenceData::units() as $unit) {
            $model = Unit::updateOrCreate(['kode' => $unit['kode']], $unit);
            $unitMap[strtolower($unit['simbol'])] = $model->id;
        }

        $locationsData = [
            ['kode' => 'GDG-UTAMA', 'nama' => 'Gudang Utama BBPVP Semarang', 'deskripsi' => 'Gudang induk penerimaan barang & ATK BBPVP Semarang', 'area' => 'Bagian Umum', 'status' => 'aktif'],
            ['kode' => 'GDG-LSP', 'nama' => 'LSP BBPVP Semarang', 'deskripsi' => 'Penyimpanan & penyaluran bahan sertifikasi LSP', 'area' => 'Unit Kerja LSP', 'status' => 'aktif'],
            ['kode' => 'GDG-LAS', 'nama' => 'Kejuruan LAS', 'deskripsi' => 'Area penyimpanan bahan praktik Kejuruan Las', 'area' => 'Workshop Las', 'status' => 'aktif'],
            ['kode' => 'GDG-TIK', 'nama' => 'Kejuruan TIK', 'deskripsi' => 'Area penyimpanan perlengkapan praktik Kejuruan TIK', 'area' => 'Gedung TIK', 'status' => 'aktif'],
            ['kode' => 'GDG-FSN', 'nama' => 'Kejuruan FASHION', 'deskripsi' => 'Area penyimpanan bahan praktik Fashion Technology', 'area' => 'Gedung Fashion', 'status' => 'aktif'],
        ];

        $locationMap = [];
        foreach ($locationsData as $loc) {
            $model = Location::updateOrCreate(['kode' => $loc['kode']], $loc);
            $locationMap[$loc['nama']] = $model->id;
        }
        $mainLocationId = $locationMap['Gudang Utama BBPVP Semarang'];

        $supplierMap = [];
        foreach (ExcelReferenceData::suppliers() as $sup) {
            $model = Supplier::updateOrCreate(['kode' => $sup['kode']], array_merge($sup, ['status' => 'aktif']));
            $supplierMap[$sup['nama']] = $model->id;
        }
        $setiaSupplierId = $supplierMap['CV. Setia'];

        if (Employee::count() === 0) {
            foreach (ExcelReferenceData::employees() as $emp) {
                Employee::create([
                    'nip' => $emp['nip'],
                    'nama' => $emp['nama'],
                    'jabatan' => $emp['jabatan'],
                    'golongan' => $emp['golongan'],
                    'unit' => $emp['unit'],
                    'bidang' => $emp['bidang'],
                    'peran' => $emp['peran'],
                    'status' => $emp['status'],
                ]);
            }
        }

        $sp = ExcelReferenceData::spMetadata();
        $activityMap = [];
        foreach (ExcelReferenceData::activities() as $act) {
            $model = Activity::updateOrCreate(['kode' => $act['kode']], array_merge($act, [
                'nomor_sp' => $act['kode'] === 'KEG-LSP-2026' ? $sp['nomor_sp'] : null,
            ]));
            $activityMap[$act['kode']] = $model;
        }

        $itemMap = [];
        foreach (ExcelReferenceData::items() as $it) {
            $model = Item::updateOrCreate(['kode' => $it['kode']], [
                'nama' => $it['nama'],
                'spek' => $it['spek'],
                'category_id' => $categoryMap[$it['kat']] ?? reset($categoryMap),
                'unit_id' => $unitMap[strtolower($it['satuan'])] ?? reset($unitMap),
                'location_id' => $mainLocationId,
                'status' => $it['status'],
            ]);
            $itemMap[$it['kode']] = ['model' => $model, 'qty' => $it['jumlah']];
        }

        // Seed real Form 1 / Form 2 / Form 4 records for KEG-LSP-2026 & sample planned for PLT-BHS-2026
        $lspAct = $activityMap['KEG-LSP-2026'];
        $bhsAct = $activityMap['PLT-BHS-2026'];

        foreach ($itemMap as $entry) {
            $item = $entry['model'];
            $qty = $entry['qty'];

            ActivityMaterial::updateOrCreate(
                ['activity_id' => $lspAct->id, 'item_id' => $item->id],
                [
                    'planned_qty' => $qty,
                    'used_qty' => $qty,
                    'sisa_baik' => 0,
                    'sisa_rusak' => 0,
                    'sisa_usang' => 0,
                    'recorded_at' => '2026-02-24',
                    'kajur_name' => 'Nur Tri Anggraini, S.Pd.',
                    'bmn_operator_name' => 'Debi Hartanti, S.Pd.',
                ]
            );
        }

        foreach (array_slice($itemMap, 0, 5) as $entry) {
            ActivityMaterial::updateOrCreate(
                ['activity_id' => $bhsAct->id, 'item_id' => $entry['model']->id],
                [
                    'planned_qty' => $entry['qty'],
                    'used_qty' => 0,
                    'ket' => 'Usulan bahan pelatihan Bahasa Jepang',
                    'recorded_at' => '2026-12-06',
                ]
            );
        }

        // Seed historical Receipt RCV-2026-0024 (13 Feb 2026)
        if (!Receipt::where('code', 'RCV-2026-0024')->exists()) {
            $receipt = Receipt::create([
                'code' => 'RCV-2026-0024',
                'nomor_sp' => $sp['nomor_sp'],
                'order_date' => '2026-02-13',
                'receipt_date' => '2026-02-13',
                'pekerjaan' => $sp['pekerjaan'],
                'supplier_id' => $setiaSupplierId,
                'location_id' => $mainLocationId,
                'bagian' => 'Bagian LSP',
                'receiver_name' => 'Jumadi (Tim Pendukung PPK)',
                'notes' => 'Penerimaan pengadaan ATK LSP dari CV. Setia',
                'status' => 'diposting',
            ]);

            foreach ($itemMap as $entry) {
                $item = $entry['model'];
                $qty = $entry['qty'];

                ReceiptItem::create([
                    'receipt_id' => $receipt->id,
                    'item_id' => $item->id,
                    'qty' => $qty,
                    'condition' => 'Baik',
                ]);

                StockBalance::updateOrCreate(
                    ['item_id' => $item->id, 'location_id' => $mainLocationId],
                    ['qty' => 0, 'total_in' => $qty, 'total_out' => $qty]
                );

                StockMovement::create([
                    'movement_date' => '2026-02-13',
                    'reference_code' => 'RCV-2026-0024',
                    'movement_type' => 'masuk',
                    'item_id' => $item->id,
                    'location_id' => $mainLocationId,
                    'qty_in' => $qty,
                    'qty_out' => 0,
                    'balance_after' => $qty,
                    'description' => 'Barang masuk dari CV. Setia (Pengadaan ATK LSP)',
                    'actor_name' => 'Jumadi',
                ]);
            }
        }

        // Seed historical Request REQ-2026-0038 (completed) + open Request REQ-2026-0037 (diajukan)
        if (!MaterialRequest::where('code', 'REQ-2026-0038')->exists()) {
            $reqCompleted = MaterialRequest::create([
                'code' => 'REQ-2026-0038',
                'request_date' => '2026-02-24',
                'jenis' => 'pelatihan',
                'activity_id' => $lspAct->id,
                'nomor_sp' => $sp['nomor_sp'],
                'requester_name' => 'Nur Tri Anggraini, S.Pd.',
                'bagian' => 'LSP',
                'keperluan' => 'Pengambilan kebutuhan ATK untuk operasional & uji kompetensi LSP',
                'status' => 'selesai',
            ]);

            $issue = Issue::create([
                'code' => 'ISS-2026-0031',
                'issue_date' => '2026-02-24',
                'material_request_id' => $reqCompleted->id,
                'activity_id' => $lspAct->id,
                'nomor_sp' => $sp['nomor_sp'],
                'bagian' => 'LSP',
                'pihak_pertama_nama' => 'Nur Tri Anggraini, S.Pd.',
                'pihak_pertama_nip' => '198908312020122016',
                'pihak_pertama_jabatan' => 'Kajur / Instruktur',
                'pihak_kedua_nama' => 'Jumadi',
                'pihak_kedua_nip' => '197806082009011011',
                'pihak_kedua_jabatan' => 'Tim Pendukung PPK',
                'notes' => 'Pengadaan ATK LSP',
                'status' => 'diposting',
            ]);

            foreach ($itemMap as $entry) {
                $item = $entry['model'];
                $qty = $entry['qty'];

                $reqItem = MaterialRequestItem::create([
                    'material_request_id' => $reqCompleted->id,
                    'item_id' => $item->id,
                    'requested_qty' => $qty,
                    'fulfilled_qty' => $qty,
                ]);

                IssueItem::create([
                    'issue_id' => $issue->id,
                    'material_request_item_id' => $reqItem->id,
                    'item_id' => $item->id,
                    'qty' => $qty,
                ]);

                StockMovement::create([
                    'movement_date' => '2026-02-24',
                    'reference_code' => 'ISS-2026-0031',
                    'movement_type' => 'keluar',
                    'item_id' => $item->id,
                    'location_id' => $mainLocationId,
                    'qty_in' => 0,
                    'qty_out' => $qty,
                    'balance_after' => 0,
                    'description' => 'Diambil untuk Pengadaan ATK LSP (Nur Tri Anggraini, S.Pd.)',
                    'actor_name' => 'Jumadi',
                ]);
            }
        }

        if (!MaterialRequest::where('code', 'REQ-2026-0037')->exists()) {
            $reqOpen = MaterialRequest::create([
                'code' => 'REQ-2026-0037',
                'request_date' => '2026-12-07',
                'jenis' => 'pelatihan',
                'activity_id' => $bhsAct->id,
                'requester_name' => 'Rosa Galuh Kristanti, S.Pd.',
                'bagian' => 'BAHASA',
                'keperluan' => 'Usulan kebutuhan bahan Program Pelatihan Bahasa Jepang',
                'status' => 'diajukan',
            ]);

            foreach (array_slice($itemMap, 0, 3) as $entry) {
                MaterialRequestItem::create([
                    'material_request_id' => $reqOpen->id,
                    'item_id' => $entry['model']->id,
                    'requested_qty' => $entry['qty'],
                    'fulfilled_qty' => 0,
                ]);
            }
        }

        // Seed Ceklis kelengkapan (8 documents)
        if (Document::count() === 0) {
            foreach (ExcelReferenceData::checklistDocuments() as $doc) {
                $procType = match (true) {
                    str_starts_with($doc['proses'], 'Permintaan') => 'Permintaan',
                    str_starts_with($doc['proses'], 'Pengambilan') => 'Pengambilan',
                    default => 'Penerimaan',
                };
                Document::create([
                    'doc_type' => $doc['doc'],
                    'process_type' => $procType,
                    'process_label' => $doc['proses'],
                    'title' => $doc['judul'],
                    'reference_code' => $procType === 'Pengambilan' ? 'ISS-2026-0031' : ($procType === 'Permintaan' ? 'REQ-2026-0038' : 'RCV-2026-0024'),
                    'nomor_sp' => $sp['nomor_sp'],
                    'status' => $doc['status'],
                    'file_name' => $doc['file'],
                    'uploaded_by' => $doc['user'] !== '-' ? $doc['user'] : null,
                    'uploaded_at' => $doc['tgl'] === '13 Feb 2026' ? '2026-02-13' : ($doc['tgl'] === '24 Feb 2026' ? '2026-02-24' : null),
                ]);
            }
        }

        // Seed Role Permissions
        $perms = [
            ['module_key' => 'admin', 'module_label' => 'Kelola Akun, Hak Akses & Catatan Aktivitas', 'super_admin' => true, 'admin_gudang' => false, 'panitia' => false],
            ['module_key' => 'master', 'module_label' => 'Kelola Data Master (Barang, Penyedia, Kegiatan)', 'super_admin' => true, 'admin_gudang' => true, 'panitia' => false],
            ['module_key' => 'receipts', 'module_label' => 'Catat Barang Masuk & Masukkan ke Stok', 'super_admin' => true, 'admin_gudang' => true, 'panitia' => false],
            ['module_key' => 'training_materials', 'module_label' => 'Atur Rencana Bahan (Form 1) & Sisa Bahan (Form 4)', 'super_admin' => true, 'admin_gudang' => true, 'panitia' => false],
            ['module_key' => 'requests', 'module_label' => 'Ajukan & Pantau Permintaan Barang Miliknya', 'super_admin' => true, 'admin_gudang' => true, 'panitia' => true],
            ['module_key' => 'issues', 'module_label' => 'Proses Pengambilan & Pengurangan Stok', 'super_admin' => true, 'admin_gudang' => true, 'panitia' => false],
            ['module_key' => 'documents_reports', 'module_label' => 'Kelola Dokumen & Cetak Laporan', 'super_admin' => true, 'admin_gudang' => true, 'panitia' => false],
        ];
        foreach ($perms as $p) {
            RolePermission::updateOrCreate(['module_key' => $p['module_key']], $p);
        }

        // Seed initial Audit Logs
        if (AuditLog::count() === 0) {
            $logs = [
                ['user_name' => 'Jumadi', 'module' => 'Pengambilan Barang', 'action' => 'Posting Transaksi', 'description' => 'Penyerahan ATK LSP kepada Nur Tri Anggraini, S.Pd. (ISS-2026-0031)', 'created_at' => '2026-02-24 10:02:14'],
                ['user_name' => 'Jumadi', 'module' => 'Dokumen Administrasi', 'action' => 'Upload Dokumen', 'description' => 'Dokumentasi pengambilan & BA Pengambilan Barang - Pengadaan ATK LSP', 'created_at' => '2026-02-24 09:45:00'],
                ['user_name' => 'Rosa Galuh Kristanti, S.Pd.', 'module' => 'Permintaan Barang', 'action' => 'Perubahan Status', 'description' => 'Permintaan Program Pelatihan Bahasa Jepang (REQ-2026-0037 - Diajukan)', 'created_at' => '2026-12-07 08:48:05'],
                ['user_name' => 'Arne Saputra, S.T., M.M.', 'module' => 'Autentikasi', 'action' => 'Login', 'description' => 'Masuk ke sistem (IP 127.0.0.1)', 'created_at' => '2026-12-07 08:05:11'],
                ['user_name' => 'Debi Hartanti, S.Pd.', 'module' => 'Kegiatan & Bahan', 'action' => 'Posting Laporan Sisa', 'description' => 'Catat sisa bahan (Form 4) kegiatan Pengadaan ATK LSP', 'created_at' => '2026-02-24 15:20:09'],
                ['user_name' => 'Jumadi', 'module' => 'Barang Masuk', 'action' => 'Posting Transaksi', 'description' => 'Barang masuk RCV-2026-0024 dari CV. Setia (Pengadaan ATK LSP)', 'created_at' => '2026-02-13 09:30:11'],
            ];
            foreach ($logs as $l) {
                AuditLog::create(array_merge($l, ['ip_address' => '127.0.0.1', 'updated_at' => $l['created_at']]));
            }
        }
    }
}
