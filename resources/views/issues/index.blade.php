@extends('layouts.app')

@section('title', 'Pengambilan Barang')
@section('page-title', 'Pengambilan Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Transaksi Pengambilan Barang" description="Catat pengeluaran aktual berdasarkan permintaan barang. Stok berkurang saat transaksi diposting.">
        <x-slot:actions>
            <a href="{{ route('issues.create') }}"
               class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                + Catat Pengambilan
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Nomor &amp; Tanggal</th>
                        <th class="px-5 py-3">Ref. Permintaan</th>
                        <th class="px-5 py-3">Penerima &amp; Petugas Gudang</th>
                        <th class="px-5 py-3">Ringkasan Barang Keluar</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['no' => 'ISS-2026-0031', 'tgl' => '07 Des 2026', 'req' => 'REQ-2026-0038', 'penerima' => 'Andi Pratama, S.T.', 'petugas' => 'Siti Rahmawati', 'ringkas' => 'Elektroda E6013 (70 kg — Parsial)', 'status' => 'diposting'],
                        ['no' => 'ISS-2026-0030', 'tgl' => '06 Des 2026', 'req' => 'REQ-2026-0035', 'penerima' => 'Bagian Umum', 'petugas' => 'Siti Rahmawati', 'ringkas' => 'Freon R32 & Pipa AC (12 pcs)', 'status' => 'diposting'],
                        ['no' => 'ISS-2026-0029', 'tgl' => '03 Des 2026', 'req' => 'REQ-2026-0032', 'penerima' => 'Dewi Lestari, S.Pd', 'petugas' => 'Siti Rahmawati', 'ringkas' => 'Kain Katun Toyobo (40 m)', 'status' => 'diposting'],
                    ] as $iss)
                        <tr class="hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="block font-mono text-xs font-bold text-slate-900">{{ $iss['no'] }}</span>
                                <span class="block text-xs text-slate-400">{{ $iss['tgl'] }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-semibold text-brand-700">
                                <a href="{{ route('requests.show', ['code' => $iss['req']]) }}" class="hover:underline">{{ $iss['req'] }}</a>
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                <p class="font-semibold text-slate-800">Penerima: {{ $iss['penerima'] }}</p>
                                <p class="text-slate-500">Petugas: {{ $iss['petugas'] }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $iss['ringkas'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$iss['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <a href="{{ route('issues.show', ['code' => $iss['no']]) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-brand-300">Detail &amp; BA</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="3" :total="31" />
    </div>
</div>
@endsection
