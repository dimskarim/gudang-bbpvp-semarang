@extends('layouts.app')

@section('title', 'Master Data Barang')
@section('page-title', 'Master Data / Data Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Data Barang" description="Kelola master referensi barang gudang, kategori, satuan, spesifikasi, dan status aktif.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-import-barang"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                Import Excel
            </button>
            <button type="button" data-demo-action="Data barang berhasil diekspor ke format Excel (.xlsx)."
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                Export Data
            </button>
            <button type="button" data-modal-open="modal-form-barang"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                + Tambah Barang
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- Filter & Pencarian -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <label for="search-barang" class="sr-only">Cari barang</label>
                <input id="search-barang" type="text" placeholder="Cari kode barang atau nama barang..."
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <select class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    <option>Bahan Las &amp; Fabrikasi</option>
                    <option>Komponen Listrik</option>
                    <option>Tekstil &amp; Busana</option>
                    <option>Alat Tulis &amp; Perlengkapan</option>
                </select>
            </div>
            <div>
                <select class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option>Aktif</option>
                    <option>Nonaktif</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Tabel Barang -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Kode Barang</th>
                        <th class="px-5 py-3">Nama Barang &amp; Spesifikasi</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Satuan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['kode' => 'BRG-LAS-001', 'nama' => 'Elektroda Las E6013 2.6mm', 'spek' => 'Kawat las baja lunak, kemasan box 5 kg', 'kat' => 'Bahan Las & Fabrikasi', 'satuan' => 'kg', 'status' => 'aktif', 'used' => true],
                        ['kode' => 'BRG-LAS-002', 'nama' => 'Pelat Baja Mild Steel 6mm', 'spek' => 'Ukuran praktik 150x300 mm, tebal 6mm', 'kat' => 'Bahan Las & Fabrikasi', 'satuan' => 'lembar', 'status' => 'aktif', 'used' => true],
                        ['kode' => 'BRG-ELK-014', 'nama' => 'Kabel NYM 3x2.5mm', 'spek' => 'Standar SNI, roll 50 meter', 'kat' => 'Komponen Listrik', 'satuan' => 'meter', 'status' => 'aktif', 'used' => true],
                        ['kode' => 'BRG-ELK-021', 'nama' => 'MCB 1 Phase 10A', 'spek' => 'Miniature Circuit Breaker 230V', 'kat' => 'Komponen Listrik', 'satuan' => 'buah', 'status' => 'aktif', 'used' => false],
                        ['kode' => 'BRG-BSN-005', 'nama' => 'Kain Katun Toyobo Polos', 'spek' => 'Lebar 150 cm warna navy', 'kat' => 'Tekstil & Busana', 'satuan' => 'meter', 'status' => 'nonaktif', 'used' => true],
                    ] as $item)
                        <tr class="hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-semibold text-brand-700">{{ $item['kode'] }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $item['nama'] }}</p>
                                <p class="text-xs text-slate-500">{{ $item['spek'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $item['kat'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $item['satuan'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$item['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-1.5">
                                <a href="{{ route('training-materials.card-item', ['code' => $item['kode']]) }}"
                                   class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100">Kartu Bahan</a>
                                <button type="button" data-modal-open="modal-detail-barang"
                                        class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100">Detail</button>
                                <button type="button" data-modal-open="modal-form-barang"
                                        class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-700 hover:border-brand-300 hover:text-brand-700">Ubah</button>
                                @if($item['status'] === 'aktif')
                                    <button type="button" data-demo-action="Barang {{ $item['kode'] }} dinonaktifkan (tidak dihapus permanen karena memiliki riwayat transaksi)."
                                            class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-medium text-rose-600 hover:bg-rose-50">Nonaktifkan</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="5" :total="148" />
    </div>
</div>

<!-- Modal Tambah / Ubah Barang -->
<x-modal id="modal-form-barang" title="Formulir Data Barang" maxWidth="max-w-xl">
    <form class="space-y-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700">Kode Barang (Unik) *</label>
                <input type="text" placeholder="BRG-LAS-009" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">Status *</label>
                <select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700">Nama Barang *</label>
            <input type="text" placeholder="Nama lengkap barang" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700">Kategori *</label>
                <select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    <option>Bahan Las &amp; Fabrikasi</option>
                    <option>Komponen Listrik</option>
                    <option>Tekstil &amp; Busana</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700">Satuan *</label>
                <select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    <option>kg</option>
                    <option>unit</option>
                    <option>buah</option>
                    <option>meter</option>
                    <option>lembar</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700">Spesifikasi / Deskripsi</label>
            <textarea rows="2" placeholder="Ukuran, merek, atau spesifikasi teknis" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none"></textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700">Keterangan Tambahan</label>
            <input type="text" placeholder="Catatan opsional" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-form-barang" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
            <button type="button" data-demo-action="Data barang berhasil disimpan (simulasi UI)." data-close-modal="modal-form-barang"
                    class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-700">Simpan Barang</button>
        </div>
    </form>
</x-modal>

<!-- Modal Detail Barang -->
<x-modal id="modal-detail-barang" title="Detail Barang — BRG-LAS-001">
    <dl class="space-y-3 text-sm">
        <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Kode Barang</dt><dd class="font-mono font-semibold">BRG-LAS-001</dd></div>
        <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Nama Barang</dt><dd class="font-semibold">Elektroda Las E6013 2.6mm</dd></div>
        <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Kategori / Satuan</dt><dd>Bahan Las &amp; Fabrikasi / kg</dd></div>
        <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Spesifikasi</dt><dd class="text-right max-w-xs">Kawat las baja lunak, kemasan box 5 kg</dd></div>
        <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd><x-status-badge status="aktif" /></dd></div>
    </dl>
    <div class="mt-5 flex justify-between border-t border-slate-100 pt-4">
        <a href="{{ route('stocks.card', ['code' => 'BRG-LAS-001']) }}" class="text-xs font-semibold text-brand-600 hover:underline">Lihat Kartu Stok &rarr;</a>
        <button type="button" data-modal-close="modal-detail-barang" class="rounded-xl border border-slate-200 px-4 py-1.5 text-xs font-semibold text-slate-700">Tutup</button>
    </div>
</x-modal>

<!-- Modal Import Excel -->
<x-modal id="modal-import-barang" title="Import Data Barang (Excel)">
    <div class="space-y-4">
        <p class="text-xs text-slate-600">Unggah file <code>.xlsx</code> sesuai template master barang. Kode barang yang sudah terdaftar akan divalidasi agar tetap unik.</p>
        <input type="file" accept=".xlsx,.xls" class="block w-full rounded-xl border border-slate-200 p-2 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-700">
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-import-barang" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
            <button type="button" data-demo-action="File Excel barang berhasil diproses (simulasi UI)." data-close-modal="modal-import-barang"
                    class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white">Proses Import</button>
        </div>
    </div>
</x-modal>
@endsection
