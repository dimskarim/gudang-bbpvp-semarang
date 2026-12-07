@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan')

@php
    $kategori = $kategori ?? 'stok';
    $tabs = [
        'stok' => ['label' => 'Stok', 'subs' => ['Laporan Stok Saat Ini', 'Kartu Stok', 'Rekap Barang Masuk', 'Rekap Barang Keluar', 'Rekap Stok per Lokasi']],
        'penerimaan' => ['label' => 'Barang Masuk', 'subs' => ['Laporan Penerimaan Barang', 'Rekap Penerimaan per Penyedia', 'Rekap Penerimaan per Periode']],
        'pelatihan' => ['label' => 'Pelatihan', 'subs' => ['Daftar Kegiatan Pelatihan', 'Daftar Bahan per Kegiatan', 'Kartu Bahan Pelatihan', 'Laporan Sisa Bahan Pelatihan']],
        'permintaan' => ['label' => 'Permintaan', 'subs' => ['Laporan Permintaan Barang', 'Permintaan Belum Selesai', 'Permintaan Dipenuhi Sebagian', 'Riwayat Permintaan']],
        'pengambilan' => ['label' => 'Pengambilan', 'subs' => ['Laporan Pengambilan Barang', 'Berita Acara Pengambilan', 'Rekap Pengeluaran Barang']],
        'master' => ['label' => 'Master Data', 'subs' => ['Daftar Barang', 'Daftar Kategori', 'Daftar Satuan', 'Daftar Penyedia', 'Daftar Lokasi Gudang']],
    ];
    $currentTab = $tabs[$kategori] ?? $tabs['stok'];
@endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Laporan Gudang" description="Pilih jenis laporan dan rentang tanggal, lalu cetak atau unduh ke PDF / Excel.">
        <x-slot:actions>
            <button type="button" data-print-page class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 print:hidden">Cetak</button>
            <button type="button" data-demo-action="Laporan {{ $currentTab['label'] }} berhasil diunduh dalam format PDF (simulasi UI)." class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 print:hidden">Unduh PDF</button>
            <button type="button" data-demo-action="Laporan {{ $currentTab['label'] }} berhasil diunduh dalam format Excel (simulasi UI)." class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700 print:hidden">Unduh Excel</button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu: Tab + Filter + Pratinjau Tabel -->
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

        <div class="grid grid-cols-1 gap-3 border-b border-slate-100 p-4 sm:grid-cols-2 lg:grid-cols-4 print:hidden">
            <select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800">
                @foreach($currentTab['subs'] as $sub)
                    <option>{{ $sub }}</option>
                @endforeach
            </select>
            <div class="grid grid-cols-2 gap-1.5">
                <input type="date" value="2026-12-01" class="rounded-lg border border-slate-200 px-2.5 py-2 text-xs">
                <input type="date" value="2026-12-07" class="rounded-lg border border-slate-200 px-2.5 py-2 text-xs">
            </div>
            <select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                <option value="">Semua Kategori / Barang</option>
                <option>Bahan Las &amp; Fabrikasi</option>
                <option>Komponen Listrik</option>
            </select>
            <select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                <option value="">Semua Penyedia / Kegiatan</option>
                <option>CV Sumber Teknik Jaya</option>
                <option>Las SMAW 3G — Angkatan II</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Barang / Uraian</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3 text-right">Masuk</th>
                        <th class="px-5 py-3 text-right">Keluar</th>
                        <th class="px-5 py-3 text-right">Sisa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3.5 tabular-nums text-slate-500">1</td>
                        <td class="px-5 py-3.5 font-medium text-slate-900">Elektroda Las E6013 2.6mm</td>
                        <td class="px-5 py-3.5 text-slate-600">Bahan Las &amp; Fabrikasi</td>
                        <td class="px-5 py-3.5 text-right tabular-nums text-emerald-700">280 kg</td>
                        <td class="px-5 py-3.5 text-right tabular-nums text-rose-600">145 kg</td>
                        <td class="px-5 py-3.5 text-right tabular-nums font-semibold text-slate-900">135 kg</td>
                    </tr>
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3.5 tabular-nums text-slate-500">2</td>
                        <td class="px-5 py-3.5 font-medium text-slate-900">Pelat Baja Mild Steel 6mm</td>
                        <td class="px-5 py-3.5 text-slate-600">Bahan Las &amp; Fabrikasi</td>
                        <td class="px-5 py-3.5 text-right tabular-nums text-emerald-700">160 lembar</td>
                        <td class="px-5 py-3.5 text-right tabular-nums text-rose-600">95 lembar</td>
                        <td class="px-5 py-3.5 text-right tabular-nums font-semibold text-slate-900">65 lembar</td>
                    </tr>
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-5 py-3.5 tabular-nums text-slate-500">3</td>
                        <td class="px-5 py-3.5 font-medium text-slate-900">Kabel NYM 3x2.5mm</td>
                        <td class="px-5 py-3.5 text-slate-600">Komponen Listrik</td>
                        <td class="px-5 py-3.5 text-right tabular-nums text-emerald-700">500 meter</td>
                        <td class="px-5 py-3.5 text-right tabular-nums text-rose-600">120 meter</td>
                        <td class="px-5 py-3.5 text-right tabular-nums font-semibold text-slate-900">380 meter</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="3" :total="148" />
    </div>
</div>
@endsection
