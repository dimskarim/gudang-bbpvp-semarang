@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan')

@php
    $kategori = $kategori ?? 'stok';
    $tabs = [
        'stok' => ['label' => 'Stok', 'subs' => ['Laporan Stok Saat Ini', 'Kartu Stok', 'Rekap Barang Masuk', 'Rekap Barang Keluar', 'Rekap Stok per Lokasi']],
        'penerimaan' => ['label' => 'Barang Masuk', 'subs' => ['Laporan Penerimaan Barang', 'Rekap Penerimaan per Penyedia', 'Rekap Penerimaan per Periode']],
        'pelatihan' => ['label' => 'Pelatihan', 'subs' => ['Form 1: Usulan Kebutuhan Bahan', 'Form 2: Kartu Bahan Pelatihan', 'Daftar Bahan per Kegiatan', 'Form 4: Laporan Sisa Bahan (Baik/Rusak/Usang)']],
        'permintaan' => ['label' => 'Permintaan', 'subs' => ['Form 3: Bukti Permintaan Barang', 'Permintaan Belum Selesai', 'Permintaan Dipenuhi Sebagian', 'Riwayat Permintaan']],
        'pengambilan' => ['label' => 'Pengambilan', 'subs' => ['Berita Acara Pengambilan Barang (BA)', 'Lampiran Daftar Bahan', 'Rekap Pengeluaran Barang']],
        'master' => ['label' => 'Master Data', 'subs' => ['Daftar Barang', 'Daftar Kategori', 'Daftar Satuan', 'Daftar Penyedia', 'Daftar Lokasi Gudang']],
    ];
    $currentTab = $tabs[$kategori] ?? $tabs['stok'];
@endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Laporan Gudang" description="Pilih jenis laporan dan rentang tanggal, lalu cetak atau unduh ke PDF / Excel.">
        <x-slot:actions>
            <button type="button" data-print-page class="btn btn-secondary print:hidden">Cetak</button>
            <button type="button" data-demo-action="Laporan {{ $currentTab['label'] }} berhasil diunduh dalam format PDF (simulasi UI)." class="btn btn-secondary print:hidden">Unduh PDF</button>
            <button type="button" data-demo-action="Laporan {{ $currentTab['label'] }} berhasil diunduh dalam format Excel (simulasi UI)." class="btn btn-primary print:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                <span>Unduh Excel</span>
            </button>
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
                <option>Alat Tulis Kantor (ATK)</option>
                <option>LSP BBPVP Semarang</option>
            </select>
            <select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                <option value="">Semua Penyedia / Kegiatan</option>
                <option>CV. Setia</option>
                <option>Pengadaan ATK LSP</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Barang</th>
                        <th class="px-5 py-3">Spesifikasi</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Satuan</th>
                        <th class="px-5 py-3 text-right">Masuk</th>
                        <th class="px-5 py-3 text-right">Keluar</th>
                        <th class="px-5 py-3 text-right">Sisa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($items as $row)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-900">{{ $row['nama'] }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $row['spek'] }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $row['kat'] }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $row['satuan'] }}</td>
                            <td class="px-5 py-3.5 text-right tabular-nums text-emerald-700">{{ $row['jumlah'] }}</td>
                            <td class="px-5 py-3.5 text-right tabular-nums text-rose-600">{{ $row['jumlah'] }}</td>
                            <td class="px-5 py-3.5 text-right tabular-nums font-semibold text-slate-900">0</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="min(20, count($items))" :total="count($items)" />
    </div>
</div>
@endsection
