@extends('layouts.app')

@section('title', 'Stok & Kartu Stok')
@section('page-title', 'Stok & Kartu Stok')

@section('content')
<div class="space-y-6">
    <x-page-header title="Stok &amp; Kartu Stok" description="Pantau sisa stok gudang otomatis dari Barang Masuk dan Penyerahan. Klik nama barang atau Lihat Riwayat untuk melihat Kartu Stok (Form 2).">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-saldo-awal" class="btn btn-secondary">Catat Stok Awal</button>
            <button type="button" data-modal-open="modal-penyesuaian-stok" class="btn btn-primary">Sesuaikan Stok</button>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="stocks-table-body">
            <input id="filter-stok-search" data-filter-search type="text" placeholder="Cari nama barang atau spesifikasi..."
                class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-stok-kategori" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $c)
                    <option value="{{ $c->nama }}">{{ $c->nama }}</option>
                    @endforeach
                </select>
                <select id="filter-stok-lokasi" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Lokasi</option>
                    @foreach($locations as $loc)
                    <option value="{{ $loc->nama }}">{{ $loc->nama }}</option>
                    @endforeach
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
                    @foreach($balances as $s)
                    <tr data-filter-row class="hover:bg-slate-50/60">
                        <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3.5">
                            <a href="{{ route('stocks.card', ['code' => $s->item->kode]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $s->item->nama }}</a>
                            <p class="text-xs text-slate-400">{{ $s->item->category?->nama }} - {{ $s->location?->nama }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $s->item->spek ?? '-' }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $s->item->unit?->simbol ?? '-' }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right text-xl font-bold tabular-nums text-emerald-700">{{ $s->total_in }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right text-xl font-bold tabular-nums text-rose-600">{{ $s->total_out }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right text-xl font-bold tabular-nums {{ $s->qty > 0 ? 'text-emerald-700' : 'text-slate-900' }}">{{ $s->qty }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right">
                            <a href="{{ route('stocks.card', ['code' => $s->item->kode]) }}" class="text-xs font-medium text-brand-600 hover:underline">Lihat Riwayat</a>
                        </td>
                    </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="8" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada barang yang cocok dengan pencarian Anda.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="min(20, $balances->count())" :total="$balances->count()" />
    </div>
</div>

<x-modal id="modal-saldo-awal" title="Catat Stok Awal Barang">
    <form method="POST" action="{{ route('stocks.opening') }}" class="space-y-4">
        @csrf
        <x-alert type="info">Dipakai saat pertama kali memasukkan jumlah stok fisik yang sudah ada di gudang.</x-alert>
        <div><label class="block text-xs font-medium text-slate-700">Pilih Barang *</label><select name="item_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">@foreach($allItems as $it)<option value="{{ $it->id }}">{{ $it->nama }} ({{ $it->spek }}, {{ $it->unit?->simbol }})</option>@endforeach</select></div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-slate-700">Lokasi Gudang *</label>
                <input name="lokasi_nama" type="text" list="lokasi-list-stok" required
                    value="{{ $locations->first()?->nama ?? 'Gudang Utama BBPVP' }}"
                    placeholder="Ketik lokasi gudang"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div><label class="block text-xs font-medium text-slate-700">Jumlah Stok Awal *</label><input name="qty" type="number" min="1" value="1" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-saldo-awal" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Stok Awal</button>
        </div>
    </form>
</x-modal>

<x-modal id="modal-penyesuaian-stok" title="Sesuaikan Stok (Opname / Barang Rusak)">
    <form method="POST" action="{{ route('stocks.adjust') }}" class="space-y-4">
        @csrf
        <p class="text-xs text-slate-500">Gunakan form ini jika jumlah fisik di rak berbeda dengan catatan sistem (stok dicegah agar tidak minus).</p>
        <div><label class="block text-xs font-medium text-slate-700">Pilih Barang *</label><select name="item_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">@foreach($allItems as $it)<option value="{{ $it->id }}">{{ $it->nama }} ({{ $it->spek }}, {{ $it->unit?->simbol }})</option>@endforeach</select></div>
        <div class="grid grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-medium text-slate-700">Lokasi *</label>
                <input name="lokasi_nama" type="text" list="lokasi-list-stok" required
                    value="{{ $locations->first()?->nama ?? 'Gudang Utama BBPVP' }}"
                    placeholder="Ketik lokasi gudang"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div><label class="block text-xs font-medium text-slate-700">Jenis Perubahan *</label><select name="direction" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="add">Tambah Stok (+)</option>
                    <option value="sub">Kurangi Stok (-)</option>
                </select></div>
            <div><label class="block text-xs font-medium text-slate-700">Jumlah Selisih *</label><input name="qty" type="number" min="1" value="1" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Alasan Penyesuaian *</label><textarea name="reason" rows="2" required placeholder="Contoh: Hasil cek fisik Desember 2026 atau kemasan rusak" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-penyesuaian-stok" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Penyesuaian</button>
        </div>
    </form>
</x-modal>

<datalist id="lokasi-list-stok">
    @foreach($locations as $loc)<option value="{{ $loc->nama }}">@endforeach
</datalist>
@endsection