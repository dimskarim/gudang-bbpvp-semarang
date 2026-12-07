@extends('layouts.app')

@section('title', 'Daftar Barang')
@section('page-title', 'Data Master / Daftar Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Daftar Barang" description="Referensi master barang gudang. Barang yang sudah bertransaksi tidak dihapus, cukup dinonaktifkan.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-import-barang"
                    class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Import Excel
            </button>
            <button type="button" data-demo-action="Daftar barang berhasil diunduh dalam format Excel (.xlsx)."
                    class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Unduh Excel
            </button>
            <button type="button" data-modal-open="modal-form-barang"
                    class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                + Tambah Barang
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu: Filter + Tabel -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="items-table-body">
            <input id="search-barang" data-filter-search type="text" placeholder="Cari kode, nama, atau spesifikasi..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-item-kat" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Kategori</option>
                    <option value="Bahan Las">Bahan Las &amp; Fabrikasi</option>
                    <option value="Komponen Listrik">Komponen Listrik</option>
                    <option value="Tekstil">Tekstil &amp; Busana</option>
                </select>
                <select id="filter-item-status" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Barang</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Satuan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="items-table-body" class="divide-y divide-slate-100">
                    @foreach([
                        ['kode' => 'BRG-LAS-001', 'nama' => 'Elektroda Las E6013 2.6mm', 'spek' => 'Kawat las baja lunak, kemasan box 5 kg', 'kat' => 'Bahan Las & Fabrikasi', 'satuan' => 'kg', 'status' => 'aktif'],
                        ['kode' => 'BRG-LAS-002', 'nama' => 'Pelat Baja Mild Steel 6mm', 'spek' => 'Ukuran praktik 150x300 mm, tebal 6mm', 'kat' => 'Bahan Las & Fabrikasi', 'satuan' => 'lembar', 'status' => 'aktif'],
                        ['kode' => 'BRG-ELK-014', 'nama' => 'Kabel NYM 3x2.5mm', 'spek' => 'Standar SNI, roll 50 meter', 'kat' => 'Komponen Listrik', 'satuan' => 'meter', 'status' => 'aktif'],
                        ['kode' => 'BRG-ELK-021', 'nama' => 'MCB 1 Phase 10A', 'spek' => 'Miniature Circuit Breaker 230V', 'kat' => 'Komponen Listrik', 'satuan' => 'buah', 'status' => 'aktif'],
                        ['kode' => 'BRG-BSN-005', 'nama' => 'Kain Katun Toyobo Polos', 'spek' => 'Lebar 150 cm warna navy', 'kat' => 'Tekstil & Busana', 'satuan' => 'meter', 'status' => 'nonaktif'],
                    ] as $item)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5">
                                <button type="button" data-modal-open="modal-detail-barang" class="text-left font-medium text-slate-900 hover:text-brand-600">{{ $item['nama'] }}</button>
                                <p class="text-xs text-slate-400">{{ $item['kode'] }} &bull; {{ $item['spek'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $item['kat'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $item['satuan'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$item['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-3">
                                <button type="button" data-modal-open="modal-form-barang" class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
                                @if($item['status'] === 'aktif')
                                    <button type="button" data-demo-action="Barang {{ $item['kode'] }} dinonaktifkan (riwayat transaksi tetap terjaga)."
                                            class="text-xs font-medium text-rose-600 hover:underline">Nonaktifkan</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Barang tidak ditemukan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="5" :total="148" />
    </div>
</div>

<x-modal id="modal-form-barang" title="Formulir Data Barang" maxWidth="max-w-xl">
    <form class="space-y-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Kode Barang *</label><input type="text" placeholder="BRG-LAS-009" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Status *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Barang *</label><input type="text" placeholder="Nama lengkap barang" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Kategori *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Bahan Las &amp; Fabrikasi</option><option>Komponen Listrik</option><option>Tekstil &amp; Busana</option></select></div>
            <div><label class="block text-xs font-medium text-slate-700">Satuan *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>kg</option><option>unit</option><option>buah</option><option>meter</option><option>lembar</option></select></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Spesifikasi / Deskripsi</label><textarea rows="2" placeholder="Ukuran, merek, atau ciri khusus barang" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div><label class="block text-xs font-medium text-slate-700">Catatan Tambahan</label><input type="text" placeholder="Opsional" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-form-barang" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600">Batal</button>
            <button type="button" data-demo-action="Data barang berhasil disimpan (simulasi UI)." data-close-modal="modal-form-barang" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white">Simpan</button>
        </div>
    </form>
</x-modal>

<x-modal id="modal-detail-barang" title="Detail Barang — BRG-LAS-001">
    <dl class="space-y-3 text-sm">
        <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Kode Barang</dt><dd class="font-medium tabular-nums text-slate-900">BRG-LAS-001</dd></div>
        <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Nama Barang</dt><dd class="font-medium text-slate-900">Elektroda Las E6013 2.6mm</dd></div>
        <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Kategori / Satuan</dt><dd>Bahan Las &amp; Fabrikasi / kg</dd></div>
        <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Spesifikasi</dt><dd class="text-right max-w-xs">Kawat las baja lunak, kemasan box 5 kg</dd></div>
        <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd><x-status-badge status="aktif" /></dd></div>
    </dl>
    <div class="mt-5 flex justify-between border-t border-slate-100 pt-4 text-xs">
        <div class="space-x-3">
            <a href="{{ route('stocks.card', ['code' => 'BRG-LAS-001']) }}" class="font-medium text-brand-600 hover:underline">Riwayat Stok</a>
            <a href="{{ route('training-materials.card-item', ['code' => 'BRG-LAS-001']) }}" class="font-medium text-brand-600 hover:underline">Pemakaian Pelatihan</a>
        </div>
        <button type="button" data-modal-close="modal-detail-barang" class="font-medium text-slate-600 hover:text-slate-900">Tutup</button>
    </div>
</x-modal>

<x-modal id="modal-import-barang" title="Import Data Barang dari Excel">
    <div class="space-y-4">
        <p class="text-sm text-slate-600">Pilih file .xlsx sesuai template master barang.</p>
        <input type="file" accept=".xlsx,.xls" class="block w-full rounded-lg border border-slate-200 p-2 text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-brand-700">
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-import-barang" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600">Batal</button>
            <button type="button" data-demo-action="File Excel barang berhasil diproses (simulasi UI)." data-close-modal="modal-import-barang" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white">Proses Import</button>
        </div>
    </div>
</x-modal>
@endsection
