@extends('layouts.app')

@section('title', 'Permintaan Barang')
@section('page-title', 'Permintaan Barang')

@php $isPanitia = ($activeRole ?? 'super_admin') === 'panitia'; @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="{{ $isPanitia ? 'Permintaan Barang Saya' : 'Daftar Permintaan Barang' }}"
                   description="Permintaan barang untuk kegiatan pelatihan maupun keperluan umum. Permintaan tidak mengurangi stok sebelum pengambilan diposting.">
        <x-slot:actions>
            <a href="{{ route('requests.create') }}"
               class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                + Buat Permintaan
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- Filter -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <input type="text" placeholder="Cari nomor permintaan atau pemohon..." class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
            <select class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700">
                <option value="">Semua Jenis</option>
                <option>Kegiatan Pelatihan</option>
                <option>Umum (Non-Pelatihan)</option>
            </select>
            <select class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700">
                <option value="">Semua Status</option>
                <option>Draft</option>
                <option>Diajukan</option>
                <option>Diproses</option>
                <option>Sebagian Diambil</option>
                <option>Selesai</option>
                <option>Dibatalkan</option>
            </select>
            <input type="date" class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-700">
        </div>
    </div>

    <!-- Tabel Permintaan -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Nomor &amp; Tanggal</th>
                        <th class="px-5 py-3">Jenis &amp; Kegiatan / Keperluan</th>
                        <th class="px-5 py-3">Pemohon / Kejuruan</th>
                        <th class="px-5 py-3">Pemenuhan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['no' => 'REQ-2026-0038', 'tgl' => '07 Des 2026', 'jenis' => 'Kegiatan Pelatihan', 'ket' => 'Las SMAW 3G — Angkatan II', 'pemohon' => 'Andi Pratama (Teknik Las)', 'prog' => '70 / 100 unit', 'pct' => 70, 'status' => 'sebagian'],
                        ['no' => 'REQ-2026-0037', 'tgl' => '07 Des 2026', 'jenis' => 'Kegiatan Pelatihan', 'ket' => 'Instalasi Listrik Bangunan Sederhana', 'pemohon' => 'Rudi Hartono (Teknik Listrik)', 'prog' => '0 / 45 item', 'pct' => 0, 'status' => 'diajukan'],
                        ['no' => 'REQ-2026-0035', 'tgl' => '06 Des 2026', 'jenis' => 'Umum', 'ket' => 'Pemeliharaan AC Ruang Teori Gedung B', 'pemohon' => 'Subbag Umum', 'prog' => '12 / 30 pcs', 'pct' => 40, 'status' => 'diproses'],
                        ['no' => 'REQ-2026-0032', 'tgl' => '03 Des 2026', 'jenis' => 'Kegiatan Pelatihan', 'ket' => 'Tata Busana Menjahit Dasar', 'pemohon' => 'Dewi Lestari (Fashion)', 'prog' => '40 / 40 meter', 'pct' => 100, 'status' => 'selesai'],
                    ] as $req)
                        <tr class="hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="block font-mono text-xs font-bold text-slate-900">{{ $req['no'] }}</span>
                                <span class="block text-xs text-slate-400">{{ $req['tgl'] }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-block rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">{{ $req['jenis'] }}</span>
                                <p class="mt-1 font-semibold text-slate-900">{{ $req['ket'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-600">{{ $req['pemohon'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 w-20 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-brand-600" style="width: {{ $req['pct'] }}%"></div>
                                    </div>
                                    <span class="text-xs font-medium text-slate-600">{{ $req['prog'] }}</span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$req['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-1.5">
                                <a href="{{ route('requests.show', ['code' => $req['no']]) }}"
                                   class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:border-brand-300 hover:bg-brand-50">Detail</a>
                                @if(!$isPanitia && in_array($req['status'], ['diajukan', 'diproses', 'sebagian'], true))
                                    <a href="{{ route('issues.create', ['request' => $req['no']]) }}"
                                       class="rounded-lg bg-brand-600 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-brand-700">Ambil Barang</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="4" :total="38" />
    </div>
</div>
@endsection
