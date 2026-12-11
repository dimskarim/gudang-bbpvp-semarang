@extends('layouts.app')

@section('title', 'Rencana Bahan Pelatihan')
@section('page-title', 'Rencana Bahan Pelatihan')

@php $isPanitia = in_array($activeRole ?? 'super_admin', ['pegawai', 'panitia'], true); @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Rencana Bahan Pelatihan" description="Daftar pengajuan rencana kebutuhan bahan pelatihan (Form 1). Klik Detail untuk melihat rincian daftar barang per pengajuan.">
        <x-slot:actions>
            @if(!$isPanitia)
            <a href="{{ route('receipts.create') }}" class="btn btn-secondary print:hidden">Ke Barang Masuk</a>
            @else
            <a href="{{ route('requests.create') }}" class="btn btn-secondary print:hidden">Ajukan Permintaan</a>
            @endif
            <button type="button"
                data-modal-create="{{ json_encode(['modalId' => 'modal-kebutuhan-bahan', 'formId' => 'form-rencana-bahan', 'action' => route('training-materials.store-plan')]) }}"
                class="btn btn-primary print:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Rencana</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="activities-plan-table-body">
            <input data-filter-search type="text" placeholder="Cari kegiatan, bagian, pengaju, atau SP..."
                class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <select data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="Terpenuhi">Terpenuhi</option>
                <option value="Diproses">Diproses</option>
                <option value="Belum Ada Bahan">Belum Ada Bahan</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Pengajuan / Kegiatan Pelatihan</th>
                        <th class="px-5 py-3">Ringkasan Bahan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody id="activities-plan-table-body" class="divide-y divide-slate-100">
                    @forelse($activities as $act)
                    @php
                        $jenisCount = (int) ($act->materials_count ?? 0);
                        $plannedSum = (int) ($act->materials_sum_planned_qty ?? 0);
                        $usedSum = (int) ($act->materials_sum_used_qty ?? 0);
                        $recordedDate = $act->materials_max_recorded_at
                            ? \Carbon\Carbon::parse($act->materials_max_recorded_at)->format('d M Y')
                            : ($act->tgl ?? '-');

                        if ($jenisCount === 0 || $plannedSum === 0) {
                            $statusLabel = 'Belum Ada Bahan';
                            $statusClass = 'bg-slate-100 text-slate-600';
                        } elseif ($usedSum >= $plannedSum) {
                            $statusLabel = 'Terpenuhi';
                            $statusClass = 'bg-emerald-50 text-emerald-700';
                        } else {
                            $statusLabel = 'Diproses';
                            $statusClass = 'bg-amber-50 text-amber-700';
                        }
                    @endphp
                    <tr data-filter-row class="hover:bg-slate-50/60">
                        <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $recordedDate }}</td>
                        <td class="px-5 py-3.5">
                            <a href="{{ route('training-materials.show', ['code' => $act->kode]) }}" class="font-medium text-slate-900 hover:text-brand-600">
                                {{ $act->nama }}
                            </a>
                            <p class="text-xs text-slate-400">
                                Bagian {{ $act->kejuruan ?? '-' }} - Pengaju: {{ $act->pj ?? '-' }}
                                @if($act->nomor_sp)
                                    | SP: {{ $act->nomor_sp }}
                                @endif
                            </p>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-600">
                            {{ $jenisCount }} jenis ({{ $plannedSum }} unit)
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right print:hidden">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('training-materials.show', ['code' => $act->kode]) }}" class="tbl-btn tbl-btn-primary">Detail</a>
                                <a href="{{ route('training-materials.card-activity', ['code' => $act->kode]) }}" class="tbl-btn tbl-btn-neutral">Kartu Bahan</a>
                                @if(($act->materials_sum_used_qty ?? 0) == 0)
                                <form method="POST" action="{{ route('training-materials.destroy-activity', ['code' => $act->kode]) }}" class="inline" onsubmit="return confirm('Hapus pengajuan rencana bahan {{ $act->nama }}?')">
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
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Belum ada pengajuan rencana bahan pelatihan. Klik "Tambah Rencana" untuk menyusun Form 1.</td>
                    </tr>
                    @endforelse
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada pengajuan rencana bahan yang cocok.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination target="activities-plan-table-body" :perPage="20" :from="$activities->count() ? 1 : 0" :to="min(20, $activities->count())" :total="$activities->count()" />
    </div>
</div>

@include('pegawai.bahan-pelatihan.partials._modal-rencana', ['defaultActivity' => null])
@endsection
