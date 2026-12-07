@extends('layouts.app')

@section('title', 'Kartu Bahan per Barang')
@section('page-title', 'Kegiatan & Bahan / Kartu Bahan Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Kartu Bahan per Barang — {{ $code }}" description="Menampilkan stok gudang saat ini serta pemakaian barang di berbagai kegiatan pelatihan.">
        <x-slot:actions>
            <a href="{{ route('training-materials.index') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 print:hidden">&larr; Kembali</a>
            <a href="{{ route('stocks.card', ['code' => $code]) }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 print:hidden">Lihat Kartu Stok</a>
            <button type="button" data-print-page class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm print:hidden">Cetak</button>
        </x-slot:actions>
    </x-page-header>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-slate-500">Kode Barang</dt><dd class="font-mono font-bold text-brand-700">{{ $code }}</dd></div>
            <div><dt class="text-xs text-slate-500">Nama Barang</dt><dd class="font-semibold text-slate-900">Elektroda Las E6013 2.6mm</dd></div>
            <div><dt class="text-xs text-slate-500">Kategori / Satuan</dt><dd>Bahan Las &amp; Fabrikasi / kg</dd></div>
            <div><dt class="text-xs text-slate-500">Stok Gudang Saat Ini</dt><dd class="text-base font-bold text-emerald-700">135 kg</dd></div>
        </dl>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-4">
            <h3 class="text-sm font-bold text-slate-900">Daftar Kegiatan Pengguna Barang &amp; Riwayat Keluar</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Kegiatan Pelatihan</th>
                        <th class="px-5 py-3">Kebutuhan Kegiatan</th>
                        <th class="px-5 py-3">Aktual Diambil</th>
                        <th class="px-5 py-3">Sisa Kebutuhan</th>
                        <th class="px-5 py-3">Transaksi Keluar Terakhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="px-5 py-3.5">
                            <a href="{{ route('training-materials.card-activity', ['code' => 'PLT-2026-014']) }}" class="font-semibold text-brand-700 hover:underline">PLT-2026-014 — Las SMAW 3G Angkatan II</a>
                        </td>
                        <td class="px-5 py-3.5">100 kg</td>
                        <td class="px-5 py-3.5 font-semibold text-emerald-700">70 kg</td>
                        <td class="px-5 py-3.5 font-semibold text-amber-700">30 kg</td>
                        <td class="px-5 py-3.5 text-xs text-slate-500">ISS-2026-0031 (07 Des 2026)</td>
                    </tr>
                    <tr>
                        <td class="px-5 py-3.5">
                            <a href="{{ route('training-materials.card-activity', ['code' => 'PLT-2026-009']) }}" class="font-semibold text-brand-700 hover:underline">PLT-2026-009 — Las GMAW Dasar Angkatan I</a>
                        </td>
                        <td class="px-5 py-3.5">60 kg</td>
                        <td class="px-5 py-3.5 font-semibold text-emerald-700">60 kg</td>
                        <td class="px-5 py-3.5 font-semibold text-emerald-700">0 kg</td>
                        <td class="px-5 py-3.5 text-xs text-slate-500">ISS-2026-0019 (21 Nov 2026)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
