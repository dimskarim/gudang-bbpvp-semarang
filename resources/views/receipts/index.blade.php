@extends('layouts.app')

@section('title', 'Barang Masuk')
@section('page-title', 'Barang Masuk')

@section('content')
<div class="space-y-6">
    <x-page-header title="Barang Masuk" description="Catat barang datang dari penyedia. Stok gudang bertambah otomatis saat disimpan masuk stok.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-import-penerimaan" class="btn btn-secondary">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" /></svg>
                <span>Import Excel</span>
            </button>
            <a href="{{ route('receipts.create') }}" class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Catat Barang Masuk</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu: Filter + Tabel -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="receipts-table-body">
            <input id="filter-rcv-search" data-filter-search type="text" placeholder="Cari nomor, penyedia, atau no. SP..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-rcv-sup" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none">
                    <option value="">Semua Penyedia</option>
                    <option value="CV. Setia">CV. Setia</option>
                </select>
                <select id="filter-rcv-status" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="Draft">Draft</option>
                    <option value="Diposting">Diposting</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Penyedia</th>
                        <th class="px-5 py-3">Ringkasan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="receipts-table-body" class="divide-y divide-slate-100">
                    @foreach([
                        ['no' => 'RCV-2026-0024', 'tgl' => '13 Feb 2026', 'sup' => 'CV. Setia', 'sub' => 'Pengadaan ATK LSP - Gudang Utama BBPVP Semarang (Bagian LSP)', 'items' => '34 jenis (108 unit)', 'status' => 'diposting'],
                    ] as $r)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $r['tgl'] }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-slate-900">{{ $r['sup'] }}</p>
                                <p class="text-xs text-slate-400">{{ $r['sub'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $r['items'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$r['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <a href="{{ route('receipts.show', ['code' => $r['no']]) }}" class="text-xs font-medium text-brand-600 hover:underline">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada transaksi barang masuk yang cocok.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="1" :total="1" />
    </div>
</div>

<x-modal id="modal-import-penerimaan" title="Import Barang Masuk (Excel)">
    <div class="space-y-4">
        <p class="text-sm text-slate-600">Unggah file .xlsx untuk membuat draf penerimaan barang secara otomatis.</p>
        <input type="file" accept=".xlsx,.xls" class="block w-full rounded-lg border border-slate-200 p-2 text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-brand-700">
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-import-penerimaan" class="btn btn-secondary">Batal</button>
            <button type="button" data-demo-action="Draft penerimaan dari Excel berhasil diimpor (simulasi UI)." data-close-modal="modal-import-penerimaan" class="btn btn-primary">Proses Import</button>
        </div>
    </div>
</x-modal>
@endsection
