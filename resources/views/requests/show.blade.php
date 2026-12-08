@extends('layouts.app')

@section('title', 'Detail Permintaan ' . $code)
@section('page-title', 'Permintaan Barang / ' . $code)

@php $isPanitia = ($activeRole ?? 'super_admin') === 'panitia'; @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Detail Permintaan - {{ $code }}" description="Pantau status pemenuhan, sisa permintaan, dan riwayat pengambilannya.">
        <x-slot:actions>
            <a href="{{ route('requests.index') }}" class="btn btn-secondary print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
            <button type="button" data-print-page class="btn btn-secondary print:hidden">Cetak Form 3</button>
            @if(!$isPanitia)
                <a href="{{ route('issues.create', ['request' => $code]) }}" class="btn btn-primary print:hidden">Serahkan &amp; Buat BA</a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Kiri (2/3): 1 Card Terpadu -->
        <div class="lg:col-span-2 overflow-hidden rounded-xl border border-slate-200/80 bg-white">
            <div class="p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Informasi Permintaan</h3>
                    <x-status-badge status="selesai" />
                </div>
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-500">Nomor Permintaan / No. SP</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $code }} / {{ $excelSp['nomor_sp'] }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Tanggal</dt><dd>{{ $excelSp['tanggal_pengambilan'] }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Pemohon / Bagian</dt><dd>Nur Tri Anggraini, S.Pd. ({{ $excelSp['bagian'] }})</dd></div>
                    <div><dt class="text-xs text-slate-500">Unit Kerja &amp; Kegiatan</dt><dd>{{ $excelSp['unit_kerja'] }} - {{ $excelSp['pekerjaan'] }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Keperluan</dt><dd>Pengambilan kebutuhan ATK untuk operasional &amp; uji kompetensi LSP</dd></div>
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
                            @foreach($items as $it)
                                <tr>
                                    <td class="px-6 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-3.5 font-medium text-slate-900">{{ $it['nama'] }}</td>
                                    <td class="px-6 py-3.5 text-slate-600">{{ $it['spek'] }}</td>
                                    <td class="px-6 py-3.5 text-right tabular-nums">{{ $it['jumlah'] }}</td>
                                    <td class="px-6 py-3.5 text-right tabular-nums font-medium text-emerald-700">{{ $it['jumlah'] }}</td>
                                    <td class="px-6 py-3.5 text-slate-600">{{ $it['satuan'] }}</td>
                                    <td class="px-6 py-3.5 text-right tabular-nums font-semibold text-slate-700">0</td>
                                    <td class="px-6 py-3.5 text-right tabular-nums text-slate-600">0</td>
                                    <td class="px-6 py-3.5 text-slate-400">-</td>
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
                <div class="flex items-center justify-between px-6 py-3.5 text-sm">
                    <div>
                        <a href="{{ route('issues.show', ['code' => 'ISS-2026-0031']) }}" class="font-medium text-brand-600 hover:underline">ISS-2026-0031</a>
                        <span class="text-slate-500"> - Dikeluarkan 34 item (108 unit) pada 24 Feb 2026</span>
                    </div>
                    <x-status-badge status="diposting" />
                </div>
            </div>

            <!-- Pengesahan Form 3 (Muncul saat Cetak) -->
            <div class="border-t border-slate-100 px-6 py-6 hidden print:grid grid-cols-3 gap-6 text-center text-xs text-slate-600">
                <div>
                    <p>Yang Mengajukan,</p>
                    <div class="h-14"></div>
                    <p class="font-semibold text-slate-900 underline">Dwi Nugroho Susanto, S.T.</p>
                    <p>NIP. 197801262009011007</p>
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
                        Ajukan Pembatalan Sisa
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
            <button type="button" data-modal-close="modal-batal-permintaan" class="btn btn-secondary">Tutup</button>
            <button type="button" data-demo-action="Pembatalan sisa permintaan dicatat ke catatan aktivitas (simulasi UI)." data-close-modal="modal-batal-permintaan" class="btn btn-danger">Konfirmasi Batal</button>
        </div>
    </form>
</x-modal>
@endsection
