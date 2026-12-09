@extends('layouts.app')

@section('title', 'Kartu Bahan Kegiatan ' . $activity->kode)
@section('page-title', 'Rencana Bahan / Kartu Kegiatan')

@section('content')
<div class="space-y-6">
    <x-page-header title="Kartu Bahan Kegiatan (Form 2 &amp; Form 4) - {{ $activity->kode }}" description="Pantau rencana kebutuhan, barang masuk/keluar (Form 2), serta sisa bahan kegiatan kondisi Baik/Rusak/Usang (Form 4).">
        <x-slot:actions>
            <a href="{{ route('training-materials.index', ['activity' => $activity->kode]) }}" class="btn btn-secondary print:hidden">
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
                <div><dt class="text-xs text-slate-500">Nomor SP / Kode Kegiatan</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $activity->nomor_sp ?? $activity->kode }}</dd></div>
                <div><dt class="text-xs text-slate-500">Program / Kegiatan</dt><dd class="font-medium text-slate-900">{{ $activity->nama }}</dd></div>
                <div><dt class="text-xs text-slate-500">Kejuruan &amp; Unit Kerja</dt><dd>{{ $activity->kejuruan ?? '-' }} ({{ $activity->lokasi ?? 'BBPVP Semarang' }})</dd></div>
                <div><dt class="text-xs text-slate-500">Yang Mengajukan / Kajur</dt><dd>{{ $activity->pj ?? '-' }}</dd></div>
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
                            <th class="px-6 py-3">Kode Barang</th>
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
                        @php
                            $receiptQtyByItem = $spReceipts->flatMap->items->groupBy('item_id')->map->sum('qty');
                        @endphp
                        @forelse($materials as $m)
                            @php
                                $masukQty = (int) ($receiptQtyByItem[$m->item_id] ?? $m->planned_qty);
                                $akhir = max(0, $masukQty - $m->used_qty);
                            @endphp
                            <tr>
                                <td class="px-6 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-3.5 tabular-nums text-xs text-slate-500">{{ $m->item->kode }}</td>
                                <td class="px-6 py-3.5 font-medium text-slate-900">{{ $m->item->nama }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $m->item->spek ?? '-' }}</td>
                                <td class="px-6 py-3.5 text-right tabular-nums">0</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $m->item->unit?->simbol ?? '-' }}</td>
                                <td class="px-6 py-3.5 text-right tabular-nums font-medium text-emerald-700">{{ $masukQty }}</td>
                                <td class="px-6 py-3.5 text-right tabular-nums font-medium text-rose-600">{{ $m->used_qty }}</td>
                                <td class="px-6 py-3.5 text-right tabular-nums font-semibold text-slate-900">{{ $akhir }}</td>
                                <td class="px-6 py-3.5 whitespace-nowrap text-xs text-slate-500">Baik: {{ $m->sisa_baik }} | Rusak: {{ $m->sisa_rusak }} | Usang: {{ $m->sisa_usang }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="px-6 py-6 text-center text-slate-400">Belum ada bahan tercatat untuk kegiatan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="border-t border-slate-100 px-6 py-5 hidden print:grid grid-cols-2 gap-8 text-center text-xs text-slate-600">
            <div>
                <p>Ketua Jurusan / Instruktur,</p>
                <div class="h-14"></div>
                <p class="font-semibold text-slate-900 underline">{{ $activity->pj ?? 'Dwi Nugroho Susanto, S.T.' }}</p>
            </div>
            <div>
                <p>Operator BMN,</p>
                <div class="h-14"></div>
                <p class="font-semibold text-slate-900 underline">{{ $bmnOperator?->nama ?? 'Debi Hartanti, S.Pd.' }}</p>
                <p>NIP. {{ $bmnOperator?->nip ?? '198312252015032001' }}</p>
            </div>
        </div>

        <div class="border-t border-slate-100">
            <div class="bg-slate-50/50 border-b border-slate-100 px-6 py-3">
                <h3 class="text-xs font-semibold text-slate-600">Riwayat Pengambilan Terkait</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($issues as $iss)
                    <div class="flex flex-wrap items-center justify-between gap-2 px-6 py-3.5 text-sm">
                        <div>
                            <a href="{{ route('issues.show', ['code' => $iss->code]) }}" class="font-medium text-brand-600 hover:underline">{{ $iss->code }}</a>
                            <span class="text-slate-500"> - {{ $activity->nama }} ({{ $iss->items_count }} item)</span>
                        </div>
                        <span class="text-xs text-slate-400">{{ $iss->issue_date->format('d M Y') }} - {{ $iss->pihak_pertama_nama }}</span>
                    </div>
                @empty
                    <div class="px-6 py-4 text-xs text-slate-400">Belum ada pengambilan barang untuk kegiatan ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
