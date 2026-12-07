@extends('layouts.app')

@section('title', 'Laporan Gudang')
@section('page-title', 'Laporan')

@php
    $kategori = $kategori ?? 'stok';
    $tabs = [
        'stok' => ['label' => 'Laporan Stok', 'subs' => ['Laporan Stok Saat Ini', 'Kartu Stok', 'Rekap Barang Masuk', 'Rekap Barang Keluar', 'Rekap Stok per Lokasi']],
        'penerimaan' => ['label' => 'Laporan Penerimaan', 'subs' => ['Laporan Penerimaan Barang', 'Rekap Penerimaan per Penyedia', 'Rekap Penerimaan per Periode']],
        'pelatihan' => ['label' => 'Kegiatan Pelatihan', 'subs' => ['Daftar Kegiatan Pelatihan', 'Daftar Bahan per Kegiatan', 'Kartu Bahan Pelatihan', 'Laporan Sisa Bahan Pelatihan']],
        'permintaan' => ['label' => 'Laporan Permintaan', 'subs' => ['Laporan Permintaan Barang', 'Permintaan Belum Selesai', 'Permintaan Dipenuhi Sebagian', 'Riwayat Permintaan']],
        'pengambilan' => ['label' => 'Laporan Pengambilan', 'subs' => ['Laporan Pengambilan Barang', 'Berita Acara Pengambilan', 'Rekap Pengeluaran Barang']],
        'master' => ['label' => 'Master Data', 'subs' => ['Daftar Barang', 'Daftar Kategori', 'Daftar Satuan', 'Daftar Penyedia', 'Daftar Lokasi Gudang']],
    ];
    $currentTab = $tabs[$kategori] ?? $tabs['stok'];
@endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Pusat Laporan GudangHUB" description="Filter laporan berdasarkan periode, barang, kategori, penyedia, kegiatan, dan status lalu cetak atau ekspor ke PDF/Excel.">
        <x-slot:actions>
            <button type="button" data-print-page class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 print:hidden">Cetak</button>
            <button type="button" data-demo-action="Laporan {{ $currentTab['label'] }} berhasil diekspor ke PDF (simulasi UI)." class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 print:hidden">Export PDF</button>
            <button type="button" data-demo-action="Laporan {{ $currentTab['label'] }} berhasil diekspor ke Excel (simulasi UI)." class="rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700 print:hidden">Export Excel</button>
        </x-slot:actions>
    </x-page-header>

    <!-- Tab Kelompok Laporan (PRD Bab 14.2) -->
    <div class="flex flex-wrap gap-2 print:hidden">
        @foreach($tabs as $key => $info)
            <a href="{{ route('reports.index', ['kategori' => $key]) }}"
               class="rounded-xl px-3.5 py-2 text-xs font-semibold transition {{ $kategori === $key ? 'bg-brand-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                {{ $info['label'] }}
            </a>
        @endforeach
    </div>

    <!-- Filter Laporan (PRD Bab 14.3) -->
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm print:hidden">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label class="block text-[11px] font-semibold text-slate-500">Jenis Sub-Laporan</label>
                <select class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-800">
                    @foreach($currentTab['subs'] as $sub)
                        <option>{{ $sub }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-500">Tanggal Mulai &ndash; Akhir</label>
                <div class="mt-1 grid grid-cols-2 gap-1.5">
                    <input type="date" value="2026-12-01" class="rounded-xl border border-slate-200 px-2 py-2 text-xs">
                    <input type="date" value="2026-12-07" class="rounded-xl border border-slate-200 px-2 py-2 text-xs">
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-500">Kategori / Barang</label>
                <select class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700">
                    <option value="">Semua Kategori &amp; Barang</option>
                    <option>Bahan Las &amp; Fabrikasi</option>
                    <option>Komponen Listrik</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-500">Penyedia / Kegiatan / Status</label>
                <select class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700">
                    <option value="">Semua Filter</option>
                    <option>CV Sumber Teknik Jaya</option>
                    <option>Las SMAW 3G — Angkatan II</option>
                    <option>Status: Diposting / Selesai</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Pratinjau Hasil Laporan -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Pratinjau: {{ $currentTab['subs'][0] }}</h3>
                <p class="text-xs text-slate-500">Periode 01 Des 2026 &ndash; 07 Des 2026 &bull; GudangHUB BBPVP Semarang</p>
            </div>
            <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Siap Cetak / Export</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Kode / Nomor</th>
                        <th class="px-5 py-3">Uraian / Nama</th>
                        <th class="px-5 py-3">Kategori / Keterangan</th>
                        <th class="px-5 py-3 text-right">Masuk / Kebutuhan</th>
                        <th class="px-5 py-3 text-right">Keluar / Aktual</th>
                        <th class="px-5 py-3 text-right">Saldo / Sisa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold text-brand-700">BRG-LAS-001</td>
                        <td class="px-5 py-3.5 font-semibold">Elektroda Las E6013 2.6mm</td>
                        <td class="px-5 py-3.5 text-slate-600">Bahan Las &amp; Fabrikasi</td>
                        <td class="px-5 py-3.5 text-right text-emerald-700 font-medium">280 kg</td>
                        <td class="px-5 py-3.5 text-right text-rose-600 font-medium">145 kg</td>
                        <td class="px-5 py-3.5 text-right font-bold">135 kg</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold text-brand-700">BRG-LAS-002</td>
                        <td class="px-5 py-3.5 font-semibold">Pelat Baja Mild Steel 6mm</td>
                        <td class="px-5 py-3.5 text-slate-600">Bahan Las &amp; Fabrikasi</td>
                        <td class="px-5 py-3.5 text-right text-emerald-700 font-medium">160 lembar</td>
                        <td class="px-5 py-3.5 text-right text-rose-600 font-medium">95 lembar</td>
                        <td class="px-5 py-3.5 text-right font-bold">65 lembar</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold text-brand-700">BRG-ELK-014</td>
                        <td class="px-5 py-3.5 font-semibold">Kabel NYM 3x2.5mm</td>
                        <td class="px-5 py-3.5 text-slate-600">Komponen Listrik</td>
                        <td class="px-5 py-3.5 text-right text-emerald-700 font-medium">500 meter</td>
                        <td class="px-5 py-3.5 text-right text-rose-600 font-medium">120 meter</td>
                        <td class="px-5 py-3.5 text-right font-bold">380 meter</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="3" :total="148" />
    </div>
</div>
@endsection
