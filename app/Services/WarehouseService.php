<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Document;
use App\Models\Item;
use App\Models\Location;
use App\Models\StockBalance;
use App\Models\StockMovement;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class WarehouseService
{
    /**
     * Adjust warehouse stock balance and append an immutable Kartu Stok movement row.
     */
    public function adjustStock(
        int $itemId,
        int $locationId,
        int $delta,
        string $movementType,
        string $referenceCode,
        string $description,
        string $movementDate,
        ?string $actorName = null
    ): StockBalance {
        $balance = StockBalance::query()
            ->where('item_id', $itemId)
            ->where('location_id', $locationId)
            ->lockForUpdate()
            ->first();

        if (!$balance) {
            $balance = StockBalance::create([
                'item_id' => $itemId,
                'location_id' => $locationId,
                'qty' => 0,
                'total_in' => 0,
                'total_out' => 0,
            ]);
            $balance = StockBalance::query()->whereKey($balance->id)->lockForUpdate()->first();
        }

        $newQty = $balance->qty + $delta;
        if ($newQty < 0) {
            throw new RuntimeException('Stok gudang tidak mencukupi untuk pengeluaran ini (stok tersedia: ' . $balance->qty . ').');
        }

        $qtyIn = $delta > 0 ? $delta : 0;
        $qtyOut = $delta < 0 ? abs($delta) : 0;

        $balance->update([
            'qty' => $newQty,
            'total_in' => $balance->total_in + $qtyIn,
            'total_out' => $balance->total_out + $qtyOut,
        ]);

        StockMovement::create([
            'movement_date' => $movementDate,
            'reference_code' => $referenceCode,
            'movement_type' => $movementType,
            'item_id' => $itemId,
            'location_id' => $locationId,
            'qty_in' => $qtyIn,
            'qty_out' => $qtyOut,
            'balance_after' => $newQty,
            'description' => $description,
            'actor_name' => $actorName ?? (Auth::user()?->name ?? 'Sistem'),
        ]);

        return $balance;
    }

    /**
     * Generate sequential transaction code such as RCV-2026-0025.
     */
    public function nextCode(string $modelClass, string $prefix): string
    {
        $year = date('Y');
        $fullPrefix = "{$prefix}-{$year}-";
        $latest = $modelClass::query()
            ->where('code', 'like', $fullPrefix . '%')
            ->orderByDesc('code')
            ->value('code');

        $nextNum = 1;
        if ($latest && preg_match('/-(\d+)$/', $latest, $m)) {
            $nextNum = ((int) $m[1]) + 1;
        }

        return $fullPrefix . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Record an audit trail entry for significant operations.
     */
    public function log(
        string $module,
        string $action,
        string $description,
        ?array $beforeData = null,
        ?array $afterData = null,
        ?string $actorName = null
    ): void {
        $user = Auth::user();
        AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $actorName ?? ($user?->name ?? 'Sistem'),
            'module' => $module,
            'action' => $action,
            'description' => $description,
            'before_data' => $beforeData,
            'after_data' => $afterData,
            'ip_address' => request()?->ip(),
        ]);
    }

    /**
     * Find an existing item by name (+ optional spec) or auto-register a new SP item.
     */
    public function findOrCreateItem(string $nama, ?string $spek = null, ?string $satuanSimbol = null): Item
    {
        $cleanNama = trim(preg_replace('/\s+/', ' ', $nama));
        $cleanSpek = $spek !== null ? trim(preg_replace('/\s+/', ' ', $spek)) : null;
        $cleanSatuan = $satuanSimbol !== null ? trim($satuanSimbol) : null;

        $query = Item::query()->whereRaw('LOWER(nama) = ?', [mb_strtolower($cleanNama)]);
        if ($cleanSpek !== null && $cleanSpek !== '' && $cleanSpek !== '-') {
            $existing = (clone $query)->whereRaw('LOWER(COALESCE(spek, "")) = ?', [mb_strtolower($cleanSpek)])->first();
            if ($existing) {
                return $existing;
            }
        } else {
            $existing = $query->first();
            if ($existing) {
                return $existing;
            }
        }

        $unit = null;
        if ($cleanSatuan) {
            $unit = Unit::query()
                ->whereRaw('LOWER(simbol) = ?', [mb_strtolower($cleanSatuan)])
                ->orWhereRaw('LOWER(nama) = ?', [mb_strtolower($cleanSatuan)])
                ->first();
            if (!$unit) {
                $unitNum = Unit::count() + 1;
                $unitCode = 'SAT-' . str_pad((string) $unitNum, 3, '0', STR_PAD_LEFT);
                while (Unit::where('kode', $unitCode)->exists()) {
                    $unitNum++;
                    $unitCode = 'SAT-' . str_pad((string) $unitNum, 3, '0', STR_PAD_LEFT);
                }
                $unit = Unit::create([
                    'kode' => $unitCode,
                    'nama' => ucfirst($cleanSatuan),
                    'simbol' => mb_strtolower($cleanSatuan),
                    'status' => 'aktif',
                ]);
            }
        } else {
            $unit = Unit::where('simbol', 'pcs')->first() ?? Unit::first();
        }

        $category = Category::where('kode', 'KAT-ATK')->first() ?? Category::first();
        $location = Location::where('kode', 'GDG-UTAMA')->first() ?? Location::first();

        $nextNum = Item::count() + 1;
        $kode = 'BRG-SP-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        while (Item::where('kode', $kode)->exists()) {
            $nextNum++;
            $kode = 'BRG-SP-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        }

        $item = Item::create([
            'kode' => $kode,
            'nama' => $cleanNama,
            'spek' => ($cleanSpek !== null && $cleanSpek !== '') ? $cleanSpek : '-',
            'category_id' => $category?->id,
            'unit_id' => $unit?->id,
            'location_id' => $location?->id,
            'status' => 'aktif',
            'notes' => 'Ditambahkan otomatis dari input SP Penerimaan',
        ]);

        $this->log('Data Master', 'Auto-Registrasi Barang SP', 'Menambahkan barang baru dari SP: ' . $item->nama . ' (' . $kode . ')');

        return $item;
    }

    /**
     * Resolve or auto-create a Location from either an existing ID or a manually entered name.
     */
    public function resolveLocation(?int $locationId, ?string $locationName): Location
    {
        if ($locationId) {
            $found = Location::find($locationId);
            if ($found) {
                return $found;
            }
        }

        $cleanName = trim((string) $locationName) ?: 'Gudang Utama BBPVP';
        $existing = Location::whereRaw('LOWER(nama) = ?', [strtolower($cleanName)])->first();
        if ($existing) {
            return $existing;
        }

        $kode = 'LOK-' . strtoupper(substr(md5($cleanName), 0, 5));
        while (Location::where('kode', $kode)->exists()) {
            $kode .= rand(0, 9);
        }

        return Location::create([
            'kode' => $kode,
            'nama' => $cleanName,
            'area' => 'Gudang',
            'status' => 'aktif',
        ]);
    }

    /**
     * Resolve or auto-create an Activity from either an existing ID or a manually entered name.
     */
    public function resolveActivity(
        ?int $activityId,
        ?string $activityName,
        ?string $kejuruan = null,
        ?string $nomorSp = null,
        ?string $pj = null
    ): ?Activity {
        if ($activityId) {
            $found = Activity::find($activityId);
            if ($found) {
                return $found;
            }
        }

        $cleanName = trim((string) $activityName);
        if ($cleanName === '') {
            return null;
        }

        $existing = Activity::whereRaw('LOWER(nama) = ?', [strtolower($cleanName)])->first();
        if ($existing) {
            return $existing;
        }

        $kode = 'KEG-' . strtoupper(substr(md5($cleanName), 0, 5));
        while (Activity::where('kode', $kode)->exists()) {
            $kode .= rand(0, 9);
        }

        return Activity::create([
            'kode' => $kode,
            'nama' => $cleanName,
            'jenis' => 'Pelatihan',
            'kejuruan' => trim((string) $kejuruan) ?: 'Umum',
            'tgl' => date('d M Y'),
            'lokasi' => 'BBPVP Semarang',
            'pj' => trim((string) $pj) ?: '-',
            'nomor_sp' => $nomorSp ?: null,
            'status' => 'berjalan',
        ]);
    }

    /**
     * Ensure all 8 mandatory BBPVP checklist document slots exist for a given Nomor SP.
     */
    public function ensureSpChecklist(string $nomorSp, string $pekerjaan, string $supplierName = 'Penyedia', ?string $receiptCode = null): void
    {
        $cleanSp = trim($nomorSp);
        if ($cleanSp === '') {
            return;
        }

        $slots = [
            ['doc_type' => 'Surat Pesanan', 'process_type' => 'Penerimaan', 'process_label' => 'Penerimaan - ' . $pekerjaan, 'title' => 'Barang Masuk - ' . $supplierName],
            ['doc_type' => 'Faktur Pengiriman', 'process_type' => 'Penerimaan', 'process_label' => 'Penerimaan - ' . $pekerjaan, 'title' => 'Barang Masuk - ' . $supplierName],
            ['doc_type' => 'Dokumentasi pengiriman', 'process_type' => 'Penerimaan', 'process_label' => 'Penerimaan - ' . $pekerjaan, 'title' => 'Barang Masuk - ' . $supplierName],
            ['doc_type' => 'Permohonan pengambilan (Bagian/Kejuruan)', 'process_type' => 'Permintaan', 'process_label' => 'Permintaan - ' . $pekerjaan, 'title' => 'Permintaan - ' . $pekerjaan],
            ['doc_type' => 'Berita Acara Pengambilan', 'process_type' => 'Pengambilan', 'process_label' => 'Pengambilan - ' . $pekerjaan, 'title' => 'Pengambilan - ' . $pekerjaan],
            ['doc_type' => 'Daftar Bahan', 'process_type' => 'Pengambilan', 'process_label' => 'Pengambilan - ' . $pekerjaan, 'title' => 'Pengambilan - ' . $pekerjaan],
            ['doc_type' => 'Dokumentasi pengambilan', 'process_type' => 'Pengambilan', 'process_label' => 'Pengambilan - ' . $pekerjaan, 'title' => 'Pengambilan - ' . $pekerjaan],
            ['doc_type' => 'BAHP Gudang', 'process_type' => 'Penerimaan', 'process_label' => 'Penerimaan - ' . $pekerjaan, 'title' => 'Barang Masuk - ' . $supplierName],
        ];

        $existingTypes = Document::where('nomor_sp', $cleanSp)->pluck('doc_type')->map(fn ($t) => mb_strtolower($t))->all();

        foreach ($slots as $slot) {
            if (in_array(mb_strtolower($slot['doc_type']), $existingTypes, true)) {
                continue;
            }
            Document::create([
                'doc_type' => $slot['doc_type'],
                'process_type' => $slot['process_type'],
                'process_label' => $slot['process_label'],
                'title' => $slot['title'],
                'reference_code' => $slot['process_type'] === 'Penerimaan' ? $receiptCode : null,
                'nomor_sp' => $cleanSp,
                'status' => 'belum_tersedia',
            ]);
        }
    }

    /**
     * Format date into Indonesian legal BA phrasing matching the Excel BA formula.
     */
    public function spelledIndonesianDate(mixed $date): string
    {
        $dt = $date instanceof Carbon ? $date->copy() : Carbon::parse($date);
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        $dayName = $days[$dt->dayOfWeek] ?? 'Senin';
        $monthName = $months[$dt->month] ?? 'Januari';

        return 'Pada hari ini ' . $dayName
            . ' tanggal ' . $this->spelledNumber($dt->day)
            . ' bulan ' . $monthName
            . ' Tahun ' . $this->spelledNumber($dt->year);
    }

    private function spelledNumber(int $num): string
    {
        $words = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
        if ($num < 12) {
            return $words[$num];
        }
        if ($num < 20) {
            return $words[$num - 10] . ' Belas';
        }
        if ($num < 100) {
            return trim($words[(int) floor($num / 10)] . ' Puluh ' . $words[$num % 10]);
        }
        if ($num < 200) {
            return trim('Seratus ' . $this->spelledNumber($num - 100));
        }
        if ($num < 1000) {
            return trim($words[(int) floor($num / 100)] . ' Ratus ' . $this->spelledNumber($num % 100));
        }
        if ($num < 2000) {
            return trim('Seribu ' . $this->spelledNumber($num - 1000));
        }
        if ($num < 1000000) {
            return trim($this->spelledNumber((int) floor($num / 1000)) . ' Ribu ' . $this->spelledNumber($num % 1000));
        }
        return (string) $num;
    }
}
