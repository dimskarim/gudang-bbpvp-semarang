@extends('layouts.app')

@section('title', 'Permintaan Barang')
@section('page-title', 'Permintaan Barang')

@php $isPanitia = ($activeRole ?? 'super_admin') === 'panitia'; @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="{{ $isPanitia ? 'Permintaan Barang Saya' : 'Daftar Permintaan Barang' }}"
                   description="Pengajuan kebutuhan barang pelatihan maupun umum. Stok baru berkurang saat pengambilan diposting.">
        <x-slot:actions>
            <a href="{{ route('requests.create') }}"
               class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                + Ajukan Permintaan
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu: Filter + Tabel -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="requests-table-body">
            <input id="filter-req-search" data-filter-search type="text" placeholder="Cari kegiatan atau pemohon..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-req-jenis" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Jenis</option>
                    <option value="Kegiatan Pelatihan">Kegiatan Pelatihan</option>
                    <option value="Umum">Keperluan Umum</option>
                </select>
                <select id="filter-req-status" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Status</option>
                    <option value="Draft">Draft</option>
                    <option value="Diajukan">Diajukan</option>
                    <option value="Diproses">Diproses</option>
                    <option value="Sebagian Diambil">Sebagian Diambil</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Kegiatan / Keperluan</th>
                        <th class="px-5 py-3">Terpenuhi</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="requests-table-body" class="divide-y divide-slate-100">
                    @foreach([
                        ['no' => 'REQ-2026-0038', 'tgl' => '07 Des 2026', 'jenis' => 'Kegiatan Pelatihan', 'ket' => 'Las SMAW 3G — Angkatan II', 'pemohon' => 'Andi Pratama (Teknik Las)', 'prog' => '70 / 100 unit', 'status' => 'sebagian'],
                        ['no' => 'REQ-2026-0037', 'tgl' => '07 Des 2026', 'jenis' => 'Kegiatan Pelatihan', 'ket' => 'Instalasi Listrik Bangunan Sederhana', 'pemohon' => 'Rudi Hartono (Teknik Listrik)', 'prog' => '0 / 45 item', 'status' => 'diajukan'],
                        ['no' => 'REQ-2026-0035', 'tgl' => '06 Des 2026', 'jenis' => 'Umum', 'ket' => 'Pemeliharaan AC Ruang Teori Gedung B', 'pemohon' => 'Subbag Umum', 'prog' => '12 / 30 pcs', 'status' => 'diproses'],
                        ['no' => 'REQ-2026-0032', 'tgl' => '03 Des 2026', 'jenis' => 'Kegiatan Pelatihan', 'ket' => 'Tata Busana Menjahit Dasar', 'pemohon' => 'Dewi Lestari (Fashion)', 'prog' => '40 / 40 meter', 'status' => 'selesai'],
                    ] as $req)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $req['tgl'] }}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('requests.show', ['code' => $req['no']]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $req['ket'] }}</a>
                                <p class="text-xs text-slate-400">{{ $req['jenis'] }} &bull; {{ $req['pemohon'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-600">{{ $req['prog'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$req['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-3">
                                <a href="{{ route('requests.show', ['code' => $req['no']]) }}" class="text-xs font-medium text-slate-600 hover:text-slate-900">Detail</a>
                                @if(!$isPanitia && in_array($req['status'], ['diajukan', 'diproses', 'sebagian'], true))
                                    <a href="{{ route('issues.create', ['request' => $req['no']]) }}" class="text-xs font-medium text-brand-600 hover:underline">Keluarkan</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada permintaan yang sesuai filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="4" :total="38" />
    </div>
</div>
@endsection
