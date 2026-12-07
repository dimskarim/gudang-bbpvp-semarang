@extends('layouts.app')

@section('title', 'Stok Gudang')
@section('page-title', 'Stok Gudang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Stok Gudang" description="Pantau jumlah stok tersedia saat ini. Klik nama barang atau 'Lihat Riwayat' untuk mengecek catatan keluar-masuknya.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-saldo-awal"
                    class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Catat Stok Awal
            </button>
            <button type="button" data-modal-open="modal-penyesuaian-stok"
                    class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                + Sesuaikan Stok
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu: Filter + Tabel -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="stocks-table-body">
            <input id="filter-stok-cari" data-filter-search type="text" placeholder="Cari nama atau kategori barang..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-stok-kategori" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Kategori</option>
                    <option value="Bahan Las">Bahan Las &amp; Fabrikasi</option>
                    <option value="Komponen Listrik">Komponen Listrik</option>
                    <option value="Tekstil">Tekstil &amp; Busana</option>
                </select>
                <select id="filter-stok-lokasi" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Lokasi</option>
                    <option value="Gudang Utama">Gudang Utama BBPVP</option>
                    <option value="Ruang Bahan Las">Ruang Bahan Las</option>
                    <option value="Rak Komponen Listrik">Rak Komponen Listrik</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Barang</th>
                        <th class="px-5 py-3 text-right">Masuk</th>
                        <th class="px-5 py-3 text-right">Keluar</th>
                        <th class="px-5 py-3 text-right">Stok Tersedia</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="stocks-table-body" class="divide-y divide-slate-100">
                    @foreach([
                        ['kode' => 'BRG-LAS-001', 'nama' => 'Elektroda Las E6013 2.6mm', 'satuan' => 'kg', 'kat' => 'Bahan Las & Fabrikasi', 'lok' => 'Ruang Bahan Las', 'masuk' => 280, 'keluar' => 145, 'saldo' => 135],
                        ['kode' => 'BRG-LAS-002', 'nama' => 'Pelat Baja Mild Steel 6mm', 'satuan' => 'lembar', 'kat' => 'Bahan Las & Fabrikasi', 'lok' => 'Ruang Bahan Las', 'masuk' => 160, 'keluar' => 95, 'saldo' => 65],
                        ['kode' => 'BRG-ELK-014', 'nama' => 'Kabel NYM 3x2.5mm', 'satuan' => 'meter', 'kat' => 'Komponen Listrik', 'lok' => 'Rak Komponen Listrik', 'masuk' => 500, 'keluar' => 120, 'saldo' => 380],
                        ['kode' => 'BRG-ELK-021', 'nama' => 'MCB 1 Phase 10A', 'satuan' => 'buah', 'kat' => 'Komponen Listrik', 'lok' => 'Rak Komponen Listrik', 'masuk' => 90, 'keluar' => 82, 'saldo' => 8],
                    ] as $s)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('stocks.card', ['code' => $s['kode']]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $s['nama'] }}</a>
                                <p class="text-xs text-slate-400">{{ $s['kat'] }} &bull; {{ $s['lok'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-emerald-700">+{{ $s['masuk'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-rose-600">-{{ $s['keluar'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums font-semibold {{ $s['saldo'] <= 10 ? 'text-amber-700' : 'text-slate-900' }}">
                                {{ $s['saldo'] }} {{ $s['satuan'] }}
                                @if($s['saldo'] <= 10)
                                    <span class="block text-xs font-normal text-amber-600">Stok menipis</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <a href="{{ route('stocks.card', ['code' => $s['kode']]) }}" class="text-xs font-medium text-brand-600 hover:underline">Lihat Riwayat</a>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada barang yang cocok dengan pencarian Anda.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="4" :total="148" />
    </div>
</div>

<x-modal id="modal-saldo-awal" title="Catat Stok Awal Barang">
    <form class="space-y-4">
        <x-alert type="info">Dipakai sekali saat pertama kali menggunakan aplikasi untuk memasukkan jumlah stok fisik yang sudah ada di gudang.</x-alert>
        <div><label class="block text-xs font-medium text-slate-700">Pilih Barang *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>BRG-LAS-001 — Elektroda Las E6013 2.6mm</option></select></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Lokasi Gudang</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Ruang Bahan Las</option></select></div>
            <div><label class="block text-xs font-medium text-slate-700">Jumlah Stok Awal *</label><input type="number" min="0" value="25" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-saldo-awal" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600">Batal</button>
            <button type="button" data-demo-action="Stok awal berhasil dicatat ke Kartu Stok (simulasi UI)." data-close-modal="modal-saldo-awal" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white">Simpan Stok Awal</button>
        </div>
    </form>
</x-modal>

<x-modal id="modal-penyesuaian-stok" title="Sesuaikan Stok (Opname / Barang Rusak)">
    <form class="space-y-4">
        <p class="text-xs text-slate-500">Gunakan form ini jika jumlah fisik di rak berbeda dengan catatan sistem (misal hasil stock opname atau barang rusak).</p>
        <div><label class="block text-xs font-medium text-slate-700">Pilih Barang *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>BRG-LAS-001 — Elektroda Las E6013 2.6mm</option></select></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Jenis Perubahan *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Tambah Stok (+)</option><option>Kurangi Stok (-)</option></select></div>
            <div><label class="block text-xs font-medium text-slate-700">Jumlah Selisih *</label><input type="number" min="1" value="5" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Alasan Penyesuaian *</label><textarea rows="2" placeholder="Contoh: Hasil cek fisik Desember 2026 atau kemasan rusak" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-penyesuaian-stok" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600">Batal</button>
            <button type="button" data-demo-action="Penyesuaian stok berhasil disimpan (stok tetap aman tidak minus)." data-close-modal="modal-penyesuaian-stok" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white">Simpan Penyesuaian</button>
        </div>
    </form>
</x-modal>
@endsection
