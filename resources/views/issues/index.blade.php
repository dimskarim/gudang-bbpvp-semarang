@extends('layouts.app')

@section('title', 'Pengambilan Barang')
@section('page-title', 'Pengambilan Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Penyerahan &amp; Berita Acara" description="Catat penyerahan barang fisik dan cetak Berita Acara (BA) beserta Daftar Bahan.">
        <x-slot:actions>
            <a href="{{ route('issues.create') }}" class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Catat Pengambilan</span>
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
                        ['no' => 'ISS-2026-0031', 'tgl' => '24 Feb 2026', 'req' => 'REQ-2026-0038', 'keg' => 'Pengadaan ATK LSP', 'penerima' => 'Nur Tri Anggraini, S.Pd. (LSP)', 'petugas' => 'Jumadi (Tim Pendukung PPK)', 'ringkas' => 'Paket ATK LSP (34 item, 108 unit)', 'status' => 'diposting'],
                    ] as $iss)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $iss['tgl'] }}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('issues.show', ['code' => $iss['no']]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $iss['ringkas'] }}</a>
                                <p class="text-xs text-slate-400">
                                    Untuk: <a href="{{ route('requests.show', ['code' => $iss['req']]) }}" class="hover:text-brand-600 hover:underline">{{ $iss['keg'] }}</a>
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
        <x-pagination :perPage="20" :from="1" :to="1" :total="1" />
    </div>
</div>
@endsection
