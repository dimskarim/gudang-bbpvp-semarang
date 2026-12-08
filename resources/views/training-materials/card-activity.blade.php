@extends('layouts.app')

@section('title', 'Kartu Bahan Kegiatan ' . $code)
@section('page-title', 'Rencana Bahan / Kartu Kegiatan')

@section('content')
<div class="space-y-6">
    <x-page-header title="Kartu Bahan Kegiatan (Form 2 &amp; Form 4) - {{ $code }}" description="Pantau rencana kebutuhan, barang masuk/keluar (Form 2), serta sisa bahan kegiatan kondisi Baik/Rusak/Usang (Form 4).">
        <x-slot:actions>
            <a href="{{ route('training-materials.index') }}" class="btn btn-secondary print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
            <button type="button" data-print-page class="btn btn-primary print:hidden">Cetak Kartu &amp; Sisa</button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="p-6">
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <div><dt class="text-xs text-slate-500">Nomor SP / Kode Kegiatan</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $excelSp['nomor_sp'] ?? $code }}</dd></div>
                <div><dt class="text-xs text-slate-500">Program / Kegiatan</dt><dd class="font-medium text-slate-900">{{ $excelSp['pekerjaan'] ?? 'Pengadaan ATK LSP' }}</dd></div>
                <div><dt class="text-xs text-slate-500">Kejuruan &amp; Unit Kerja</dt><dd>{{ $excelSp['bagian'] ?? 'LSP' }} ({{ $excelSp['unit_kerja'] ?? 'BBPVP Semarang' }})</dd></div>
                <div><dt class="text-xs text-slate-500">Yang Mengajukan / Kajur</dt><dd>Nur Tri Anggraini, S.Pd.</dd></div>
            </dl>
        </div>

        <div class="border-t border-slate-100">
            <div class="bg-slate-50/50 border-b border-slate-100 px-6 py-3">
                <h3 class="text-xs font-semibold text-slate-600">Kartu Bahan Pelatihan (Form 2) &amp; Kondisi Sisa (Form 4)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-16 px-6 py-3">Nomor</th>
                            <th class="px-6 py-3">Nama Produk</th>
                            <th class="px-6 py-3">Spesifikasi</th>
                            <th class="px-6 py-3 text-right">Stok Awal</th>
                            <th class="px-6 py-3">Satuan</th>
                            <th class="px-6 py-3 text-right">Masuk</th>
                            <th class="px-6 py-3 text-right">Keluar</th>
                            <th class="px-6 py-3 text-right">Stok Akhir</th>
                            <th class="px-6 py-3">Kondisi Sisa (Form 4)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($items as $it)
                            <tr>
                                <td class="px-6 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-3.5 font-medium text-slate-900">{{ $it['nama'] }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $it['spek'] }}</td>
                                <td class="px-6 py-3.5 text-right tabular-nums">0</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $it['satuan'] }}</td>
                                <td class="px-6 py-3.5 text-right tabular-nums font-medium text-emerald-700">{{ $it['jumlah'] }}</td>
                                <td class="px-6 py-3.5 text-right tabular-nums font-medium text-rose-600">{{ $it['jumlah'] }}</td>
                                <td class="px-6 py-3.5 text-right tabular-nums font-semibold text-slate-900">0</td>
                                <td class="px-6 py-3.5 whitespace-nowrap text-xs text-slate-500">Baik: 0 | Rusak: 0 | Usang: 0</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="border-t border-slate-100 px-6 py-5 hidden print:grid grid-cols-2 gap-8 text-center text-xs text-slate-600">
            <div>
                <p>Ketua Jurusan / Instruktur,</p>
                <div class="h-14"></div>
                <p class="font-semibold text-slate-900 underline">Dwi Nugroho Susanto, S.T.</p>
                <p>NIP. 197801262009011007</p>
            </div>
            <div>
                <p>Operator BMN,</p>
                <div class="h-14"></div>
                <p class="font-semibold text-slate-900 underline">Debi Hartanti, S.Pd.</p>
                <p>NIP. 198312252015032001</p>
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
                        <span class="text-slate-500"> - Pengadaan ATK LSP (34 item, 108 unit)</span>
                    </div>
                    <span class="text-xs text-slate-400">24 Feb 2026 - Nur Tri Anggraini, S.Pd.</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
