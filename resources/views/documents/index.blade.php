@extends('layouts.app')

@section('title', 'Dokumen & Checklist Administrasi')
@section('page-title', 'Dokumen & Checklist Administrasi')

@section('content')
<div class="space-y-6">
    <x-page-header title="Dokumen &amp; Checklist Administrasi" description="Kelola kelengkapan 8 dokumen wajib/opsional (PDF, JPG, JPEG, PNG, XLSX) pada setiap proses gudang.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-upload-dokumen"
                    class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                + Upload Dokumen
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- Ringkasan Kelompok Dokumen (PRD Bab 13.3) -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['grup' => 'Penerimaan Barang', 'docs' => 'Surat Pesanan, Faktur Pengiriman, Dokumentasi Pengiriman, BAHP Gudang', 'pct' => '83%'],
            ['grup' => 'Permintaan Barang', 'docs' => 'Permohonan Pengambilan (Bagian/Kejuruan)', 'pct' => '95%'],
            ['grup' => 'Kegiatan Pelatihan', 'docs' => 'Daftar Bahan Kegiatan', 'pct' => '100%'],
            ['grup' => 'Pengambilan Barang', 'docs' => 'Berita Acara Pengambilan, Dokumentasi Pengambilan', 'pct' => '78%'],
        ] as $g)
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">{{ $g['grup'] }}</h3>
                    <span class="rounded-full bg-brand-50 px-2 py-0.5 text-xs font-bold text-brand-700">{{ $g['pct'] }}</span>
                </div>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">{{ $g['docs'] }}</p>
            </div>
        @endforeach
    </div>

    <!-- Filter -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <input type="text" placeholder="Cari nomor transaksi atau nama dokumen..." class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
            <select class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700">
                <option value="">Semua Kelompok Proses</option>
                <option>Penerimaan Barang</option>
                <option>Permintaan Barang</option>
                <option>Kegiatan Pelatihan</option>
                <option>Pengambilan Barang</option>
            </select>
            <select class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700">
                <option value="">Semua Status Dokumen</option>
                <option>Belum Tersedia</option>
                <option>Tersedia</option>
                <option>Tidak Wajib</option>
            </select>
        </div>
    </div>

    <!-- Tabel Checklist Dokumen -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Transaksi &amp; Proses</th>
                        <th class="px-5 py-3">Jenis Dokumen</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Kelengkapan Transaksi</th>
                        <th class="px-5 py-3">Pengunggah &amp; Tanggal</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['trx' => 'RCV-2026-0024', 'proses' => 'Penerimaan Barang', 'doc' => 'BAHP Gudang', 'status' => 'belum_tersedia', 'pct' => '75%', 'file' => null, 'user' => '-', 'tgl' => '-'],
                        ['trx' => 'RCV-2026-0024', 'proses' => 'Penerimaan Barang', 'doc' => 'Faktur Pengiriman', 'status' => 'tersedia', 'pct' => '75%', 'file' => 'Faktur_CV_Sumber.pdf', 'user' => 'Siti Rahmawati', 'tgl' => '07 Des 2026 09:15'],
                        ['trx' => 'ISS-2026-0031', 'proses' => 'Pengambilan Barang', 'doc' => 'Dokumentasi Pengambilan', 'status' => 'belum_tersedia', 'pct' => '50%', 'file' => null, 'user' => '-', 'tgl' => '-'],
                        ['trx' => 'ISS-2026-0031', 'proses' => 'Pengambilan Barang', 'doc' => 'Berita Acara Pengambilan', 'status' => 'tersedia', 'pct' => '50%', 'file' => 'BA_ISS_0031.pdf', 'user' => 'Siti Rahmawati', 'tgl' => '07 Des 2026 10:02'],
                        ['trx' => 'REQ-2026-0035', 'proses' => 'Permintaan Barang', 'doc' => 'Permohonan Pengambilan', 'status' => 'tidak_wajib', 'pct' => '100%', 'file' => null, 'user' => 'Sistem (Dikecualikan)', 'tgl' => '06 Des 2026'],
                    ] as $d)
                        <tr class="hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="block font-mono text-xs font-bold text-slate-900">{{ $d['trx'] }}</span>
                                <span class="block text-xs text-slate-400">{{ $d['proses'] }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $d['doc'] }}</p>
                                @if($d['file'])
                                    <p class="text-xs text-slate-500">{{ $d['file'] }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$d['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-bold text-slate-700">{{ $d['pct'] }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500">
                                <span class="block text-slate-700 font-medium">{{ $d['user'] }}</span>
                                <span>{{ $d['tgl'] }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-1.5">
                                @if($d['file'])
                                    <button type="button" data-modal-open="modal-preview-dokumen" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100">Preview</button>
                                    <button type="button" data-demo-action="Mengunduh {{ $d['file'] }} (simulasi UI)." class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-100">Download</button>
                                    <button type="button" data-modal-open="modal-upload-dokumen" class="rounded-lg border border-brand-200 px-2.5 py-1 text-xs font-medium text-brand-700 hover:bg-brand-50">Ganti</button>
                                @elseif($d['status'] === 'belum_tersedia')
                                    <button type="button" data-modal-open="modal-upload-dokumen" class="rounded-lg bg-brand-600 px-3 py-1 text-xs font-semibold text-white hover:bg-brand-700">Upload</button>
                                @else
                                    <span class="text-xs text-slate-400">Tidak dihitung kekurangan</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="5" :total="42" />
    </div>
</div>

<!-- Modal Upload / Ganti Dokumen -->
<x-modal id="modal-upload-dokumen" title="Upload / Ganti Dokumen Administrasi">
    <form class="space-y-4">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-700">Referensi Transaksi *</label><select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"><option>RCV-2026-0024</option><option>ISS-2026-0031</option><option>REQ-2026-0038</option></select></div>
            <div><label class="block text-xs font-semibold text-slate-700">Jenis Dokumen *</label><select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"><option>BAHP Gudang</option><option>Surat Pesanan</option><option>Faktur Pengiriman</option><option>Dokumentasi Pengiriman</option><option>Permohonan Pengambilan</option><option>Berita Acara Pengambilan</option><option>Dokumentasi Pengambilan</option><option>Daftar Bahan</option></select></div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700">File Dokumen (PDF, JPG, JPEG, PNG, XLSX) *</label>
            <input type="file" accept=".pdf,.jpg,.jpeg,.png,.xlsx" class="mt-1 block w-full rounded-xl border border-slate-200 p-2 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-700">
        </div>
        <div><label class="block text-xs font-semibold text-slate-700">Keterangan</label><input type="text" placeholder="Catatan versi atau kelengkapan dokumen" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-upload-dokumen" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
            <button type="button" data-demo-action="Dokumen administrasi berhasil diunggah & riwayat diperbarui." data-close-modal="modal-upload-dokumen" class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white">Simpan Dokumen</button>
        </div>
    </form>
</x-modal>

<!-- Modal Preview Dokumen -->
<x-modal id="modal-preview-dokumen" title="Preview Dokumen &amp; Riwayat Perubahan" maxWidth="max-w-2xl">
    <div class="space-y-4">
        <div class="flex h-56 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-center p-6">
            <div>
                <p class="text-sm font-semibold text-slate-700">Pratinjau Dokumen PDF / Gambar</p>
                <p class="mt-1 text-xs text-slate-500">Faktur_CV_Sumber.pdf &bull; Diunggah oleh Siti Rahmawati (07 Des 2026 09:15)</p>
            </div>
        </div>
        <div class="rounded-xl bg-slate-50 p-3 text-xs text-slate-600">
            <p class="font-semibold text-slate-700 mb-1">Riwayat Perubahan:</p>
            <p>&bull; v1 &mdash; Diunggah oleh Siti Rahmawati pada 07 Des 2026 09:15</p>
        </div>
        <div class="flex justify-end">
            <button type="button" data-modal-close="modal-preview-dokumen" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700">Tutup</button>
        </div>
    </div>
</x-modal>
@endsection
