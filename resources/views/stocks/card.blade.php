@extends('layouts.app')

@section('title', 'Kartu Stok ' . $code)
@section('page-title', 'Manajemen Stok / Kartu Stok')

@section('content')
<div class="space-y-6">
    <x-page-header title="Kartu Stok Barang — {{ $code }}" description="Riwayat kronologis pergerakan barang masuk, keluar, dan penyesuaian stok.">
        <x-slot:actions>
            <a href="{{ route('stocks.index') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 print:hidden">&larr; Kembali</a>
            <button type="button" data-print-page class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm print:hidden">Cetak Kartu Stok</button>
        </x-slot:actions>
    </x-page-header>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-slate-500">Kode Barang</dt><dd class="font-mono font-bold text-brand-700">{{ $code }}</dd></div>
            <div><dt class="text-xs text-slate-500">Nama Barang</dt><dd class="font-semibold text-slate-900">Elektroda Las E6013 2.6mm</dd></div>
            <div><dt class="text-xs text-slate-500">Lokasi Gudang</dt><dd>Ruang Penyimpanan Bahan Las</dd></div>
            <div><dt class="text-xs text-slate-500">Saldo Stok Akhir</dt><dd class="text-base font-bold text-emerald-700">135 kg</dd></div>
        </dl>
    </div>

    <!-- Tabel Kartu Stok (PRD Bab 12.4) -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Nomor Transaksi</th>
                        <th class="px-5 py-3">Jenis</th>
                        <th class="px-5 py-3 text-right">Masuk</th>
                        <th class="px-5 py-3 text-right">Keluar</th>
                        <th class="px-5 py-3 text-right">Saldo Setelah</th>
                        <th class="px-5 py-3">Keterangan</th>
                        <th class="px-5 py-3">Pengguna</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['tgl' => '07 Des 2026', 'no' => 'ISS-2026-0031', 'jenis' => 'keluar', 'in' => 0, 'out' => 70, 'saldo' => 135, 'ket' => 'Pengambilan Las SMAW 3G (REQ-2026-0038)', 'user' => 'Siti Rahmawati'],
                        ['tgl' => '07 Des 2026', 'no' => 'RCV-2026-0024', 'jenis' => 'masuk', 'in' => 80, 'out' => 0, 'saldo' => 205, 'ket' => 'Penerimaan dari CV Sumber Teknik Jaya', 'user' => 'Siti Rahmawati'],
                        ['tgl' => '21 Nov 2026', 'no' => 'ISS-2026-0019', 'jenis' => 'keluar', 'in' => 0, 'out' => 75, 'saldo' => 125, 'ket' => 'Pengambilan Las GMAW Dasar', 'user' => 'Siti Rahmawati'],
                        ['tgl' => '01 Nov 2026', 'no' => 'OPN-2026-0001', 'jenis' => 'penyesuaian', 'in' => 200, 'out' => 0, 'saldo' => 200, 'ket' => 'Saldo awal implementasi GudangHUB', 'user' => 'Budi Santoso'],
                    ] as $m)
                        <tr class="hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500">{{ $m['tgl'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-bold text-slate-900">{{ $m['no'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$m['jenis']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold text-emerald-700">{{ $m['in'] > 0 ? '+' . $m['in'] : '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold text-rose-600">{{ $m['out'] > 0 ? '-' . $m['out'] : '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right font-bold text-slate-900">{{ $m['saldo'] }} kg</td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $m['ket'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500">{{ $m['user'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
