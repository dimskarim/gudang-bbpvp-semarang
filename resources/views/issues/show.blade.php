@extends('layouts.app')

@section('title', 'Berita Acara Pengambilan ' . $code)
@section('page-title', 'Pengambilan Barang / ' . $code)

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <x-page-header title="Berita Acara Pengambilan — {{ $code }}" description="Dokumen pengeluaran aktual barang dari gudang berdasarkan permintaan asal.">
        <x-slot:actions>
            <a href="{{ route('issues.index') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 print:hidden">&larr; Kembali</a>
            <button type="button" data-print-page class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700 print:hidden">Cetak Berita Acara</button>
        </x-slot:actions>
    </x-page-header>

    <div class="rounded-xl border border-slate-200/80 bg-white p-8">
        <div class="border-b border-slate-200 pb-5 text-center">
            <img src="{{ asset('images/logo-kemnaker.png') }}" alt="Logo KEMNAKER" class="mx-auto mb-2.5 h-11 w-11 object-contain">
            <p class="text-xs font-medium text-slate-500">BBPVP Semarang &mdash; GudangHUB</p>
            <h2 class="mt-1 text-lg font-semibold text-slate-900">Berita Acara Pengambilan Barang</h2>
            <p class="mt-1 text-xs tabular-nums text-slate-500">Nomor: {{ $code }} &bull; Tanggal: 07 Desember 2026</p>
        </div>

        <dl class="mt-6 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-xs text-slate-500">Permintaan Asal</dt><dd class="font-medium tabular-nums text-brand-600">REQ-2026-0038</dd></div>
            <div><dt class="text-xs text-slate-500">Kegiatan Pelatihan</dt><dd class="font-medium text-slate-900">Las SMAW 3G — Angkatan II</dd></div>
            <div><dt class="text-xs text-slate-500">Petugas Gudang</dt><dd>Siti Rahmawati, A.Md</dd></div>
            <div><dt class="text-xs text-slate-500">Penerima Barang</dt><dd>Andi Pratama, S.T. (Kejuruan Teknik Las)</dd></div>
        </dl>

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 border border-slate-200 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-600">
                    <tr>
                        <th class="w-16 px-4 py-2.5">Nomor</th>
                        <th class="px-4 py-2.5">Nama Barang</th>
                        <th class="px-4 py-2.5">Diminta</th>
                        <th class="px-4 py-2.5">Diambil Saat Ini</th>
                        <th class="px-4 py-2.5">Sisa Permintaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="px-4 py-3 tabular-nums text-slate-500">1</td>
                        <td class="px-4 py-3 font-medium text-slate-900">Elektroda Las E6013 2.6mm</td>
                        <td class="px-4 py-3 tabular-nums">100 kg</td>
                        <td class="px-4 py-3 tabular-nums font-semibold">70 kg</td>
                        <td class="px-4 py-3 tabular-nums font-medium text-amber-700">30 kg</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-8 text-center text-xs text-slate-600">
            <div>
                <p>Yang Menyerahkan (Petugas Gudang),</p>
                <div class="h-16"></div>
                <p class="font-semibold text-slate-900 underline">Siti Rahmawati, A.Md</p>
            </div>
            <div>
                <p>Yang Menerima,</p>
                <div class="h-16"></div>
                <p class="font-semibold text-slate-900 underline">Andi Pratama, S.T.</p>
            </div>
        </div>
    </div>
</div>
@endsection
