<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - GudangHUB BBPVP Semarang</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kemnaker.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $isPegawaiPortal = ($authUser?->isPegawai() ?? false)
        && !($authUser?->canAccessModule('receipts') ?? false)
        && !($authUser?->canAccessModule('issues') ?? false)
        && !($authUser?->canAccessModule('documents_reports') ?? false)
        && !($authUser?->canAccessModule('master') ?? false)
        && !($authUser?->canAccessModule('admin') ?? false);
@endphp
<body class="h-full bg-[#f4f7fc] text-sm text-slate-700 font-sans">
    <div class="min-h-full">
        @if(!$isPegawaiPortal)
            @include('layouts.partials.sidebar', ['activeRole' => $activeRole ?? 'super_admin'])
        @endif

        <div class="flex min-h-screen min-w-0 flex-col {{ $isPegawaiPortal ? '' : 'lg:pl-64' }} print:pl-0">
            @if($isPegawaiPortal)
                @include('pegawai.tata-letak.navbar')
            @else
                @include('layouts.partials.topbar', ['activeRole' => $activeRole ?? 'super_admin'])
            @endif

            <main class="flex-1 min-w-0 {{ $isPegawaiPortal ? 'mx-auto w-full max-w-6xl' : '' }} px-4 py-6 sm:px-6 lg:px-8 print:p-0">
                @if (session('success'))
                    <x-alert type="success" class="mb-5 print:hidden">{{ session('success') }}</x-alert>
                @endif

                @if ($errors->any())
                    <x-alert type="error" class="mb-5 print:hidden" title="Periksa Input">
                        {{ $errors->first() }}
                    </x-alert>
                @endif

                <div id="ui-toast"
                     class="mb-5 hidden items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 print:hidden">
                    <p id="ui-toast-message" class="font-medium"></p>
                    <button type="button" id="ui-toast-close" class="rounded-lg px-2 py-1 text-xs font-medium text-emerald-700 hover:bg-emerald-100">
                        Tutup
                    </button>
                </div>

                @yield('content')
            </main>

            <footer class="border-t border-blue-100/90 bg-white/90 px-4 py-3 text-xs text-slate-500 sm:px-6 lg:px-8 print:hidden">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <span class="font-medium text-brand-700">GudangHUB - BBPVP Semarang</span>
                    <span>Sistem Informasi Persediaan &amp; Pengeluaran Bahan</span>
                </div>
            </footer>
        </div>
    </div>

    <!-- Modal Panduan Alur Penggunaan (Akses dari halaman mana saja) -->
    <x-modal id="modal-panduan-alur" title="Cara Menggunakan GudangHUB (Sesuai Alur Paket SP Excel)" maxWidth="max-w-2xl">
        <div class="space-y-4 text-sm">
            @if($isPegawaiPortal)
            <p class="text-slate-600">Ajukan permintaan barang ke gudang dan pantau status pengambilannya dalam 2 langkah mudah:</p>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <a href="{{ route('requests.create') }}" class="rounded-xl border border-blue-100 bg-brand-50/40 p-3.5 hover:border-brand-300 transition">
                    <p class="text-xs font-bold text-brand-700">1. AJUKAN PERMINTAAN (Form 3)</p>
                    <p class="mt-1 font-medium text-slate-900">Isi keperluan &amp; daftar barang</p>
                    <p class="mt-1 text-xs text-slate-500">Pilih barang atau muat paket SP, lalu kirim pengajuan ke petugas gudang.</p>
                </a>
                <a href="{{ route('requests.index') }}" class="rounded-xl border border-emerald-200 bg-emerald-50/40 p-3.5 hover:border-emerald-300 transition">
                    <p class="text-xs font-bold text-emerald-700">2. RIWAYAT &amp; PANTAU STATUS</p>
                    <p class="mt-1 font-medium text-slate-900">Cek kesiapan &amp; detail pengambilan</p>
                    <p class="mt-1 text-xs text-slate-500">Pantau status pemenuhan dan jumlah barang yang sudah atau belum diambil.</p>
                </a>
            </div>
            @else
            <p class="text-slate-600">Seluruh dokumen terhubung ke <strong>Nomor SP / Paket Kegiatan</strong> tanpa perlu copy-paste file Excel berulang kali:</p>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <a href="{{ route('training-materials.index') }}" class="rounded-xl border border-blue-100 bg-brand-50/40 p-3.5 hover:border-brand-300 transition">
                    <p class="text-xs font-bold text-brand-700">1. RENCANA BAHAN (Form 1 - Opsional)</p>
                    <p class="mt-1 font-medium text-slate-900">Susun usulan bahan pelatihan</p>
                    <p class="mt-1 text-xs text-slate-500">Untuk pengadaan ATK rutin bagian, dapat langsung mulai dari Barang Masuk per SP.</p>
                </a>
                <a href="{{ route('receipts.create') }}" class="rounded-xl border border-emerald-200 bg-emerald-50/40 p-3.5 hover:border-emerald-300 transition">
                    <p class="text-xs font-bold text-emerald-700">2. BARANG MASUK PER SP (+ Stok)</p>
                    <p class="mt-1 font-medium text-slate-900">Catat SP &amp; salin-tempel daftar bahan</p>
                    <p class="mt-1 text-xs text-slate-500">Item baru otomatis masuk Master Barang &amp; membentuk ceklis 8 berkas SP.</p>
                </a>
                <a href="{{ route('requests.index') }}" class="rounded-xl border border-amber-200 bg-amber-50/40 p-3.5 hover:border-amber-300 transition">
                    <p class="text-xs font-bold text-amber-700">3. PERMINTAAN (Form 3) &amp; BA (- Stok)</p>
                    <p class="mt-1 font-medium text-slate-900">Ajukan permintaan &amp; cetak Berita Acara</p>
                    <p class="mt-1 text-xs text-slate-500">Terhubung ke Nomor SP; BA &amp; Daftar Bahan terbentuk otomatis dengan tanggal terbilang.</p>
                </a>
                <a href="{{ route('documents.index') }}" class="rounded-xl border border-indigo-200 bg-indigo-50/40 p-3.5 hover:border-indigo-300 transition">
                    <p class="text-xs font-bold text-indigo-700">4. FORM 2, FORM 4 &amp; CEKLIS 8 BERKAS</p>
                    <p class="mt-1 font-medium text-slate-900">Pantau kelengkapan berkas per Nomor SP</p>
                    <p class="mt-1 text-xs text-slate-500">Cek Kartu Bahan (Form 2), lapor sisa Baik/Rusak/Usang (Form 4), &amp; ceklis 8 berkas SP.</p>
                </a>
            </div>
            <div class="rounded-lg bg-slate-50 p-3 text-xs text-slate-600">
                <strong class="text-slate-800">Tips:</strong> Data nominatif pegawai (`Nomi`), penyedia, dan kegiatan tersimpan di menu <strong>Data Master</strong>, sehingga nama &amp; NIP penanda tangan langsung terpilih.
            </div>
            @endif
            <div class="flex justify-end">
                <button type="button" data-modal-close="modal-panduan-alur" class="btn btn-primary btn-sm">Mengerti</button>
            </div>
        </div>
    </x-modal>

    @stack('scripts')
</body>
</html>
