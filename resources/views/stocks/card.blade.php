@extends('layouts.app')

@section('title', 'Riwayat Stok ' . $code)
@section('page-title', 'Stok Gudang / Riwayat Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Riwayat Stok (Kartu Stok) - {{ $code }}" description="Urutan waktu barang masuk, keluar, dan penyesuaian stok beserta petugasnya.">
        <x-slot:actions>
            <a href="{{ route('stocks.index') }}" class="btn btn-secondary print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
            <button type="button" data-print-page class="btn btn-primary print:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" /></svg>
                <span>Cetak Kartu Stok</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        @php $curItem = collect($items)->firstWhere('kode', $code) ?? ($items[0] ?? ['kode' => 'BRG-ATK-001', 'nama' => 'Remover stapler', 'spek' => 'SDI', 'satuan' => 'pcs', 'jumlah' => 3]); @endphp
        <div class="p-6">
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <div><dt class="text-xs text-slate-500">Kode Barang</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $curItem['kode'] }}</dd></div>
                <div><dt class="text-xs text-slate-500">Nama Barang &amp; Spesifikasi</dt><dd class="font-medium text-slate-900">{{ $curItem['nama'] }}</dd><dd class="text-xs text-slate-400">{{ $curItem['spek'] }}</dd></div>
                <div><dt class="text-xs text-slate-500">Lokasi Penyimpanan</dt><dd>Gudang Utama BBPVP Semarang</dd></div>
                <div><dt class="text-xs text-slate-500">Sisa Stok Saat Ini</dt><dd class="font-semibold tabular-nums text-slate-900">0 {{ $curItem['satuan'] }}</dd></div>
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
                            ['tgl' => '24 Feb 2026', 'no' => 'ISS-2026-0031', 'jenis' => 'keluar', 'in' => 0, 'out' => $curItem['jumlah'], 'saldo' => 0, 'ket' => 'Diambil untuk Pengadaan ATK LSP (Nur Tri Anggraini, S.Pd.)', 'user' => 'Jumadi'],
                            ['tgl' => '13 Feb 2026', 'no' => 'RCV-2026-0024', 'jenis' => 'masuk', 'in' => $curItem['jumlah'], 'out' => 0, 'saldo' => $curItem['jumlah'], 'ket' => 'Barang masuk dari CV. Setia (Pengadaan ATK LSP)', 'user' => 'Jumadi'],
                        ] as $m)
                            <tr class="hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-6 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-slate-500">{{ $m['tgl'] }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5"><x-status-badge :status="$m['jenis']" /></td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right tabular-nums font-medium text-emerald-700">{{ $m['in'] > 0 ? '+' . $m['in'] : '-' }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right tabular-nums font-medium text-rose-600">{{ $m['out'] > 0 ? '-' . $m['out'] : '-' }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right tabular-nums font-semibold text-slate-900">{{ $m['saldo'] }} {{ $curItem['satuan'] }}</td>
                                <td class="px-6 py-3.5">
                                    <p class="text-slate-700">{{ $m['ket'] }}</p>
                                    <p class="text-xs text-slate-400">{{ $m['no'] }} - Petugas: {{ $m['user'] }}</p>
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
