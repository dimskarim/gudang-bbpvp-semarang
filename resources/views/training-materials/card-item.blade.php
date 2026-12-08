@extends('layouts.app')

@section('title', 'Pemakaian Bahan per Barang ' . $code)
@section('page-title', 'Rencana Bahan / Pemakaian Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Pemakaian Bahan per Barang - {{ $code }}" description="Sisa stok gudang saat ini serta daftar kegiatan pelatihan yang menggunakan barang ini.">
        <x-slot:actions>
            <a href="{{ route('training-materials.index') }}" class="btn btn-secondary print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
            <a href="{{ route('stocks.card', ['code' => $code]) }}" class="btn btn-secondary print:hidden">Riwayat Stok</a>
            <button type="button" data-print-page class="btn btn-primary print:hidden">Cetak</button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        @php $curItem = collect($items)->firstWhere('kode', $code) ?? ($items[0] ?? ['kode' => 'BRG-ATK-001', 'nama' => 'Remover stapler', 'spek' => 'SDI', 'kat' => 'Alat Tulis Kantor (ATK)', 'satuan' => 'pcs', 'jumlah' => 3]); @endphp
        <div class="p-6">
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <div><dt class="text-xs text-slate-500">Kode Barang</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $curItem['kode'] }}</dd></div>
                <div><dt class="text-xs text-slate-500">Nama Barang</dt><dd class="font-medium text-slate-900">{{ $curItem['nama'] }} ({{ $curItem['spek'] }})</dd></div>
                <div><dt class="text-xs text-slate-500">Kategori / Satuan</dt><dd>{{ $curItem['kat'] }} / {{ $curItem['satuan'] }}</dd></div>
                <div><dt class="text-xs text-slate-500">Stok Gudang Saat Ini</dt><dd class="font-semibold tabular-nums text-slate-700">0 {{ $curItem['satuan'] }}</dd></div>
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
                                <a href="{{ route('training-materials.card-activity', ['code' => 'KEG-LSP-2026']) }}" class="font-medium text-brand-600 hover:underline">Pengadaan ATK LSP</a>
                                <p class="text-xs text-slate-400">Pengambilan: 24 Feb 2026</p>
                            </td>
                            <td class="px-6 py-3.5 tabular-nums">{{ $curItem['jumlah'] }} {{ $curItem['satuan'] }}</td>
                            <td class="px-6 py-3.5 tabular-nums font-medium text-emerald-700">{{ $curItem['jumlah'] }} {{ $curItem['satuan'] }}</td>
                            <td class="px-6 py-3.5 tabular-nums font-semibold text-emerald-700">0 {{ $curItem['satuan'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
