@extends('layouts.app')

@section('title', 'Detail Permintaan ' . $matRequest->code)
@section('page-title', 'Permintaan Barang / ' . $matRequest->code)

@php
$isPanitia = in_array($activeRole ?? 'super_admin', ['pegawai', 'panitia'], true);
$totalDiminta = (int) $matRequest->items->sum('requested_qty');
$totalDipenuhi = (int) $matRequest->items->sum('fulfilled_qty');
$totalSisa = max(0, $totalDiminta - $totalDipenuhi);
$pct = $totalDiminta > 0 ? min(100, (int) round(($totalDipenuhi / $totalDiminta) * 100)) : 0;
@endphp

@section('content')
<div class="space-y-6">
    @if($isPanitia)
    <!-- Header Portal Pegawai (Tema Biru Bersih) -->
    <div class="overflow-hidden rounded-2xl border border-blue-200/80 bg-gradient-to-br from-brand-700 via-brand-600 to-indigo-700 p-6 text-white shadow-sm print:hidden">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2.5">
                    <x-status-badge :status="$matRequest->status" />
                </div>
                <h1 class="text-xl font-bold tracking-tight text-white sm:text-2xl">
                    {{ $matRequest->activity?->nama ?? $matRequest->keperluan }}
                </h1>
                <p class="text-sm text-blue-100/90">
                    {{ $matRequest->requester_name }} ({{ $matRequest->bagian }})
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:items-end">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('requests.index') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-white/25 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                        <span>Kembali</span>
                    </a>
                    <button type="button" data-print-page
                        class="inline-flex items-center gap-1.5 rounded-xl border border-white/25 bg-white/10 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                        </svg>
                        <span>Cetak Form 3</span>
                    </button>
                    @if($matRequest->status === 'draft')
                    <form method="POST" action="{{ route('requests.submit', ['code' => $matRequest->code]) }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-white px-4 py-2 text-xs font-semibold text-brand-700 shadow-sm transition hover:bg-blue-50">
                            Ajukan ke Gudang
                        </button>
                    </form>
                    @endif
                    @if(in_array($matRequest->status, ['draft', 'diajukan'], true) && $totalDipenuhi === 0 && $matRequest->issues->isEmpty())
                    <form method="POST" action="{{ route('requests.destroy', ['code' => $matRequest->code]) }}" class="inline" onsubmit="return confirm('Hapus permintaan {{ $matRequest->code }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-rose-300/60 bg-rose-500/20 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-rose-500/40">
                            Hapus
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @else
    <x-page-header title="Detail Permintaan - {{ $matRequest->code }}" description="Pantau status pemenuhan, sisa permintaan, dan riwayat pengambilannya.">
        <x-slot:actions>
            <a href="{{ route('requests.index') }}" class="btn btn-secondary print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>
            <button type="button" data-print-page class="btn btn-secondary print:hidden">Cetak Form 3</button>
            @if($matRequest->status === 'draft')
            <form method="POST" action="{{ route('requests.submit', ['code' => $matRequest->code]) }}" class="inline print:hidden">
                @csrf
                <button type="submit" class="btn btn-primary">Ajukan ke Gudang</button>
            </form>
            @elseif(in_array($matRequest->status, ['diajukan', 'diproses', 'sebagian'], true))
            <a href="{{ route('issues.create', ['request' => $matRequest->code]) }}" class="btn btn-primary print:hidden">Serahkan &amp; Buat BA</a>
            @endif
            @if(in_array($matRequest->status, ['draft', 'diajukan'], true) && $totalDipenuhi === 0 && $matRequest->issues->isEmpty())
            <form method="POST" action="{{ route('requests.destroy', ['code' => $matRequest->code]) }}" class="inline print:hidden" onsubmit="return confirm('Hapus permintaan {{ $matRequest->code }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
            @endif
        </x-slot:actions>
    </x-page-header>
    @endif

    <!-- Card Utama: Informasi & Daftar Barang (Full Width, Lega & Bersih) -->
    <div class="overflow-hidden rounded-2xl border {{ $isPanitia ? 'border-blue-100' : 'border-slate-200/80' }} bg-white shadow-sm">
        <div class="border-b border-slate-100 px-6 py-5">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-sm font-semibold text-slate-900">Informasi Permintaan (Form 3)</h3>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500 tabular-nums">Sisa belum diambil: <strong class="text-slate-800">{{ $totalSisa }} unit</strong></span>
                </div>
            </div>
            <dl class="grid grid-cols-1 gap-x-6 gap-y-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <dt class="text-xs font-medium text-slate-400">Nomor Permintaan</dt>
                    <dd class="mt-0.5 font-semibold tabular-nums text-slate-900">{{ $matRequest->code }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-400">Tanggal Pengajuan</dt>
                    <dd class="mt-0.5 font-medium text-slate-800">{{ $matRequest->request_date->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-400">Pemohon &amp; Bagian</dt>
                    <dd class="mt-0.5 font-medium text-slate-800">{{ $matRequest->requester_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-slate-400">Kegiatan / Jenis</dt>
                    <dd class="mt-0.5 font-medium text-slate-800">{{ $matRequest->activity?->nama ?? 'Keperluan Umum' }}</dd>
                </div>
                <div class="sm:col-span-2 lg:col-span-4">
                    <dt class="text-xs font-medium text-slate-400">Catatan Keperluan</dt>
                    <dd class="mt-0.5 text-slate-700">{{ $matRequest->keperluan }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/50 px-6 py-3">
            <h3 class="text-xs font-semibold text-slate-600">Daftar Barang Diminta ({{ $matRequest->items->count() }} item)</h3>
            <span class="text-xs tabular-nums text-slate-500">Total: {{ $totalDipenuhi }} / {{ $totalDiminta }} unit terpenuhi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="text-left text-xs font-semibold text-slate-500">
                    <tr>
                        <th class="w-14 px-6 py-3">No</th>
                        <th class="px-6 py-3">Barang &amp; Spesifikasi</th>
                        <th class="px-6 py-3 text-right">Diminta</th>
                        <th class="px-6 py-3 text-right">Dipenuhi</th>
                        <th class="px-6 py-3 text-right">Sisa</th>
                        <th class="px-6 py-3 text-right">Stok</th>
                        <th class="px-6 py-3">Satuan</th>
                        <th class="px-6 py-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($matRequest->items as $it)
                    @php
                    $sisa = $it->remainingQty();
                    $stok = (int) ($stocks[$it->item_id] ?? 0);
                    @endphp
                    <tr class="hover:bg-slate-50/60">
                        <td class="whitespace-nowrap px-6 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                        <td class="px-6 py-3.5">
                            <p class="font-medium text-slate-900">{{ $it->item->nama }}</p>
                            @if(!empty($it->item->spek) && $it->item->spek !== '-')
                            <p class="text-xs text-slate-400">{{ $it->item->spek }}</p>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-6 py-3.5 text-right tabular-nums text-slate-700">{{ $it->requested_qty }}</td>
                        <td class="whitespace-nowrap px-6 py-3.5 text-right tabular-nums font-semibold text-emerald-700">{{ $it->fulfilled_qty }}</td>
                        <td class="whitespace-nowrap px-6 py-3.5 text-right tabular-nums font-semibold {{ $sisa > 0 ? 'text-amber-600' : 'text-slate-400' }}">{{ $sisa }}</td>
                        <td class="whitespace-nowrap px-6 py-3.5 text-right tabular-nums text-slate-600">{{ $stok }}</td>
                        <td class="whitespace-nowrap px-6 py-3.5 text-slate-600">{{ $it->item->unit?->simbol ?? '-' }}</td>
                        <td class="px-6 py-3.5 text-slate-500">{{ $it->ket ?: '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pengesahan Form 3 (Muncul saat Cetak) -->
        <div class="border-t border-slate-100 px-6 py-6 hidden print:grid grid-cols-3 gap-6 text-center text-xs text-slate-600">
            <div>
                <p>Yang Mengajukan,</p>
                <div class="h-14"></div>
                <p class="font-semibold text-slate-900 underline">{{ $matRequest->requester_name }}</p>
            </div>
            <div>
                <p>Mengetahui (Subkoor),</p>
                <div class="h-14"></div>
                <p class="font-semibold text-slate-900 underline">Wahid Sholihul Amal, S.H.I.</p>
                <p>NIP. 198803192015031003</p>
            </div>
            <div>
                <p>Yang Menyerahkan,</p>
                <div class="h-14"></div>
                <p class="font-semibold text-slate-900 underline">Jumadi</p>
                <p>NIP. 197806082009011011</p>
            </div>
            <div class="col-span-3 pt-2">
                <p>Menyetujui (Kabag Umum),</p>
                <div class="h-14"></div>
                <p class="font-semibold text-slate-900 underline">Arne Saputra, S.T., M.M.</p>
                <p>NIP. 198605232009011006</p>
            </div>
        </div>
    </div>

    <!-- Baris Bawah: Riwayat Pengambilan & Dokumen Terkait (Seimbang 2 Kolom) -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 print:hidden">
        <div class="overflow-hidden rounded-2xl border {{ $isPanitia ? 'border-blue-100' : 'border-slate-200/80' }} bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-4">
                <h3 class="text-sm font-semibold text-slate-900">Riwayat Pengambilan Barang</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($matRequest->issues as $iss)
                <div class="flex items-center justify-between gap-3 px-6 py-3.5 text-sm">
                    <div class="min-w-0">
                        @if(!$isPanitia)
                        <a href="{{ route('issues.show', ['code' => $iss->code]) }}" class="font-semibold text-brand-600 hover:underline">{{ $iss->code }}</a>
                        @else
                        <span class="font-semibold text-slate-800">{{ $iss->code }}</span>
                        @endif
                        <p class="text-xs text-slate-500">Diambil {{ $iss->items->count() }} item pada {{ $iss->issue_date->format('d M Y') }}</p>
                    </div>
                    <x-status-badge :status="$iss->status" />
                </div>
                @empty
                <div class="px-6 py-6 text-center text-xs text-slate-400">Belum ada pengambilan barang untuk permintaan ini.</div>
                @endforelse
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border {{ $isPanitia ? 'border-blue-100' : 'border-slate-200/80' }} bg-white shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                    <h3 class="text-sm font-semibold text-slate-900">Dokumen &amp; Status</h3>
                    @if(!$isPanitia)
                    <a href="{{ route('documents.index') }}" class="text-xs font-medium text-brand-600 hover:underline">Kelola Berkas</a>
                    @endif
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($documents as $doc)
                    <div class="flex items-center justify-between gap-3 px-6 py-3.5 text-sm">
                        <span class="font-medium text-slate-700">{{ $doc->doc_type }}</span>
                        <x-status-badge :status="$doc->status" />
                    </div>
                    @empty
                    <div class="px-6 py-6 text-center text-xs text-slate-400">Belum ada berkas terlampir.</div>
                    @endforelse
                </div>
            </div>

            @if(!$isPanitia && in_array($matRequest->status, ['diajukan', 'diproses', 'sebagian'], true))
            <div class="border-t border-slate-100 bg-slate-50/50 px-6 py-4 flex items-center justify-between gap-3">
                <p class="text-xs text-slate-500">Tutup sisa permintaan jika tidak jadi diambil.</p>
                <button type="button" data-modal-open="modal-batal-permintaan" class="shrink-0 text-xs font-semibold text-rose-600 hover:underline">
                    Ajukan Pembatalan Sisa
                </button>
            </div>
            @endif
        </div>
    </div>
</div>

@if(!$isPanitia)
<x-modal id="modal-batal-permintaan" title="Pembatalan Permintaan Terkendali">
    <form method="POST" action="{{ route('requests.cancel', ['code' => $matRequest->code]) }}" class="space-y-4">
        @csrf
        <x-alert type="warning">Hanya sisa permintaan yang belum diambil yang dapat dibatalkan. Pengambilan yang sudah diposting tetap tercatat di stok.</x-alert>
        <div>
            <label class="block text-xs font-medium text-slate-700">Alasan Pembatalan *</label>
            <textarea name="cancel_reason" rows="3" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Cantumkan alasan pembatalan sisa permintaan..."></textarea>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-batal-permintaan" class="btn btn-secondary">Tutup</button>
            <button type="submit" class="btn btn-danger">Konfirmasi Batal</button>
        </div>
    </form>
</x-modal>
@endif
@endsection