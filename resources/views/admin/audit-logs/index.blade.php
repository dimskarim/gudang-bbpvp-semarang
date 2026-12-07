@extends('layouts.app')

@section('title', 'Audit Trail')
@section('page-title', 'Sistem / Audit Trail')

@section('content')
<div class="space-y-6">
    <x-page-header title="Audit Trail Aktivitas Sistem" description="Catatan perubahan data penting, login/logout, posting, koreksi transaksi, upload dokumen, dan pengelolaan hak akses." />

    <!-- Filter Audit -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <input type="text" placeholder="Cari pengguna atau referensi transaksi..." class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
            <select class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700">
                <option value="">Semua Modul</option>
                <option>Autentikasi</option>
                <option>Master Data</option>
                <option>Penerimaan Barang</option>
                <option>Permintaan &amp; Pengambilan</option>
                <option>Dokumen Administrasi</option>
                <option>Pengguna &amp; Hak Akses</option>
            </select>
            <select class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700">
                <option value="">Semua Aktivitas</option>
                <option>Login / Logout</option>
                <option>Tambah / Ubah Data</option>
                <option>Posting Transaksi</option>
                <option>Koreksi Transaksi</option>
                <option>Upload Dokumen</option>
            </select>
            <input type="date" value="2026-12-07" class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
        </div>
    </div>

    <!-- Tabel Log -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Waktu</th>
                        <th class="px-5 py-3">Pengguna</th>
                        <th class="px-5 py-3">Modul</th>
                        <th class="px-5 py-3">Aktivitas</th>
                        <th class="px-5 py-3">Referensi / Data Berubah</th>
                        <th class="px-5 py-3 text-right">Perubahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['waktu' => '07 Des 2026 10:02:14', 'user' => 'Siti Rahmawati', 'modul' => 'Pengambilan Barang', 'aksi' => 'Posting Transaksi', 'ref' => 'ISS-2026-0031 (REQ-2026-0038)'],
                        ['waktu' => '07 Des 2026 09:15:40', 'user' => 'Siti Rahmawati', 'modul' => 'Dokumen Administrasi', 'aksi' => 'Upload Dokumen', 'ref' => 'RCV-2026-0024 — Faktur Pengiriman'],
                        ['waktu' => '07 Des 2026 08:48:05', 'user' => 'Andi Pratama', 'modul' => 'Permintaan Barang', 'aksi' => 'Perubahan Status', 'ref' => 'REQ-2026-0038 (Draft -> Diajukan)'],
                        ['waktu' => '07 Des 2026 08:05:11', 'user' => 'Budi Santoso', 'modul' => 'Autentikasi', 'aksi' => 'Login', 'ref' => 'Sesi Web (IP 192.168.1.24)'],
                    ] as $log)
                        <tr class="hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs text-slate-500">{{ $log['waktu'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-slate-900">{{ $log['user'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $log['modul'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="rounded-lg bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">{{ $log['aksi'] }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-700">{{ $log['ref'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button" data-modal-open="modal-audit-detail" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-brand-700 hover:bg-brand-50">Lihat Nilai</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="4" :total="128" />
    </div>
</div>

<x-modal id="modal-audit-detail" title="Detail Perubahan Data (Before vs After)" maxWidth="max-w-xl">
    <div class="space-y-4 text-xs">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-rose-200 bg-rose-50/60 p-3">
                <p class="font-bold text-rose-800 mb-1.5">Nilai Sebelum</p>
                <pre class="overflow-x-auto font-mono text-[11px] text-rose-900">{
  "status_permintaan": "Diproses",
  "jumlah_diambil": 0,
  "stok_elektroda": 205
}</pre>
            </div>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-3">
                <p class="font-bold text-emerald-800 mb-1.5">Nilai Sesudah</p>
                <pre class="overflow-x-auto font-mono text-[11px] text-emerald-900">{
  "status_permintaan": "Sebagian Diambil",
  "jumlah_diambil": 70,
  "stok_elektroda": 135
}</pre>
            </div>
        </div>
        <div class="flex justify-end">
            <button type="button" data-modal-close="modal-audit-detail" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700">Tutup</button>
        </div>
    </div>
</x-modal>
@endsection
