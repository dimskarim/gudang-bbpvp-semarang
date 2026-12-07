@extends('layouts.app')

@section('title', 'Riwayat Stok ' . $code)
@section('page-title', 'Stok Gudang / Riwayat Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Riwayat Stok (Kartu Stok) — {{ $code }}" description="Urutan waktu barang masuk, keluar, dan penyesuaian stok beserta petugasnya.">
        <x-slot:actions>
            <a href="{{ route('stocks.index') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 print:hidden">&larr; Kembali</a>
            <button type="button" data-print-page class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700 print:hidden">Cetak Kartu Stok</button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="p-6">
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <div><dt class="text-xs text-slate-500">Kode Barang</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $code }}</dd></div>
                <div><dt class="text-xs text-slate-500">Nama Barang</dt><dd class="font-medium text-slate-900">Elektroda Las E6013 2.6mm</dd></div>
                <div><dt class="text-xs text-slate-500">Lokasi Penyimpanan</dt><dd>Ruang Penyimpanan Bahan Las</dd></div>
                <div><dt class="text-xs text-slate-500">Sisa Stok Saat Ini</dt><dd class="font-semibold tabular-nums text-emerald-700">135 kg</dd></div>
            </dl>
        </div>

        <div class="border-t border-slate-100">
            <div class="bg-slate-50/50 border-b border-slate-100 px-6 py-3">
                <h3 class="text-xs font-semibold text-slate-600">Catatan Keluar-Masuk Barang</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-16 px-6 py-3">Nomor</th>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Aktivitas</th>
                            <th class="px-6 py-3 text-right">Masuk</th>
                            <th class="px-6 py-3 text-right">Keluar</th>
                            <th class="px-6 py-3 text-right">Sisa Stok</th>
                            <th class="px-6 py-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach([
                            ['tgl' => '07 Des 2026', 'no' => 'ISS-2026-0031', 'jenis' => 'keluar', 'in' => 0, 'out' => 70, 'saldo' => 135, 'ket' => 'Diambil untuk Las SMAW 3G (REQ-2026-0038)', 'user' => 'Siti Rahmawati'],
                            ['tgl' => '07 Des 2026', 'no' => 'RCV-2026-0024', 'jenis' => 'masuk', 'in' => 80, 'out' => 0, 'saldo' => 205, 'ket' => 'Barang masuk dari CV Sumber Teknik Jaya', 'user' => 'Siti Rahmawati'],
                            ['tgl' => '21 Nov 2026', 'no' => 'ISS-2026-0019', 'jenis' => 'keluar', 'in' => 0, 'out' => 75, 'saldo' => 125, 'ket' => 'Diambil untuk Las GMAW Dasar', 'user' => 'Siti Rahmawati'],
                            ['tgl' => '01 Nov 2026', 'no' => 'OPN-2026-0001', 'jenis' => 'penyesuaian', 'in' => 200, 'out' => 0, 'saldo' => 200, 'ket' => 'Pencatatan stok awal sistem', 'user' => 'Budi Santoso'],
                        ] as $m)
                            <tr class="hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-6 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-slate-500">{{ $m['tgl'] }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5"><x-status-badge :status="$m['jenis']" /></td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right tabular-nums font-medium text-emerald-700">{{ $m['in'] > 0 ? '+' . $m['in'] : '-' }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right tabular-nums font-medium text-rose-600">{{ $m['out'] > 0 ? '-' . $m['out'] : '-' }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right tabular-nums font-semibold text-slate-900">{{ $m['saldo'] }} kg</td>
                                <td class="px-6 py-3.5">
                                    <p class="text-slate-700">{{ $m['ket'] }}</p>
                                    <p class="text-xs text-slate-400">{{ $m['no'] }} &bull; Petugas: {{ $m['user'] }}</p>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
