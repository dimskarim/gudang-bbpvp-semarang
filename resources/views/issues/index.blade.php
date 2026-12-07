@extends('layouts.app')

@section('title', 'Pengambilan Barang')
@section('page-title', 'Pengambilan Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Pengambilan Barang" description="Catat pengeluaran barang berdasarkan permintaan asal. Stok berkurang saat transaksi diposting.">
        <x-slot:actions>
            <a href="{{ route('issues.create') }}"
               class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                + Catat Pengambilan
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu: Filter + Tabel -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="issues-table-body">
            <input data-filter-search type="text" placeholder="Cari barang, penerima, atau no. permintaan..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Status</option>
                    <option value="Diposting">Diposting</option>
                    <option value="Draft">Draft</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Barang Dikeluarkan</th>
                        <th class="px-5 py-3">Penerima</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="issues-table-body" class="divide-y divide-slate-100">
                    @foreach([
                        ['no' => 'ISS-2026-0031', 'tgl' => '07 Des 2026', 'req' => 'REQ-2026-0038', 'penerima' => 'Andi Pratama, S.T.', 'petugas' => 'Siti Rahmawati', 'ringkas' => 'Elektroda E6013 (70 kg — Parsial)', 'status' => 'diposting'],
                        ['no' => 'ISS-2026-0030', 'tgl' => '06 Des 2026', 'req' => 'REQ-2026-0035', 'penerima' => 'Bagian Umum', 'petugas' => 'Siti Rahmawati', 'ringkas' => 'Freon R32 & Pipa AC (12 pcs)', 'status' => 'diposting'],
                        ['no' => 'ISS-2026-0029', 'tgl' => '03 Des 2026', 'req' => 'REQ-2026-0032', 'penerima' => 'Dewi Lestari, S.Pd', 'petugas' => 'Siti Rahmawati', 'ringkas' => 'Kain Katun Toyobo (40 m)', 'status' => 'diposting'],
                    ] as $iss)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $iss['tgl'] }}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('issues.show', ['code' => $iss['no']]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $iss['ringkas'] }}</a>
                                <p class="text-xs text-slate-400">
                                    Permintaan: <a href="{{ route('requests.show', ['code' => $iss['req']]) }}" class="hover:text-brand-600 hover:underline">{{ $iss['req'] }}</a>
                                </p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-slate-800">{{ $iss['penerima'] }}</p>
                                <p class="text-xs text-slate-400">Petugas: {{ $iss['petugas'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$iss['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <a href="{{ route('issues.show', ['code' => $iss['no']]) }}" class="text-xs font-medium text-brand-600 hover:underline">Detail &amp; BA</a>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada pengambilan barang yang cocok.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="3" :total="31" />
    </div>
</div>
@endsection
