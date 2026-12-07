@extends('layouts.app')

@section('title', 'Kelengkapan Dokumen')
@section('page-title', 'Kelengkapan Dokumen')

@section('content')
<div class="space-y-6">
    <x-page-header title="Kelengkapan Dokumen" description="Unggah dan pantau berkas wajib tiap transaksi (PDF, JPG, JPEG, PNG, XLSX). Berkas 'Tidak Wajib' tidak mengurangi kelengkapan.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-upload-dokumen"
                    class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                + Upload Dokumen
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu: Filter + Tabel -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="documents-table-body">
            <input id="filter-doc-search" data-filter-search type="text" placeholder="Cari transaksi atau nama dokumen..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-doc-proses" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Proses</option>
                    <option value="Penerimaan">Barang Masuk</option>
                    <option value="Permintaan">Permintaan Barang</option>
                    <option value="Pengambilan">Pengambilan Barang</option>
                </select>
                <select id="filter-doc-status" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Status</option>
                    <option value="Belum Tersedia">Belum Tersedia</option>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Tidak Wajib">Tidak Wajib</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Transaksi</th>
                        <th class="px-5 py-3">Jenis Dokumen</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Kelengkapan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="documents-table-body" class="divide-y divide-slate-100">
                    @foreach([
                        ['trx' => 'RCV-2026-0024', 'proses' => 'Penerimaan', 'doc' => 'BAHP Gudang', 'status' => 'belum_tersedia', 'pct' => '75%', 'file' => null, 'user' => '-', 'tgl' => '-'],
                        ['trx' => 'RCV-2026-0024', 'proses' => 'Penerimaan', 'doc' => 'Faktur Pengiriman', 'status' => 'tersedia', 'pct' => '75%', 'file' => 'Faktur_CV_Sumber.pdf', 'user' => 'Siti Rahmawati', 'tgl' => '07 Des 2026'],
                        ['trx' => 'ISS-2026-0031', 'proses' => 'Pengambilan', 'doc' => 'Dokumentasi Pengambilan', 'status' => 'belum_tersedia', 'pct' => '50%', 'file' => null, 'user' => '-', 'tgl' => '-'],
                        ['trx' => 'ISS-2026-0031', 'proses' => 'Pengambilan', 'doc' => 'Berita Acara Pengambilan', 'status' => 'tersedia', 'pct' => '50%', 'file' => 'BA_ISS_0031.pdf', 'user' => 'Siti Rahmawati', 'tgl' => '07 Des 2026'],
                        ['trx' => 'REQ-2026-0035', 'proses' => 'Permintaan', 'doc' => 'Permohonan Pengambilan', 'status' => 'tidak_wajib', 'pct' => '100%', 'file' => null, 'user' => 'Sistem', 'tgl' => '06 Des 2026'],
                    ] as $d)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="block font-medium tabular-nums text-slate-900">{{ $d['trx'] }}</span>
                                <span class="block text-xs text-slate-400">{{ $d['proses'] }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-slate-900">{{ $d['doc'] }}</p>
                                @if($d['file'])
                                    <p class="text-xs text-slate-400">{{ $d['file'] }} &bull; {{ $d['user'] }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$d['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums font-medium text-slate-700">{{ $d['pct'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-3">
                                @if($d['file'])
                                    <button type="button" data-modal-open="modal-preview-dokumen" class="text-xs font-medium text-slate-600 hover:text-slate-900">Lihat</button>
                                    <button type="button" data-demo-action="Mengunduh {{ $d['file'] }} (simulasi UI)." class="text-xs font-medium text-slate-600 hover:text-slate-900">Unduh</button>
                                    <button type="button" data-modal-open="modal-upload-dokumen" class="text-xs font-medium text-brand-600 hover:underline">Ganti</button>
                                @elseif($d['status'] === 'belum_tersedia')
                                    <button type="button" data-modal-open="modal-upload-dokumen" class="text-xs font-medium text-brand-600 hover:underline">Upload</button>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada dokumen yang sesuai filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="5" :total="42" />
    </div>
</div>

<x-modal id="modal-upload-dokumen" title="Upload / Ganti Dokumen">
    <form class="space-y-4">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Untuk Transaksi *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>RCV-2026-0024</option><option>ISS-2026-0031</option><option>REQ-2026-0038</option></select></div>
            <div><label class="block text-xs font-medium text-slate-700">Jenis Dokumen *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>BAHP Gudang</option><option>Surat Pesanan</option><option>Faktur Pengiriman</option><option>Dokumentasi Pengiriman</option><option>Permohonan Pengambilan</option><option>Berita Acara Pengambilan</option><option>Dokumentasi Pengambilan</option><option>Daftar Bahan</option></select></div>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-700">Pilih File (PDF, JPG, JPEG, PNG, XLSX) *</label>
            <input type="file" accept=".pdf,.jpg,.jpeg,.png,.xlsx" class="mt-1.5 block w-full rounded-lg border border-slate-200 p-2 text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-brand-700">
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Catatan</label><input type="text" placeholder="Opsional" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-upload-dokumen" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600">Batal</button>
            <button type="button" data-demo-action="Dokumen berhasil diunggah & riwayat diperbarui." data-close-modal="modal-upload-dokumen" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white">Simpan</button>
        </div>
    </form>
</x-modal>

<x-modal id="modal-preview-dokumen" title="Pratinjau Dokumen &amp; Riwayat" maxWidth="max-w-2xl">
    <div class="space-y-4">
        <div class="flex h-52 items-center justify-center rounded-lg border border-dashed border-slate-300 bg-slate-50 text-center p-6">
            <div>
                <p class="text-sm font-medium text-slate-700">Pratinjau Dokumen PDF / Gambar</p>
                <p class="mt-1 text-xs text-slate-500">Faktur_CV_Sumber.pdf &bull; Siti Rahmawati (07 Des 2026 09:15)</p>
            </div>
        </div>
        <div class="rounded-lg bg-slate-50 p-3 text-xs text-slate-600">
            <p class="font-medium text-slate-700 mb-1">Riwayat Unggahan:</p>
            <p>Versi 1 &mdash; Diunggah oleh Siti Rahmawati pada 07 Des 2026 09:15</p>
        </div>
        <div class="flex justify-end">
            <button type="button" data-modal-close="modal-preview-dokumen" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700">Tutup</button>
        </div>
    </div>
</x-modal>
@endsection
