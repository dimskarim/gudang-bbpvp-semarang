@extends('layouts.app')

@section('title', 'Detail Permintaan ' . $code)
@section('page-title', 'Permintaan Barang / ' . $code)

@php $isPanitia = ($activeRole ?? 'super_admin') === 'panitia'; @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Detail Permintaan — {{ $code }}" description="Pantau status pemenuhan, sisa permintaan, dan riwayat pengambilannya.">
        <x-slot:actions>
            <a href="{{ route('requests.index') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 print:hidden">&larr; Kembali</a>
            <button type="button" data-print-page class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 print:hidden">Cetak</button>
            @if(!$isPanitia)
                <a href="{{ route('issues.create', ['request' => $code]) }}" class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700 print:hidden">Keluarkan Sisa</a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Kiri (2/3): 1 Card Terpadu -->
        <div class="lg:col-span-2 overflow-hidden rounded-xl border border-slate-200/80 bg-white">
            <div class="p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Informasi Permintaan</h3>
                    <x-status-badge status="sebagian" />
                </div>
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-500">Nomor Permintaan</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $code }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Tanggal</dt><dd>07 Desember 2026</dd></div>
                    <div><dt class="text-xs text-slate-500">Pemohon / Bagian</dt><dd>Andi Pratama &bull; Kejuruan Teknik Las</dd></div>
                    <div><dt class="text-xs text-slate-500">Jenis &amp; Kegiatan</dt><dd>Pelatihan &bull; Las SMAW 3G Angkatan II</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Keperluan</dt><dd>Bahan praktik pengelasan posisi 3G minggu ke-2</dd></div>
                </dl>
            </div>

            <div class="border-t border-slate-100">
                <div class="bg-slate-50/50 border-b border-slate-100 px-6 py-3">
                    <h3 class="text-xs font-semibold text-slate-600">Barang Diminta &amp; Sisa</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="text-left text-xs font-medium text-slate-500">
                            <tr>
                                <th class="w-16 px-6 py-3">Nomor</th>
                                <th class="px-6 py-3">Barang</th>
                                <th class="px-6 py-3">Diminta</th>
                                <th class="px-6 py-3">Diambil</th>
                                <th class="px-6 py-3">Sisa</th>
                                <th class="px-6 py-3">Stok Gudang</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="px-6 py-3.5 tabular-nums text-slate-500">1</td>
                                <td class="px-6 py-3.5 font-medium text-slate-900">Elektroda Las E6013 2.6mm</td>
                                <td class="px-6 py-3.5 tabular-nums">100 kg</td>
                                <td class="px-6 py-3.5 tabular-nums font-medium text-emerald-700">70 kg</td>
                                <td class="px-6 py-3.5 tabular-nums font-semibold text-amber-700">30 kg</td>
                                <td class="px-6 py-3.5 tabular-nums text-emerald-700">135 kg</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="border-t border-slate-100">
                <div class="bg-slate-50/50 border-b border-slate-100 px-6 py-3">
                    <h3 class="text-xs font-semibold text-slate-600">Riwayat Pengambilan</h3>
                </div>
                <div class="flex items-center justify-between px-6 py-3.5 text-sm">
                    <div>
                        <a href="{{ route('issues.show', ['code' => 'ISS-2026-0031']) }}" class="font-medium text-brand-600 hover:underline">ISS-2026-0031</a>
                        <span class="text-slate-500"> &bull; Dikeluarkan 70 kg pada 07 Des 2026</span>
                    </div>
                    <x-status-badge status="diposting" />
                </div>
            </div>
        </div>

        <!-- Kanan (1/3): 1 Card Dokumen & Opsi Pembatalan -->
        <div class="rounded-xl border border-slate-200/80 bg-white h-fit divide-y divide-slate-100">
            <div class="px-5 py-4">
                <h3 class="text-sm font-semibold text-slate-900">Dokumen &amp; Status</h3>
            </div>

            <div class="px-5 py-4 space-y-2 text-sm">
                <div class="flex items-center justify-between">
                    <span class="font-medium text-slate-800">Permohonan Pengambilan</span>
                    <x-status-badge status="tersedia" />
                </div>
                <div class="flex items-center justify-between text-xs text-slate-400">
                    <span>Permohonan_Las_038.pdf</span>
                    <a href="{{ route('documents.index') }}" class="font-medium text-brand-600 hover:underline">Lihat</a>
                </div>
            </div>

            @if(!$isPanitia)
                <div class="px-5 py-4 print:hidden">
                    <p class="text-xs text-slate-500">Jika sisa permintaan (30 kg) tidak jadi diambil, tutup sisa melalui pembatalan terkendali.</p>
                    <button type="button" data-modal-open="modal-batal-permintaan" class="mt-2.5 text-xs font-medium text-rose-600 hover:underline">
                        Ajukan Pembatalan Sisa &rarr;
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<x-modal id="modal-batal-permintaan" title="Pembatalan Permintaan Terkendali">
    <form class="space-y-4">
        <x-alert type="warning">Hanya sisa permintaan yang belum diambil (30 kg) yang dapat dibatalkan. Pengambilan yang sudah diposting tetap tercatat di stok.</x-alert>
        <div>
            <label class="block text-xs font-medium text-slate-700">Alasan Pembatalan *</label>
            <textarea rows="3" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Cantumkan alasan pembatalan sisa permintaan..."></textarea>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-batal-permintaan" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600">Tutup</button>
            <button type="button" data-demo-action="Pembatalan sisa permintaan dicatat ke catatan aktivitas (simulasi UI)." data-close-modal="modal-batal-permintaan" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white">Konfirmasi Batal</button>
        </div>
    </form>
</x-modal>
@endsection
