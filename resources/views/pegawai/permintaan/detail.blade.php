@extends('layouts.app')

@section('title', 'Detail Permintaan ' . $matRequest->code)
@section('page-title', 'Permintaan Barang / ' . $matRequest->code)

@php $isPanitia = in_array($activeRole ?? 'super_admin', ['pegawai', 'panitia'], true); @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Detail Permintaan - {{ $matRequest->code }}" description="Pantau status pemenuhan, sisa permintaan, dan riwayat pengambilannya.">
        <x-slot:actions>
            <a href="{{ route('requests.index') }}" class="btn btn-secondary print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
            <button type="button" data-print-page class="btn btn-secondary print:hidden">Cetak Form 3</button>
            @if($matRequest->status === 'draft')
                <form method="POST" action="{{ route('requests.submit', ['code' => $matRequest->code]) }}" class="inline print:hidden">
                    @csrf
                    <button type="submit" class="btn btn-primary">Ajukan ke Gudang</button>
                </form>
            @elseif(!$isPanitia && in_array($matRequest->status, ['diajukan', 'diproses', 'sebagian'], true))
                <a href="{{ route('issues.create', ['request' => $matRequest->code]) }}" class="btn btn-primary print:hidden">Serahkan &amp; Buat BA</a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 overflow-hidden rounded-xl border border-slate-200/80 bg-white">
            <div class="p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Informasi Permintaan</h3>
                    <x-status-badge :status="$matRequest->status" />
                </div>
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-500">Nomor Permintaan / No. SP</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $matRequest->code }} / {{ $matRequest->nomor_sp ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Tanggal</dt><dd>{{ $matRequest->request_date->format('d M Y') }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Pemohon / Bagian</dt><dd>{{ $matRequest->requester_name }} ({{ $matRequest->bagian }})</dd></div>
                    <div><dt class="text-xs text-slate-500">Kegiatan</dt><dd>{{ $matRequest->activity?->nama ?? 'Keperluan Umum' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Keperluan</dt><dd>{{ $matRequest->keperluan }}</dd></div>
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
                                <th class="px-6 py-3">Nama Barang</th>
                                <th class="px-6 py-3">Spesifikasi</th>
                                <th class="px-6 py-3 text-right">Jumlah Yang Diminta</th>
                                <th class="px-6 py-3 text-right">Jumlah Yang Dipenuhi</th>
                                <th class="px-6 py-3">Satuan</th>
                                <th class="px-6 py-3 text-right">Sisa</th>
                                <th class="px-6 py-3 text-right">Stok Gudang</th>
                                <th class="px-6 py-3">Ket</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($matRequest->items as $it)
                                @php
                                    $sisa = $it->remainingQty();
                                    $stok = (int) ($stocks[$it->item_id] ?? 0);
                                @endphp
                                <tr>
                                    <td class="px-6 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-3.5 font-medium text-slate-900">{{ $it->item->nama }}</td>
                                    <td class="px-6 py-3.5 text-slate-600">{{ $it->item->spek ?? '-' }}</td>
                                    <td class="px-6 py-3.5 text-right tabular-nums">{{ $it->requested_qty }}</td>
                                    <td class="px-6 py-3.5 text-right tabular-nums font-medium text-emerald-700">{{ $it->fulfilled_qty }}</td>
                                    <td class="px-6 py-3.5 text-slate-600">{{ $it->item->unit?->simbol ?? '-' }}</td>
                                    <td class="px-6 py-3.5 text-right tabular-nums font-semibold {{ $sisa > 0 ? 'text-amber-700' : 'text-slate-700' }}">{{ $sisa }}</td>
                                    <td class="px-6 py-3.5 text-right tabular-nums text-slate-600">{{ $stok }}</td>
                                    <td class="px-6 py-3.5 text-slate-400">{{ $it->ket ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="border-t border-slate-100">
                <div class="bg-slate-50/50 border-b border-slate-100 px-6 py-3">
                    <h3 class="text-xs font-semibold text-slate-600">Riwayat Pengambilan</h3>
                </div>
                @forelse($matRequest->issues as $iss)
                    <div class="flex items-center justify-between px-6 py-3.5 text-sm border-b last:border-b-0 border-slate-100">
                        <div>
                            <a href="{{ route('issues.show', ['code' => $iss->code]) }}" class="font-medium text-brand-600 hover:underline">{{ $iss->code }}</a>
                            <span class="text-slate-500"> - Dikeluarkan {{ $iss->items->count() }} item pada {{ $iss->issue_date->format('d M Y') }}</span>
                        </div>
                        <x-status-badge :status="$iss->status" />
                    </div>
                @empty
                    <div class="px-6 py-4 text-xs text-slate-400">Belum ada pengambilan barang untuk permintaan ini.</div>
                @endforelse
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

        <div class="rounded-xl border border-slate-200/80 bg-white h-fit divide-y divide-slate-100">
            <div class="px-5 py-4">
                <h3 class="text-sm font-semibold text-slate-900">Dokumen &amp; Status</h3>
            </div>

            <div class="px-5 py-4 space-y-2 text-sm">
                @forelse($documents as $doc)
                    <div class="flex items-center justify-between">
                        <span class="font-medium text-slate-800">{{ $doc->doc_type }}</span>
                        <x-status-badge :status="$doc->status" />
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada berkas terlampir.</p>
                @endforelse
                <a href="{{ route('documents.index') }}" class="inline-block text-xs font-medium text-brand-600 hover:underline pt-1">Kelola di Ceklis Berkas</a>
            </div>

            @if(!$isPanitia && in_array($matRequest->status, ['diajukan', 'diproses', 'sebagian'], true))
                <div class="px-5 py-4 print:hidden">
                    <p class="text-xs text-slate-500">Jika sisa permintaan tidak jadi diambil, tutup sisa melalui pembatalan terkendali.</p>
                    <button type="button" data-modal-open="modal-batal-permintaan" class="mt-2.5 text-xs font-medium text-rose-600 hover:underline">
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
