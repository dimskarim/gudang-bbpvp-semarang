@extends('layouts.app')

@section('title', 'Detail Barang Masuk ' . $code)
@section('page-title', 'Barang Masuk / ' . $code)

@section('content')
<div class="space-y-6">
    <x-page-header title="Detail Barang Masuk — {{ $code }}" description="Rincian penerimaan barang dan status kelengkapan dokumen.">
        <x-slot:actions>
            <a href="{{ route('receipts.index') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 print:hidden">&larr; Kembali</a>
            <button type="button" data-print-page class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 print:hidden">Cetak Bukti</button>
            <button type="button" data-modal-open="modal-koreksi-penerimaan" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-amber-700 hover:bg-amber-50 print:hidden">Koreksi</button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Kiri (2/3): Info + Tabel Barang dalam 1 Card -->
        <div class="lg:col-span-2 overflow-hidden rounded-xl border border-slate-200/80 bg-white">
            <div class="p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Informasi Penerimaan</h3>
                    <x-status-badge status="diposting" />
                </div>
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-3">
                    <div><dt class="text-xs text-slate-500">Nomor Penerimaan</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $code }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Tanggal</dt><dd>07 Desember 2026</dd></div>
                    <div><dt class="text-xs text-slate-500">Lokasi Gudang</dt><dd>Gudang Utama BBPVP</dd></div>
                    <div><dt class="text-xs text-slate-500">Penyedia</dt><dd class="font-medium">CV Sumber Teknik Jaya</dd></div>
                    <div><dt class="text-xs text-slate-500">No. Surat Pesanan</dt><dd>SP-088/BBPVP/XII/2026</dd></div>
                    <div><dt class="text-xs text-slate-500">Petugas Penerima</dt><dd>Siti Rahmawati, A.Md</dd></div>
                </dl>
            </div>

            <div class="border-t border-slate-100">
                <div class="px-6 py-3.5 bg-slate-50/50 border-b border-slate-100">
                    <h3 class="text-xs font-semibold text-slate-600">Rincian Barang Diterima</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="text-left text-xs font-medium text-slate-500">
                            <tr>
                                <th class="px-6 py-3">Kode</th>
                                <th class="px-6 py-3">Nama Barang</th>
                                <th class="px-6 py-3">Jumlah</th>
                                <th class="px-6 py-3">Harga</th>
                                <th class="px-6 py-3">Kondisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="px-6 py-3 tabular-nums text-slate-500">BRG-LAS-001</td>
                                <td class="px-6 py-3 font-medium text-slate-900">Elektroda Las E6013 2.6mm</td>
                                <td class="px-6 py-3 font-medium tabular-nums">80 kg</td>
                                <td class="px-6 py-3 tabular-nums text-slate-600">Rp 38.000</td>
                                <td class="px-6 py-3 text-slate-500">Baik, segel utuh</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-3 tabular-nums text-slate-500">BRG-LAS-002</td>
                                <td class="px-6 py-3 font-medium text-slate-900">Pelat Baja Mild Steel 6mm</td>
                                <td class="px-6 py-3 font-medium tabular-nums">40 lembar</td>
                                <td class="px-6 py-3 tabular-nums text-slate-600">Rp 95.000</td>
                                <td class="px-6 py-3 text-slate-500">Baik</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kanan (1/3): Checklist Dokumen Rapi -->
        <div class="rounded-xl border border-slate-200/80 bg-white h-fit">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h3 class="text-sm font-semibold text-slate-900">Checklist Dokumen</h3>
                <span class="text-xs font-semibold tabular-nums text-amber-700">75% lengkap</span>
            </div>

            <ul class="divide-y divide-slate-100 text-sm">
                @foreach([
                    ['nama' => 'Surat Pesanan', 'status' => 'tersedia', 'file' => 'SP-088.pdf'],
                    ['nama' => 'Faktur Pengiriman', 'status' => 'tersedia', 'file' => 'Faktur_CV_Sumber.pdf'],
                    ['nama' => 'Dokumentasi Pengiriman', 'status' => 'tersedia', 'file' => 'Foto_Barang_Datang.jpg'],
                    ['nama' => 'BAHP Gudang', 'status' => 'belum_tersedia', 'file' => null],
                ] as $doc)
                    <li class="px-5 py-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-medium text-slate-800">{{ $doc['nama'] }}</span>
                            <x-status-badge :status="$doc['status']" />
                        </div>
                        @if($doc['file'])
                            <div class="mt-1 flex items-center justify-between text-xs text-slate-400">
                                <span class="truncate">{{ $doc['file'] }}</span>
                                <a href="{{ route('documents.index') }}" class="font-medium text-brand-600 hover:underline">Lihat</a>
                            </div>
                        @else
                            <a href="{{ route('documents.index') }}" class="mt-1 inline-block text-xs font-medium text-brand-600 hover:underline print:hidden">+ Upload Berkas</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<x-modal id="modal-koreksi-penerimaan" title="Koreksi Transaksi ({{ $code }})">
    <form class="space-y-4">
        <x-alert type="warning">Transaksi yang sudah diposting tidak dapat dihapus langsung. Koreksi dicatat ke riwayat stok dan catatan aktivitas.</x-alert>
        <div>
            <label class="block text-xs font-medium text-slate-700">Alasan Koreksi *</label>
            <textarea rows="3" placeholder="Jelaskan selisih jumlah atau kesalahan input..." class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-koreksi-penerimaan" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600">Batal</button>
            <button type="button" data-demo-action="Permohonan koreksi penerimaan dicatat (simulasi UI)." data-close-modal="modal-koreksi-penerimaan" class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-medium text-white">Simpan Koreksi</button>
        </div>
    </form>
</x-modal>
@endsection
