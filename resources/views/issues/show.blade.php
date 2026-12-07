@extends('layouts.app')

@section('title', 'Berita Acara Pengambilan ' . $code)
@section('page-title', 'Pengambilan Barang / ' . $code)

@section('content')
<div class="space-y-6">
    <x-page-header title="Detail &amp; Berita Acara Pengambilan — {{ $code }}" description="Dokumen pengeluaran aktual barang dari gudang berdasarkan permintaan asal.">
        <x-slot:actions>
            <a href="{{ route('issues.index') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 print:hidden">&larr; Kembali</a>
            <button type="button" data-print-page class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm print:hidden">Cetak Berita Acara</button>
        </x-slot:actions>
    </x-page-header>

    <!-- Pratinjau Dokumen Berita Acara -->
    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <div class="border-b-2 border-slate-800 pb-4 text-center">
            <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">BBPVP Semarang &mdash; GudangHUB</p>
            <h2 class="mt-1 text-xl font-bold uppercase tracking-wide text-slate-900">Berita Acara Pengambilan Barang</h2>
            <p class="mt-1 font-mono text-xs text-slate-600">Nomor: {{ $code }} &bull; Tanggal: 07 Desember 2026</p>
        </div>

        <dl class="mt-6 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
            <div><dt class="text-xs text-slate-500">Nomor Permintaan Asal</dt><dd class="font-mono font-bold text-brand-700">REQ-2026-0038</dd></div>
            <div><dt class="text-xs text-slate-500">Kegiatan Pelatihan</dt><dd class="font-semibold">Las SMAW 3G — Angkatan II</dd></div>
            <div><dt class="text-xs text-slate-500">Petugas Gudang</dt><dd>Siti Rahmawati, A.Md</dd></div>
            <div><dt class="text-xs text-slate-500">Penerima Barang</dt><dd>Andi Pratama, S.T. (Kejuruan Teknik Las)</dd></div>
        </dl>

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 border border-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-600">
                    <tr>
                        <th class="px-4 py-2.5">Kode Barang</th>
                        <th class="px-4 py-2.5">Nama Barang</th>
                        <th class="px-4 py-2.5">Diminta</th>
                        <th class="px-4 py-2.5">Diambil Saat Ini</th>
                        <th class="px-4 py-2.5">Sisa Permintaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">BRG-LAS-001</td>
                        <td class="px-4 py-3 font-semibold">Elektroda Las E6013 2.6mm</td>
                        <td class="px-4 py-3">100 kg</td>
                        <td class="px-4 py-3 font-bold">70 kg</td>
                        <td class="px-4 py-3 text-amber-700 font-semibold">30 kg</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-8 text-center text-xs text-slate-600">
            <div>
                <p>Yang Menyerahkan (Petugas Gudang),</p>
                <div class="h-16"></div>
                <p class="font-bold text-slate-900 underline">Siti Rahmawati, A.Md</p>
            </div>
            <div>
                <p>Yang Menerima,</p>
                <div class="h-16"></div>
                <p class="font-bold text-slate-900 underline">Andi Pratama, S.T.</p>
            </div>
        </div>
    </div>
</div>
@endsection
