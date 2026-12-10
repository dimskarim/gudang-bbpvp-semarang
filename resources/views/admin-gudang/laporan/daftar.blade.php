@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan')

@php
    $kategori = $kategori ?? 'stok';
    $tabs = [
        'stok' => ['label' => 'Stok', 'subs' => ['Laporan Stok Saat Ini', 'Kartu Stok', 'Rekap Barang Masuk', 'Rekap Barang Keluar']],
        'penerimaan' => ['label' => 'Barang Masuk', 'subs' => ['Laporan Penerimaan Barang', 'Rekap Penerimaan per Penyedia', 'Rekap Penerimaan per Periode']],
        'pelatihan' => ['label' => 'Pelatihan', 'subs' => ['Form 1: Usulan Kebutuhan Bahan', 'Form 2: Kartu Bahan Pelatihan', 'Form 4: Laporan Sisa Bahan']],
        'permintaan' => ['label' => 'Permintaan', 'subs' => ['Form 3: Bukti Permintaan Barang', 'Riwayat Permintaan']],
        'pengambilan' => ['label' => 'Pengambilan', 'subs' => ['Berita Acara Pengambilan Barang (BA)', 'Lampiran Daftar Bahan']],
    ];
    $currentTab = $tabs[$kategori] ?? $tabs['stok'];
@endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Laporan Gudang" description="Pilih jenis laporan dan rentang tanggal, lalu cetak atau unduh ke CSV / Excel.">
        <x-slot:actions>
            <button type="button" data-print-page class="btn btn-secondary print:hidden">Cetak / PDF</button>
            <a href="{{ route('reports.export', request()->query()) }}" class="btn btn-primary print:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                <span>Unduh Excel (CSV)</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="border-b border-slate-100 px-4 py-3 print:hidden">
            <div class="inline-flex flex-wrap rounded-lg bg-slate-100 p-0.5 text-xs">
                @foreach($tabs as $key => $info)
                    <a href="{{ route('reports.index', ['kategori' => $key]) }}"
                       class="rounded-md px-3 py-1.5 font-medium transition {{ $kategori === $key ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                        {{ $info['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 gap-3 border-b border-slate-100 p-4 sm:grid-cols-2 lg:grid-cols-5 print:hidden">
            <input type="hidden" name="kategori" value="{{ $kategori }}">
            <div class="min-w-0">
                <select name="sub" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800">
                    @foreach($currentTab['subs'] as $sub)
                        <option>{{ $sub }}</option>
                    @endforeach
                </select>
            </div>
            <input type="date" name="from" value="{{ $from }}" class="w-full min-w-0 rounded-lg border border-slate-200 px-2.5 py-2 text-xs">
            <input type="date" name="to" value="{{ $to }}" class="w-full min-w-0 rounded-lg border border-slate-200 px-2.5 py-2 text-xs">
            <div class="min-w-0">
                <select name="category_id" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected($categoryFilter == $c->id)>{{ $c->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex min-w-0 gap-2">
                <select name="supplier_id" onchange="this.form.submit()" class="w-full flex-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Penyedia</option>
                    @foreach($suppliers as $s)
                        <option value="{{ $s->id }}" @selected($supplierFilter == $s->id)>{{ $s->nama }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-secondary btn-sm shrink-0">Terapkan</button>
            </div>
        </form>

        <div class="table-scroll-x w-full overflow-x-auto overscroll-x-contain print:overflow-visible">
            <table class="w-max min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 whitespace-nowrap px-5 py-3">Nomor</th>
                        <th class="whitespace-nowrap px-5 py-3"><div class="min-w-[200px]">Nama Barang</div></th>
                        <th class="whitespace-nowrap px-5 py-3"><div class="min-w-[200px]">Spesifikasi</div></th>
                        <th class="whitespace-nowrap px-5 py-3"><div class="min-w-[220px]">Kategori / Keterangan</div></th>
                        <th class="whitespace-nowrap px-5 py-3">Satuan</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Masuk</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Keluar</th>
                        <th class="whitespace-nowrap px-5 py-3 text-right">Sisa</th>
                    </tr>
                </thead>
                <tbody id="reports-table-body" class="divide-y divide-slate-100">
                    @forelse($rows as $row)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900">{{ $row['nama'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $row['spek'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $row['kat'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $row['satuan'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-emerald-700">{{ $row['masuk'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-rose-600">{{ $row['keluar'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums font-semibold text-slate-900">{{ $row['sisa'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-8 text-center text-slate-400">Tidak ada data laporan pada filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="count($rows) ? 1 : 0" :to="min(20, count($rows))" :total="count($rows)" target="reports-table-body" />
    </div>
</div>
@endsection
