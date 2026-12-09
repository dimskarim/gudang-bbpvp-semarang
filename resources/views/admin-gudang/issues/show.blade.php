@extends('layouts.app')

@section('title', 'Berita Acara Pengambilan ' . $issue->code)
@section('page-title', 'Pengambilan Barang / ' . $issue->code)

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <x-page-header title="Berita Acara Pengambilan - {{ $issue->code }}" description="Dokumen pengeluaran aktual barang dari gudang berdasarkan permintaan asal.">
        <x-slot:actions>
            <a href="{{ route('issues.index') }}" class="btn btn-secondary print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
            <a href="{{ route('documents.index', $issue->nomor_sp ? ['sp' => $issue->nomor_sp] : []) }}" class="btn btn-secondary print:hidden">Cek Berkas SP</a>
            <button type="button" data-print-page class="btn btn-primary print:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" /></svg>
                <span>Cetak Berita Acara</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="rounded-xl border border-slate-200/80 bg-white p-8">
        <div class="border-b border-slate-200 pb-5 text-center">
            <img src="{{ asset('images/logo-kemnaker.png') }}" alt="Logo KEMNAKER" class="mx-auto mb-2.5 h-11 w-11 object-contain">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Kementerian Ketenagakerjaan Republik Indonesia</p>
            <p class="text-xs font-medium text-slate-600">Balai Besar Pelatihan Vokasi dan Produktivitas (BBPVP) Semarang</p>
            <h2 class="mt-2 text-lg font-semibold text-slate-900">BERITA ACARA PENGAMBILAN BARANG</h2>
            <p class="mt-1 text-xs tabular-nums text-slate-500">Nomor: {{ $issue->code }} | Tanggal: {{ $issue->issue_date->translatedFormat('d F Y') }}</p>
        </div>

        <p class="mt-5 text-sm leading-relaxed text-slate-700">
            {{ $spelledDate }}, kami yang bertanda tangan di bawah ini:
        </p>

        <div class="mt-4 grid grid-cols-1 gap-4 rounded-lg border border-slate-100 bg-slate-50/50 p-4 text-sm sm:grid-cols-2">
            <div>
                <p class="text-xs font-semibold text-slate-500">1. PIHAK PERTAMA (Penerima)</p>
                <p class="mt-1 font-medium text-slate-900">{{ $issue->pihak_pertama_nama }}</p>
                <p class="text-xs tabular-nums text-slate-500">NIP. {{ $issue->pihak_pertama_nip ?? '-' }}</p>
                <p class="text-xs text-slate-600">{{ $issue->pihak_pertama_jabatan ?? 'Kajur / Instruktur' }} ({{ $issue->bagian ?? '-' }})</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500">2. PIHAK KEDUA (Yang Menyerahkan)</p>
                <p class="mt-1 font-medium text-slate-900">{{ $issue->pihak_kedua_nama }}</p>
                <p class="text-xs tabular-nums text-slate-500">NIP. {{ $issue->pihak_kedua_nip ?? '-' }}</p>
                <p class="text-xs text-slate-600">{{ $issue->pihak_kedua_jabatan ?? 'Tim Pendukung PPK' }} (BBPVP Semarang)</p>
            </div>
        </div>

        <dl class="mt-5 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-slate-500">Nomor SP</dt><dd class="font-medium tabular-nums text-slate-900">{{ $issue->nomor_sp ?? ($issue->materialRequest?->code ?? '-') }}</dd></div>
            <div><dt class="text-xs text-slate-500">Nama Kegiatan</dt><dd class="font-medium text-slate-900">{{ $issue->activity?->nama ?? '-' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Bagian / Kejuruan</dt><dd>{{ $issue->bagian ?? '-' }} (BBPVP Semarang)</dd></div>
            <div><dt class="text-xs text-slate-500">Keterangan</dt><dd>{{ $issue->notes ?? '-' }}</dd></div>
        </dl>

        <div class="mt-6">
            <h3 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Lampiran Daftar Bahan</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 border border-slate-200 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-600">
                        <tr>
                            <th class="w-16 px-4 py-2.5">Nomor</th>
                            <th class="px-4 py-2.5">Nama Barang</th>
                            <th class="px-4 py-2.5">Spesifikasi</th>
                            <th class="px-4 py-2.5 text-right">Jumlah</th>
                            <th class="px-4 py-2.5">Satuan</th>
                            <th class="px-4 py-2.5">Ket</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($issue->items as $it)
                            <tr>
                                <td class="px-4 py-3 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $it->item->nama }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $it->item->spek ?? '-' }}</td>
                                <td class="px-4 py-3 text-right tabular-nums font-semibold">{{ $it->qty }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $it->item->unit?->simbol ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-400">{{ $it->ket ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <p class="mt-5 text-xs text-slate-500">Demikian Berita Acara ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

        <div class="mt-8 grid grid-cols-2 gap-8 text-center text-xs text-slate-600">
            <div>
                <p>PIHAK KEDUA</p>
                <p class="text-slate-400">{{ $issue->pihak_kedua_jabatan ?? 'Tim Pendukung PPK' }}</p>
                <div class="h-16"></div>
                <p class="font-semibold text-slate-900 underline">{{ $issue->pihak_kedua_nama }}</p>
                <p class="tabular-nums">NIP. {{ $issue->pihak_kedua_nip ?? '-' }}</p>
            </div>
            <div>
                <p>PIHAK PERTAMA</p>
                <p class="text-slate-400">Penerima</p>
                <div class="h-16"></div>
                <p class="font-semibold text-slate-900 underline">{{ $issue->pihak_pertama_nama }}</p>
                <p class="tabular-nums">NIP. {{ $issue->pihak_pertama_nip ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
