@extends('layouts.app')

@section('title', 'Permintaan Barang')
@section('page-title', 'Permintaan Barang')

@php $isPanitia = in_array($activeRole ?? 'super_admin', ['pegawai', 'panitia'], true); @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Permintaan Barang (Form 3)" description="Ajukan permintaan barang ke gudang berdasarkan rencana pelatihan atau kebutuhan umum.">
        <x-slot:actions>
            <a href="{{ route('requests.create') }}" class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Ajukan Permintaan</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="requests-table-body">
            <input id="filter-req-search" data-filter-search type="text" placeholder="Cari kegiatan, pemohon, atau bagian..."
                class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-req-jenis" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Jenis</option>
                    <option value="Pelatihan">Kegiatan Pelatihan</option>
                    <option value="Umum">Keperluan Umum</option>
                </select>
                <select id="filter-req-status" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Status</option>
                    <option value="Draft">Draft</option>
                    <option value="Diajukan">Diajukan</option>
                    <option value="Diproses">Diproses</option>
                    <option value="Sebagian Diambil">Sebagian Diambil</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Kegiatan / Program</th>
                        <th class="px-5 py-3">Terpenuhi</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="requests-table-body" class="divide-y divide-slate-100">
                    @forelse($requests as $req)
                    @php
                    $totReq = (int) ($req->items_sum_requested_qty ?? 0);
                    $totFul = (int) ($req->items_sum_fulfilled_qty ?? 0);
                    @endphp
                    <tr data-filter-row class="hover:bg-slate-50/60">
                        <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $req->request_date->format('d M Y') }}</td>
                        <td class="px-5 py-3.5">
                            <a href="{{ route('requests.show', ['code' => $req->code]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $req->activity?->nama ?? $req->keperluan }}</a>
                            <p class="text-xs text-slate-400">{{ $req->requester_name }} ({{ $req->bagian }})</p>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-600">{{ $totFul }} / {{ $totReq }} unit ({{ $req->items_count }} item)</td>
                        <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$req->status" /></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('requests.show', ['code' => $req->code]) }}" class="tbl-btn tbl-btn-neutral">Detail</a>
                                @if(!$isPanitia && in_array($req->status, ['diajukan', 'diproses', 'sebagian'], true))
                                <a href="{{ route('issues.create', ['request' => $req->code]) }}" class="tbl-btn tbl-btn-primary">Keluarkan</a>
                                @endif
                                @if(in_array($req->status, ['draft', 'diajukan'], true) && $totFul === 0)
                                <form method="POST" action="{{ route('requests.destroy', ['code' => $req->code]) }}" class="inline" onsubmit="return confirm('Hapus permintaan {{ $req->code }}?')">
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
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada permintaan barang.</td>
                    </tr>
                    @endforelse
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada permintaan yang sesuai filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="$requests->count() ? 1 : 0" :to="min(20, $requests->count())" :total="$requests->count()" />
    </div>
</div>
@endsection