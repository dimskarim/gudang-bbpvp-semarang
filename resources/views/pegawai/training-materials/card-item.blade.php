@extends('layouts.app')

@section('title', 'Pemakaian Bahan per Barang ' . $item->kode)
@section('page-title', 'Rencana Bahan / Pemakaian Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Pemakaian Bahan per Barang - {{ $item->kode }}" description="Sisa stok gudang saat ini serta daftar kegiatan pelatihan yang menggunakan barang ini.">
        <x-slot:actions>
            <a href="{{ route('training-materials.index') }}" class="btn btn-secondary print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
            <a href="{{ route('stocks.card', ['code' => $item->kode]) }}" class="btn btn-secondary print:hidden">Riwayat Stok</a>
            <button type="button" data-print-page class="btn btn-primary print:hidden">Cetak</button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="p-6">
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <div><dt class="text-xs text-slate-500">Kode Barang</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $item->kode }}</dd></div>
                <div><dt class="text-xs text-slate-500">Nama Barang</dt><dd class="font-medium text-slate-900">{{ $item->nama }} ({{ $item->spek }})</dd></div>
                <div><dt class="text-xs text-slate-500">Kategori / Satuan</dt><dd>{{ $item->category?->nama }} / {{ $item->unit?->simbol }}</dd></div>
                <div><dt class="text-xs text-slate-500">Stok Gudang Saat Ini</dt><dd class="font-semibold tabular-nums text-slate-700">{{ $stockQty }} {{ $item->unit?->simbol }}</dd></div>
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
                        @forelse($usages as $u)
                            <tr>
                                <td class="px-6 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-3.5">
                                    <a href="{{ route('training-materials.card-activity', ['code' => $u->activity->kode]) }}" class="font-medium text-brand-600 hover:underline">{{ $u->activity->nama }}</a>
                                    <p class="text-xs text-slate-400">Kejuruan: {{ $u->activity->kejuruan }}</p>
                                </td>
                                <td class="px-6 py-3.5 tabular-nums">{{ $u->planned_qty }} {{ $item->unit?->simbol }}</td>
                                <td class="px-6 py-3.5 tabular-nums font-medium text-emerald-700">{{ $u->used_qty }} {{ $item->unit?->simbol }}</td>
                                <td class="px-6 py-3.5 tabular-nums font-semibold text-slate-700">{{ max(0, $u->planned_qty - $u->used_qty) }} {{ $item->unit?->simbol }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-6 text-center text-slate-400">Barang ini belum terdaftar pada kegiatan pelatihan manapun.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
