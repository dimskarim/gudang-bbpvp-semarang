@extends('layouts.app')

@section('title', 'Detail Rencana Bahan - ' . $activity->nama)
@section('page-title', 'Rencana Bahan / Detail Pengajuan')

@php $isPanitia = in_array($activeRole ?? 'super_admin', ['pegawai', 'panitia'], true); @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="{{ $activity->nama }}" description="Daftar kebutuhan bahan pelatihan berdasarkan barang (Form 1) untuk pengajuan kegiatan ini.">
        <x-slot:actions>
            <a href="{{ route('training-materials.index') }}" class="btn btn-secondary print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
            <button type="button" data-modal-open="modal-sisa-bahan" class="btn btn-secondary print:hidden">Lapor Sisa (Form 4)</button>
            <a href="{{ route('training-materials.card-activity', ['code' => $activity->kode]) }}" class="btn btn-secondary print:hidden">Kartu Bahan (Form 2)</a>
            <button type="button"
                data-modal-create="{{ json_encode(['modalId' => 'modal-kebutuhan-bahan', 'formId' => 'form-rencana-bahan', 'action' => route('training-materials.store-plan'), 'fields' => ['kegiatan_nama' => $activity->nama]]) }}"
                class="btn btn-primary print:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Bahan</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="grid grid-cols-1 gap-4 border-b border-slate-100 bg-slate-50/40 px-5 py-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <p class="text-xs text-slate-500">Kode Kegiatan / SP</p>
                <p class="font-semibold tabular-nums text-slate-900">{{ $activity->nomor_sp ?? $activity->kode }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">Bagian / Kejuruan</p>
                <p class="font-medium text-slate-900">{{ $activity->kejuruan ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">Yang Mengajukan / Kajur</p>
                <p class="font-medium text-slate-900">{{ $activity->pj ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">Total Item Direncanakan</p>
                <p class="font-semibold tabular-nums text-slate-900">{{ $materials->count() }} jenis ({{ (int) $materials->sum('planned_qty') }} unit)</p>
            </div>
        </div>

        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="materials-table-body">
            <input data-filter-search type="text" placeholder="Cari nama atau spesifikasi barang..."
                class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">
            @if(!$isPanitia)
            <a href="{{ route('receipts.create') }}" class="text-xs font-medium text-brand-600 hover:underline print:hidden">Catat Barang Masuk SP &rarr;</a>
            @else
            <a href="{{ route('requests.create') }}" class="text-xs font-medium text-brand-600 hover:underline print:hidden">Ajukan Permintaan (Form 3) &rarr;</a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Barang</th>
                        <th class="px-5 py-3">Spesifikasi</th>
                        <th class="px-5 py-3 text-right">Jumlah</th>
                        <th class="px-5 py-3">Satuan</th>
                        <th class="px-5 py-3">Sisa Kebutuhan</th>
                        <th class="px-5 py-3">Ket</th>
                        <th class="px-5 py-3 text-right print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody id="materials-table-body" class="divide-y divide-slate-100">
                    @forelse($materials as $row)
                    @php $sisa = max(0, $row->planned_qty - $row->used_qty); @endphp
                    <tr data-filter-row class="hover:bg-slate-50/60">
                        <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3.5">
                            <a href="{{ route('training-materials.card-item', ['code' => $row->item->kode]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $row->item->nama }}</a>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $row->item->spek ?? '-' }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-slate-700">{{ $row->planned_qty }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $row->item->unit?->simbol ?? '-' }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <span class="font-semibold tabular-nums {{ $sisa === 0 ? 'text-emerald-700' : 'text-amber-700' }}">
                                {{ $sisa }} {{ $row->item->unit?->simbol ?? '' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-500">{{ $row->ket ?? '-' }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right print:hidden">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('training-materials.card-item', ['code' => $row->item->kode]) }}" class="tbl-btn tbl-btn-neutral">Pemakaian</a>
                                <button type="button"
                                    data-plan-edit
                                    data-modal-edit="{{ json_encode([
                                        'modalId' => 'modal-kebutuhan-bahan',
                                        'formId' => 'form-rencana-bahan',
                                        'action' => route('training-materials.store-plan'),
                                        'method' => 'POST',
                                        'fields' => [
                                            'kegiatan_nama' => $activity->nama,
                                            'recorded_at' => optional($row->recorded_at)->toDateString() ?? date('Y-m-d'),
                                            'items[0][item_id]' => $row->item_id,
                                            'items[0][planned_qty]' => $row->planned_qty,
                                            'items[0][ket]' => $row->ket,
                                        ]
                                    ]) }}"
                                    class="tbl-btn tbl-btn-primary">Ubah</button>
                                @if($row->used_qty == 0)
                                <form method="POST" action="{{ route('training-materials.destroy-material', $row) }}" class="inline" onsubmit="return confirm('Hapus {{ $row->item->nama }} dari rencana bahan?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tbl-btn tbl-btn-danger">Hapus</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-sm text-slate-400">Belum ada rencana kebutuhan bahan untuk kegiatan ini. Klik "Tambah Bahan" untuk menyusun Form 1.</td>
                    </tr>
                    @endforelse
                    <tr data-filter-empty class="hidden">
                        <td colspan="8" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada barang yang cocok.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination target="materials-table-body" :perPage="20" :from="$materials->count() ? 1 : 0" :to="min(20, $materials->count())" :total="$materials->count()" />
    </div>
</div>

@include('pegawai.bahan-pelatihan.partials._modal-rencana', ['defaultActivity' => $activity])
@include('pegawai.bahan-pelatihan.partials._modal-sisa', ['defaultActivity' => $activity])
@endsection
