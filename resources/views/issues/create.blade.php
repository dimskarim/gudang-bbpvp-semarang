@extends('layouts.app')

@section('title', 'Catat Pengambilan Barang')
@section('page-title', 'Pengambilan Barang / Catat Baru')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <x-page-header title="Catat Pengambilan Barang" description="Pilih permintaan asal lalu isi jumlah yang diserahkan. Jumlah tidak boleh melebihi sisa permintaan atau stok tersedia.">
        <x-slot:actions>
            <a href="{{ route('issues.index') }}" class="btn btn-secondary">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <form class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <!-- Bagian 1: Data Pengambilan -->
        <div class="p-6 space-y-4">
            <h3 class="text-sm font-semibold text-slate-900">Informasi Pengambilan</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600">Nomor Pengambilan / BA</label>
                    <input type="text" value="ISS-2026-0032" readonly class="mt-1.5 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm tabular-nums text-slate-600">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Tanggal Pengambilan *</label>
                    <input type="date" value="2026-02-24" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Berdasarkan Permintaan *</label>
                    <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium">
                        <option selected>{{ $requestCode ?? 'REQ-2026-0038' }} - Pengadaan ATK LSP (EP-01KHAHWBYSMGB6ZNNQAJN3NY4Z)</option>
                        <option>REQ-2026-0037 - Program Pelatihan Bahasa Jepang</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Bagian / Kejuruan &amp; No. SP</label>
                    <input type="text" value="LSP - {{ $excelSp['nomor_sp'] }}" readonly class="mt-1.5 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-600">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">PIHAK KEDUA (Petugas Gudang / PPK) *</label>
                    <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach($warehouseStaff as $ws)
                            <option>{{ $ws['nama'] }} ({{ $ws['jabatan'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">PIHAK PERTAMA (Penerima / Kajur / Instruktur) *</label>
                    <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option>Nur Tri Anggraini, S.Pd. (Kajur/Instruktur LSP)</option>
                        @foreach($kajurs as $k)
                            <option>{{ $k['nama'] }} (Kajur {{ $k['kejuruan'] }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Bagian 2: Barang Dikeluarkan -->
        <div class="border-t border-slate-100 p-6 space-y-4">
            <h3 class="text-sm font-semibold text-slate-900">Barang yang Dikeluarkan</h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-16 px-4 py-2.5">Nomor</th>
                            <th class="px-4 py-2.5">Barang</th>
                            <th class="px-4 py-2.5">Diminta</th>
                            <th class="px-4 py-2.5">Sudah Diambil</th>
                            <th class="px-4 py-2.5">Sisa</th>
                            <th class="px-4 py-2.5">Stok Gudang</th>
                            <th class="px-4 py-2.5 w-36">Ambil Saat Ini *</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach(array_slice($items, 0, 5) as $it)
                            <tr>
                                <td class="px-4 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-slate-900">{{ $it['nama'] }} ({{ $it['satuan'] }})</p>
                                    <p class="text-xs text-slate-400">{{ $it['spek'] }}</p>
                                </td>
                                <td class="px-4 py-3.5 tabular-nums">{{ $it['jumlah'] }}</td>
                                <td class="px-4 py-3.5 tabular-nums text-slate-500">0</td>
                                <td class="px-4 py-3.5 tabular-nums font-semibold text-amber-700">{{ $it['jumlah'] }}</td>
                                <td class="px-4 py-3.5 tabular-nums font-medium text-emerald-700">{{ $it['jumlah'] }}</td>
                                <td class="px-4 py-3.5">
                                    <input type="number" min="0" max="{{ $it['jumlah'] }}" value="{{ $it['jumlah'] }}" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold tabular-nums text-slate-900 focus:border-brand-500 focus:outline-none">
                                    <span class="mt-1 block text-xs text-slate-400">Maks. {{ $it['jumlah'] }} {{ $it['satuan'] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bagian 3: Lampiran & Catatan (Collapsible) -->
        <div class="border-t border-slate-100 px-6 py-4">
            <details class="group">
                <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium text-slate-700 hover:text-slate-900">
                    <span>Dokumentasi &amp; Catatan Pengambilan (Opsional)</span>
                    <span class="text-xs text-slate-400 group-open:hidden">Klik untuk membuka</span>
                    <span class="hidden text-xs text-slate-400 group-open:inline">Tutup</span>
                </summary>
                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-medium text-slate-600">Foto / Dokumentasi Penyerahan</label>
                        <input type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1.5 block w-full rounded-lg border border-slate-200 p-2 text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600">Catatan</label>
                        <input type="text" placeholder="Pelunasan sisa permintaan REQ-2026-0038" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    </div>
                </div>
            </details>
        </div>

        <!-- Footer Aksi -->
        <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-slate-100 bg-slate-50/60 px-6 py-4">
            <a href="{{ route('issues.index') }}" class="btn btn-secondary">Batal</a>
            <button type="button" data-demo-action="Pengambilan dicatat & diposting. Stok berkurang 30 kg dan status permintaan selesai." class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                <span>Simpan &amp; Posting</span>
            </button>
        </div>
    </form>
</div>
@endsection
