@extends('layouts.app')

@section('title', 'Detail Permintaan ' . $code)
@section('page-title', 'Permintaan Barang / ' . $code)

@php $isPanitia = ($activeRole ?? 'super_admin') === 'panitia'; @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Detail Permintaan — {{ $code }}" description="Pantau status pemenuhan permintaan, sisa barang yang belum diambil, dan riwayat pengambilan.">
        <x-slot:actions>
            <a href="{{ route('requests.index') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 print:hidden">&larr; Kembali</a>
            <button type="button" data-print-page class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 print:hidden">Cetak Permintaan</button>
            @if(!$isPanitia)
                <a href="{{ route('issues.create', ['request' => $code]) }}" class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700 print:hidden">Proses Pengambilan Sisa</a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <!-- Status Stepper (PRD Bab 10.7) -->
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Alur Status Permintaan</span>
            <x-status-badge status="sebagian" />
        </div>
        <div class="grid grid-cols-2 gap-2 sm:grid-cols-5 text-xs">
            @foreach([
                ['label' => '1. Draft', 'state' => 'done'],
                ['label' => '2. Diajukan', 'state' => 'done'],
                ['label' => '3. Diproses', 'state' => 'done'],
                ['label' => '4. Sebagian Diambil', 'state' => 'current'],
                ['label' => '5. Selesai', 'state' => 'pending'],
            ] as $step)
                <div class="rounded-xl border px-3 py-2 text-center font-semibold {{ $step['state'] === 'done' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : ($step['state'] === 'current' ? 'border-brand-300 bg-brand-50 text-brand-700 ring-1 ring-brand-300' : 'border-slate-200 bg-slate-50 text-slate-400') }}">
                    {{ $step['label'] }}
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <!-- Info Permintaan -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-500">Nomor Permintaan</dt><dd class="font-mono font-bold">{{ $code }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Tanggal</dt><dd>07 Desember 2026</dd></div>
                    <div><dt class="text-xs text-slate-500">Pemohon / Bagian</dt><dd>Andi Pratama &bull; Kejuruan Teknik Las</dd></div>
                    <div><dt class="text-xs text-slate-500">Jenis &amp; Kegiatan</dt><dd>Pelatihan &bull; Las SMAW 3G Angkatan II</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Keperluan</dt><dd>Bahan praktik pengelasan posisi 3G minggu ke-2</dd></div>
                </dl>
            </div>

            <!-- Detail Item & Pemenuhan Parsial -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h3 class="text-sm font-bold text-slate-900">Rincian Barang &amp; Sisa Permintaan</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Barang</th>
                                <th class="px-5 py-3">Diminta</th>
                                <th class="px-5 py-3">Sudah Diambil</th>
                                <th class="px-5 py-3">Sisa Permintaan</th>
                                <th class="px-5 py-3">Stok Gudang</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="px-5 py-3.5 font-semibold">Elektroda Las E6013 2.6mm</td>
                                <td class="px-5 py-3.5">100 kg</td>
                                <td class="px-5 py-3.5 text-emerald-700 font-semibold">70 kg</td>
                                <td class="px-5 py-3.5 font-bold text-amber-700">30 kg</td>
                                <td class="px-5 py-3.5 text-xs font-semibold text-emerald-700">135 kg tersedia</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Riwayat Pengambilan Terkait -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h3 class="text-sm font-bold text-slate-900">Riwayat Pengambilan atas Permintaan Ini</h3>
                </div>
                <div class="p-5 flex items-center justify-between text-sm">
                    <div>
                        <a href="{{ route('issues.show', ['code' => 'ISS-2026-0031']) }}" class="font-mono font-bold text-brand-700 hover:underline">ISS-2026-0031</a>
                        <p class="text-xs text-slate-500">07 Des 2026 &bull; Dikeluarkan 70 kg oleh Siti Rahmawati</p>
                    </div>
                    <x-status-badge status="diposting" />
                </div>
            </div>
        </div>

        <!-- Dokumen & Prosedur Pembatalan Terkendali -->
        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900">Dokumen Permintaan</h3>
                <div class="mt-3 rounded-xl border border-slate-200 p-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold">Permohonan Pengambilan</span>
                        <x-status-badge status="tersedia" />
                    </div>
                    <p class="mt-1.5 text-xs text-slate-500">Permohonan_Las_038.pdf</p>
                </div>
            </div>

            @if(!$isPanitia)
                <div class="rounded-2xl border border-rose-200 bg-rose-50/50 p-5 print:hidden">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-rose-800">Pembatalan Terkendali</h4>
                    <p class="mt-1 text-xs text-rose-700">Permintaan ini sudah memiliki pengambilan parsial (70 kg). Pembatalan sisa memerlukan prosedur khusus.</p>
                    <button type="button" data-modal-open="modal-batal-permintaan" class="mt-3 w-full rounded-xl border border-rose-300 bg-white px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                        Ajukan Pembatalan Sisa
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<x-modal id="modal-batal-permintaan" title="Pembatalan Permintaan Terkendali">
    <form class="space-y-4">
        <x-alert type="warning">Hanya sisa permintaan yang belum diambil (30 kg) yang dapat ditutup/dibatalkan. Pengambilan yang sudah diposting tetap tercatat di stok.</x-alert>
        <div>
            <label class="block text-xs font-semibold text-slate-700">Alasan Pembatalan *</label>
            <textarea rows="3" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" placeholder="Cantumkan alasan pembatalan sisa permintaan..."></textarea>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-batal-permintaan" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Tutup</button>
            <button type="button" data-demo-action="Pembatalan sisa permintaan dicatat ke Audit Trail (simulasi UI)." data-close-modal="modal-batal-permintaan" class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white">Konfirmasi Batal</button>
        </div>
    </form>
</x-modal>
@endsection
