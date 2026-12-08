@extends('layouts.app')

@section('title', 'Stok Gudang')
@section('page-title', 'Stok Gudang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Stok Gudang" description="Pantau sisa stok barang terkini. Klik nama barang untuk melihat riwayat keluar-masuknya.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-saldo-awal" class="btn btn-secondary">
                Catat Stok Awal
            </button>
            <button type="button" data-modal-open="modal-penyesuaian-stok" class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Sesuaikan Stok</span>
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
                    <option value="Alat Tulis Kantor">Alat Tulis Kantor (ATK)</option>
                </select>
                <select id="filter-stok-lokasi" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Lokasi</option>
                    <option value="Gudang Utama BBPVP Semarang">Gudang Utama BBPVP Semarang</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Barang</th>
                        <th class="px-5 py-3">Spesifikasi</th>
                        <th class="px-5 py-3">Satuan</th>
                        <th class="px-5 py-3 text-right">Masuk</th>
                        <th class="px-5 py-3 text-right">Keluar</th>
                        <th class="px-5 py-3 text-right">Stok Tersedia</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="stocks-table-body" class="divide-y divide-slate-100">
                    @foreach($items as $s)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('stocks.card', ['code' => $s['kode']]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $s['nama'] }}</a>
                                <p class="text-xs text-slate-400">{{ $s['kat'] }} - {{ $s['lok'] }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $s['spek'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $s['satuan'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-emerald-700">+{{ $s['jumlah'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-rose-600">-{{ $s['jumlah'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums font-semibold text-slate-900">0</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <a href="{{ route('stocks.card', ['code' => $s['kode']]) }}" class="text-xs font-medium text-brand-600 hover:underline">Lihat Riwayat</a>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="8" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada barang yang cocok dengan pencarian Anda.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="min(20, count($items))" :total="count($items)" />
    </div>
</div>

<x-modal id="modal-saldo-awal" title="Catat Stok Awal Barang">
    <form class="space-y-4">
        <x-alert type="info">Dipakai sekali saat pertama kali menggunakan aplikasi untuk memasukkan jumlah stok fisik yang sudah ada di gudang.</x-alert>
        <div><label class="block text-xs font-medium text-slate-700">Pilih Barang *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">@foreach($items as $it)<option>{{ $it['nama'] }} ({{ $it['spek'] }})</option>@endforeach</select></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Lokasi Gudang</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Gudang Utama BBPVP Semarang</option></select></div>
            <div><label class="block text-xs font-medium text-slate-700">Jumlah Stok Awal *</label><input type="number" min="0" value="0" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-saldo-awal" class="btn btn-secondary">Batal</button>
            <button type="button" data-demo-action="Stok awal berhasil dicatat ke Kartu Stok (simulasi UI)." data-close-modal="modal-saldo-awal" class="btn btn-primary">Simpan Stok Awal</button>
        </div>
    </form>
</x-modal>

<x-modal id="modal-penyesuaian-stok" title="Sesuaikan Stok (Opname / Barang Rusak)">
    <form class="space-y-4">
        <p class="text-xs text-slate-500">Gunakan form ini jika jumlah fisik di rak berbeda dengan catatan sistem (misal hasil stock opname atau barang rusak).</p>
        <div><label class="block text-xs font-medium text-slate-700">Pilih Barang *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">@foreach($items as $it)<option>{{ $it['nama'] }} ({{ $it['spek'] }})</option>@endforeach</select></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Jenis Perubahan *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Tambah Stok (+)</option><option>Kurangi Stok (-)</option></select></div>
            <div><label class="block text-xs font-medium text-slate-700">Jumlah Selisih *</label><input type="number" min="1" value="5" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Alasan Penyesuaian *</label><textarea rows="2" placeholder="Contoh: Hasil cek fisik Desember 2026 atau kemasan rusak" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-penyesuaian-stok" class="btn btn-secondary">Batal</button>
            <button type="button" data-demo-action="Penyesuaian stok berhasil disimpan (stok tetap aman tidak minus)." data-close-modal="modal-penyesuaian-stok" class="btn btn-primary">Simpan Penyesuaian</button>
        </div>
    </form>
</x-modal>
@endsection
