@extends('layouts.app')

@section('title', 'Kartu Bahan per Kegiatan')
@section('page-title', 'Kegiatan & Bahan / Kartu Bahan Kegiatan')

@section('content')
<div class="space-y-6">
    <x-page-header title="Kartu Bahan per Kegiatan — {{ $code }}" description="Pantau kebutuhan bahan, jumlah aktual diambil, sisa kebutuhan, serta riwayat pengambilan untuk kegiatan ini.">
        <x-slot:actions>
            <a href="{{ route('training-materials.index') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 print:hidden">&larr; Kembali</a>
            <button type="button" data-print-page class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm print:hidden">Cetak Kartu Bahan</button>
        </x-slot:actions>
    </x-page-header>

    <!-- Identitas Kegiatan -->
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-slate-500">Kode Kegiatan</dt><dd class="font-mono font-bold text-brand-700">{{ $code }}</dd></div>
            <div><dt class="text-xs text-slate-500">Nama Kegiatan</dt><dd class="font-semibold text-slate-900">Las SMAW 3G — Angkatan II</dd></div>
            <div><dt class="text-xs text-slate-500">Kejuruan &amp; Lokasi</dt><dd>Teknik Las &bull; Workshop Las B</dd></div>
            <div><dt class="text-xs text-slate-500">Penanggung Jawab</dt><dd>Andi Pratama, S.T.</dd></div>
        </dl>
    </div>

    <!-- Tabel Kebutuhan vs Aktual -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h3 class="text-sm font-bold text-slate-900">Rekapitulasi Kebutuhan &amp; Sisa Bahan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Nama Barang</th>
                        <th class="px-5 py-3">Jumlah Kebutuhan</th>
                        <th class="px-5 py-3">Aktual Diambil</th>
                        <th class="px-5 py-3">Sisa Kebutuhan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold text-brand-700">BRG-LAS-001</td>
                        <td class="px-5 py-3.5 font-semibold">Elektroda Las E6013 2.6mm</td>
                        <td class="px-5 py-3.5">100 kg</td>
                        <td class="px-5 py-3.5 font-semibold text-emerald-700">70 kg</td>
                        <td class="px-5 py-3.5 font-bold text-amber-700">30 kg</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold text-brand-700">BRG-LAS-002</td>
                        <td class="px-5 py-3.5 font-semibold">Pelat Baja Mild Steel 6mm</td>
                        <td class="px-5 py-3.5">80 lembar</td>
                        <td class="px-5 py-3.5 font-semibold text-emerald-700">60 lembar</td>
                        <td class="px-5 py-3.5 font-bold text-amber-700">20 lembar</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Riwayat Pengambilan Kegiatan -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h3 class="text-sm font-bold text-slate-900">Riwayat Pengambilan untuk Kegiatan Ini</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">No. Pengambilan</th>
                        <th class="px-5 py-3">No. Permintaan</th>
                        <th class="px-5 py-3">Barang &amp; Jumlah</th>
                        <th class="px-5 py-3">Penerima</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="px-5 py-3.5 text-xs text-slate-500">07 Des 2026</td>
                        <td class="px-5 py-3.5 font-mono text-xs font-bold"><a href="{{ route('issues.show', ['code' => 'ISS-2026-0031']) }}" class="text-brand-700 hover:underline">ISS-2026-0031</a></td>
                        <td class="px-5 py-3.5 font-mono text-xs text-slate-600">REQ-2026-0038</td>
                        <td class="px-5 py-3.5">Elektroda Las E6013 2.6mm (70 kg)</td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">Andi Pratama, S.T.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
