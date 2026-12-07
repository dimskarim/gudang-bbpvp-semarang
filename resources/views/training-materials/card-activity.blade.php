@extends('layouts.app')

@section('title', 'Kartu Bahan Kegiatan ' . $code)
@section('page-title', 'Rencana Bahan / Kartu Kegiatan')

@section('content')
<div class="space-y-6">
    <x-page-header title="Kartu Bahan Kegiatan — {{ $code }}" description="Perbandingan rencana kebutuhan, jumlah yang sudah diambil, dan sisa kebutuhan.">
        <x-slot:actions>
            <a href="{{ route('training-materials.index') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 print:hidden">&larr; Kembali</a>
            <button type="button" data-print-page class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white print:hidden">Cetak Kartu</button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="p-6">
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <div><dt class="text-xs text-slate-500">Kode Kegiatan</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $code }}</dd></div>
                <div><dt class="text-xs text-slate-500">Nama Kegiatan</dt><dd class="font-medium text-slate-900">Las SMAW 3G — Angkatan II</dd></div>
                <div><dt class="text-xs text-slate-500">Kejuruan &amp; Lokasi</dt><dd>Teknik Las &bull; Workshop Las B</dd></div>
                <div><dt class="text-xs text-slate-500">Penanggung Jawab</dt><dd>Andi Pratama, S.T.</dd></div>
            </dl>
        </div>

        <div class="border-t border-slate-100">
            <div class="bg-slate-50/50 border-b border-slate-100 px-6 py-3">
                <h3 class="text-xs font-semibold text-slate-600">Rekap Kebutuhan &amp; Sisa Bahan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-16 px-6 py-3">Nomor</th>
                            <th class="px-6 py-3">Nama Barang</th>
                            <th class="px-6 py-3">Kebutuhan</th>
                            <th class="px-6 py-3">Sudah Diambil</th>
                            <th class="px-6 py-3">Sisa Kebutuhan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="px-6 py-3.5 tabular-nums text-slate-500">1</td>
                            <td class="px-6 py-3.5 font-medium text-slate-900">Elektroda Las E6013 2.6mm</td>
                            <td class="px-6 py-3.5 tabular-nums">100 kg</td>
                            <td class="px-6 py-3.5 tabular-nums font-medium text-emerald-700">70 kg</td>
                            <td class="px-6 py-3.5 tabular-nums font-semibold text-amber-700">30 kg</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-3.5 tabular-nums text-slate-500">2</td>
                            <td class="px-6 py-3.5 font-medium text-slate-900">Pelat Baja Mild Steel 6mm</td>
                            <td class="px-6 py-3.5 tabular-nums">80 lembar</td>
                            <td class="px-6 py-3.5 tabular-nums font-medium text-emerald-700">60 lembar</td>
                            <td class="px-6 py-3.5 tabular-nums font-semibold text-amber-700">20 lembar</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="border-t border-slate-100">
            <div class="bg-slate-50/50 border-b border-slate-100 px-6 py-3">
                <h3 class="text-xs font-semibold text-slate-600">Riwayat Pengambilan Terkait</h3>
            </div>
            <div class="divide-y divide-slate-100">
                <div class="flex flex-wrap items-center justify-between gap-2 px-6 py-3.5 text-sm">
                    <div>
                        <a href="{{ route('issues.show', ['code' => 'ISS-2026-0031']) }}" class="font-medium text-brand-600 hover:underline">ISS-2026-0031</a>
                        <span class="text-slate-500"> &bull; Elektroda Las E6013 2.6mm (70 kg)</span>
                    </div>
                    <span class="text-xs text-slate-400">07 Des 2026 &bull; Andi Pratama, S.T.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
