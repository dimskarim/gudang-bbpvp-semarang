@extends('layouts.app')

@section('title', 'Pemakaian Bahan per Barang ' . $code)
@section('page-title', 'Rencana Bahan / Pemakaian Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Pemakaian Bahan per Barang — {{ $code }}" description="Sisa stok gudang saat ini serta daftar kegiatan pelatihan yang menggunakan barang ini.">
        <x-slot:actions>
            <a href="{{ route('training-materials.index') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 print:hidden">&larr; Kembali</a>
            <a href="{{ route('stocks.card', ['code' => $code]) }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 print:hidden">Riwayat Stok</a>
            <button type="button" data-print-page class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white print:hidden">Cetak</button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="p-6">
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <div><dt class="text-xs text-slate-500">Kode Barang</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $code }}</dd></div>
                <div><dt class="text-xs text-slate-500">Nama Barang</dt><dd class="font-medium text-slate-900">Elektroda Las E6013 2.6mm</dd></div>
                <div><dt class="text-xs text-slate-500">Kategori / Satuan</dt><dd>Bahan Las &amp; Fabrikasi / kg</dd></div>
                <div><dt class="text-xs text-slate-500">Stok Gudang Saat Ini</dt><dd class="font-semibold tabular-nums text-emerald-700">135 kg</dd></div>
            </dl>
        </div>

        <div class="border-t border-slate-100">
            <div class="bg-slate-50/50 border-b border-slate-100 px-6 py-3">
                <h3 class="text-xs font-semibold text-slate-600">Kegiatan Pengguna Barang</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-16 px-6 py-3">Nomor</th>
                            <th class="px-6 py-3">Kegiatan Pelatihan</th>
                            <th class="px-6 py-3">Kebutuhan</th>
                            <th class="px-6 py-3">Diambil</th>
                            <th class="px-6 py-3">Sisa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="px-6 py-3.5 tabular-nums text-slate-500">1</td>
                            <td class="px-6 py-3.5">
                                <a href="{{ route('training-materials.card-activity', ['code' => 'PLT-2026-014']) }}" class="font-medium text-brand-600 hover:underline">PLT-2026-014 — Las SMAW 3G Angkatan II</a>
                                <p class="text-xs text-slate-400">Pengambilan terakhir: 07 Des 2026</p>
                            </td>
                            <td class="px-6 py-3.5 tabular-nums">100 kg</td>
                            <td class="px-6 py-3.5 tabular-nums font-medium text-emerald-700">70 kg</td>
                            <td class="px-6 py-3.5 tabular-nums font-semibold text-amber-700">30 kg</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3.5 tabular-nums text-slate-500">2</td>
                            <td class="px-6 py-3.5">
                                <a href="{{ route('training-materials.card-activity', ['code' => 'PLT-2026-009']) }}" class="font-medium text-brand-600 hover:underline">PLT-2026-009 — Las GMAW Dasar Angkatan I</a>
                                <p class="text-xs text-slate-400">Pengambilan terakhir: 21 Nov 2026</p>
                            </td>
                            <td class="px-6 py-3.5 tabular-nums">60 kg</td>
                            <td class="px-6 py-3.5 tabular-nums font-medium text-emerald-700">60 kg</td>
                            <td class="px-6 py-3.5 tabular-nums font-semibold text-emerald-700">0 kg</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
