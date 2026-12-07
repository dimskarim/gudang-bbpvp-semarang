@extends('layouts.app')

@section('title', 'Detail Penerimaan ' . $code)
@section('page-title', 'Penerimaan Barang / ' . $code)

@section('content')
<div class="space-y-6">
    <x-page-header title="Detail Penerimaan — {{ $code }}" description="Informasi transaksi masuk, rincian barang diterima, dan checklist dokumen penerimaan.">
        <x-slot:actions>
            <a href="{{ route('receipts.index') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 print:hidden">&larr; Kembali</a>
            <button type="button" data-print-page class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 print:hidden">Cetak Bukti Penerimaan</button>
            <button type="button" data-modal-open="modal-koreksi-penerimaan" class="rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2 text-xs font-semibold text-amber-800 hover:bg-amber-100 print:hidden">Ajukan Koreksi</button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Info Utama -->
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Informasi Penerimaan</h3>
                    <x-status-badge status="diposting" />
                </div>
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-500">Nomor Penerimaan</dt><dd class="font-mono font-bold text-slate-900">{{ $code }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Tanggal Penerimaan</dt><dd class="font-medium">07 Desember 2026</dd></div>
                    <div><dt class="text-xs text-slate-500">Penyedia</dt><dd class="font-semibold">CV Sumber Teknik Jaya</dd></div>
                    <div><dt class="text-xs text-slate-500">Nomor Surat Pesanan</dt><dd>SP-088/BBPVP/XII/2026</dd></div>
                    <div><dt class="text-xs text-slate-500">Petugas Penerima</dt><dd>Siti Rahmawati, A.Md</dd></div>
                    <div><dt class="text-xs text-slate-500">Lokasi Gudang</dt><dd>Gudang Utama BBPVP</dd></div>
                </dl>
            </div>

            <!-- Tabel Barang Diterima -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h3 class="text-sm font-bold text-slate-900">Rincian Barang Diterima</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Kode</th>
                                <th class="px-5 py-3">Nama Barang</th>
                                <th class="px-5 py-3">Jumlah</th>
                                <th class="px-5 py-3">Harga Satuan</th>
                                <th class="px-5 py-3">Kondisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="px-5 py-3 font-mono text-xs font-semibold text-brand-700">BRG-LAS-001</td>
                                <td class="px-5 py-3 font-medium">Elektroda Las E6013 2.6mm</td>
                                <td class="px-5 py-3 font-semibold">80 kg</td>
                                <td class="px-5 py-3 text-slate-600">Rp 38.000</td>
                                <td class="px-5 py-3 text-xs text-slate-600">Baik, segel utuh</td>
                            </tr>
                            <tr>
                                <td class="px-5 py-3 font-mono text-xs font-semibold text-brand-700">BRG-LAS-002</td>
                                <td class="px-5 py-3 font-medium">Pelat Baja Mild Steel 6mm</td>
                                <td class="px-5 py-3 font-semibold">40 lembar</td>
                                <td class="px-5 py-3 text-slate-600">Rp 95.000</td>
                                <td class="px-5 py-3 text-xs text-slate-600">Baik</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Checklist Dokumen Penerimaan (Bab 8.6 & Bab 13) -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm h-fit">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Checklist Dokumen</h3>
                    <p class="text-xs text-slate-500">Kelengkapan administrasi penerimaan</p>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700">75%</span>
            </div>

            <ul class="mt-4 space-y-3 text-sm">
                @foreach([
                    ['nama' => 'Surat Pesanan', 'status' => 'tersedia', 'file' => 'SP-088.pdf'],
                    ['nama' => 'Faktur Pengiriman', 'status' => 'tersedia', 'file' => 'Faktur_CV_Sumber.pdf'],
                    ['nama' => 'Dokumentasi Pengiriman', 'status' => 'tersedia', 'file' => 'Foto_Barang_Datang.jpg'],
                    ['nama' => 'BAHP Gudang', 'status' => 'belum_tersedia', 'file' => null],
                ] as $doc)
                    <li class="rounded-xl border border-slate-200 p-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold text-slate-800 text-xs">{{ $doc['nama'] }}</span>
                            <x-status-badge :status="$doc['status']" />
                        </div>
                        @if($doc['file'])
                            <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                                <span class="truncate">{{ $doc['file'] }}</span>
                                <a href="{{ route('documents.index') }}" class="font-semibold text-brand-600 hover:underline">Preview</a>
                            </div>
                        @else
                            <a href="{{ route('documents.index') }}" class="mt-2 inline-block text-xs font-semibold text-brand-600 hover:underline print:hidden">+ Unggah Dokumen</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<x-modal id="modal-koreksi-penerimaan" title="Koreksi Transaksi Diposting ({{ $code }})">
    <form class="space-y-4">
        <x-alert type="warning">Transaksi yang sudah diposting tidak dapat dihapus langsung. Koreksi akan dicatat ke riwayat stok dan Audit Trail.</x-alert>
        <div>
            <label class="block text-xs font-semibold text-slate-700">Alasan Koreksi *</label>
            <textarea rows="3" placeholder="Jelaskan selisih jumlah atau kesalahan input..." class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-koreksi-penerimaan" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
            <button type="button" data-demo-action="Permohonan koreksi penerimaan dicatat (simulasi UI)." data-close-modal="modal-koreksi-penerimaan" class="rounded-xl bg-amber-600 px-4 py-2 text-xs font-semibold text-white">Simpan Koreksi</button>
        </div>
    </form>
</x-modal>
@endsection
