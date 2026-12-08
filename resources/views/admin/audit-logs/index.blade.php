@extends('layouts.app')

@section('title', 'Catatan Aktivitas')
@section('page-title', 'Pengaturan / Catatan Aktivitas')

@section('content')
<div class="space-y-6">
    <x-page-header title="Catatan Aktivitas (Audit Trail)" description="Riwayat otomatis aktivitas penting: login, perubahan data, posting transaksi, dan unggah dokumen." />

    <!-- 1 Card Terpadu: Filter + Tabel -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="audit-table-body">
            <input id="filter-audit-search" data-filter-search type="text" placeholder="Cari pengguna atau transaksi..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-audit-modul" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Bagian</option>
                    <option value="Autentikasi">Login / Autentikasi</option>
                    <option value="Permintaan Barang">Permintaan Barang</option>
                    <option value="Pengambilan Barang">Pengambilan Barang</option>
                    <option value="Dokumen Administrasi">Dokumen Administrasi</option>
                </select>
                <select id="filter-audit-aksi" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Aktivitas</option>
                    <option value="Login">Login</option>
                    <option value="Posting">Posting Transaksi</option>
                    <option value="Upload">Upload Dokumen</option>
                    <option value="Perubahan Status">Perubahan Status</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Waktu</th>
                        <th class="px-5 py-3">Pengguna</th>
                        <th class="px-5 py-3">Aktivitas</th>
                        <th class="px-5 py-3">Keterangan</th>
                        <th class="px-5 py-3 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody id="audit-table-body" class="divide-y divide-slate-100">
                    @foreach([
                        ['waktu' => '07 Des 2026 10:02:14', 'user' => 'Jumadi', 'modul' => 'Pengambilan Barang', 'aksi' => 'Posting Transaksi', 'ref' => 'Penyerahan ATK LSP kepada Nur Tri Anggraini, S.Pd.'],
                        ['waktu' => '07 Des 2026 09:15:40', 'user' => 'Jumadi', 'modul' => 'Dokumen Administrasi', 'aksi' => 'Upload Dokumen', 'ref' => 'Faktur Pengiriman - CV. Setia'],
                        ['waktu' => '07 Des 2026 08:48:05', 'user' => 'Dwi Nugroho Susanto, S.T.', 'modul' => 'Permintaan Barang', 'aksi' => 'Perubahan Status', 'ref' => 'Permintaan Las SMAW 3G (Draft ke Diajukan)'],
                        ['waktu' => '07 Des 2026 08:05:11', 'user' => 'Arne Saputra, S.T., M.M.', 'modul' => 'Autentikasi', 'aksi' => 'Login', 'ref' => 'Masuk ke sistem (IP 192.168.1.24)'],
                        ['waktu' => '06 Des 2026 15:20:09', 'user' => 'Debi Hartanti, S.Pd.', 'modul' => 'Kegiatan & Bahan', 'aksi' => 'Posting Laporan Sisa', 'ref' => 'Catat sisa bahan (Form 4) kegiatan Pengadaan ATK LSP'],
                        ['waktu' => '13 Feb 2026 09:30:11', 'user' => 'Wisnu Joko Widodo', 'modul' => 'Barang Masuk', 'aksi' => 'Posting Transaksi', 'ref' => 'Barang masuk dari CV. Setia (Pengadaan ATK LSP)'],
                        ['waktu' => '05 Des 2026 14:05:00', 'user' => 'Wahid Sholihul Amal, S.H.I.', 'modul' => 'Permintaan Barang', 'aksi' => 'Persetujuan', 'ref' => 'Mengetahui permintaan Instalasi Listrik Bangunan'],
                    ] as $log)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-500">{{ $log['waktu'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900">{{ $log['user'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <p class="text-slate-800">{{ $log['aksi'] }}</p>
                                <p class="text-xs text-slate-400">{{ $log['modul'] }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $log['ref'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button" data-modal-open="modal-audit-detail" class="text-xs font-medium text-brand-600 hover:underline">Lihat Perubahan</button>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada catatan aktivitas yang cocok.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="7" :total="7" />
    </div>
</div>

<x-modal id="modal-audit-detail" title="Perbandingan Data Lama vs Data Baru" maxWidth="max-w-xl">
    <div class="space-y-4 text-xs">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="rounded-lg border border-rose-200 bg-rose-50/50 p-3">
                <p class="font-semibold text-rose-800 mb-1.5">Data Sebelumnya</p>
                <pre class="overflow-x-auto font-sans text-xs text-rose-900">Status Permintaan: Diproses
Jumlah Diambil: 0 rim
Stok Kertas HVS: 6 rim</pre>
            </div>
            <div class="rounded-lg border border-emerald-200 bg-emerald-50/50 p-3">
                <p class="font-semibold text-emerald-800 mb-1.5">Data Sesudahnya</p>
                <pre class="overflow-x-auto font-sans text-xs text-emerald-900">Status Permintaan: Selesai
Jumlah Diambil: 6 rim
Stok Kertas HVS: 0 rim</pre>
            </div>
        </div>
        <div class="flex justify-end">
            <button type="button" data-modal-close="modal-audit-detail" class="btn btn-secondary">Tutup</button>
        </div>
    </div>
</x-modal>
@endsection
