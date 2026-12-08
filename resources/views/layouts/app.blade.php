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
<body class="h-full bg-[#f4f7fc] text-sm text-slate-700 font-sans">
    <div class="min-h-full">
        @include('layouts.partials.sidebar', ['activeRole' => $activeRole ?? 'super_admin'])

        <div class="flex min-h-screen flex-col lg:pl-64 print:pl-0">
            @include('layouts.partials.topbar', ['activeRole' => $activeRole ?? 'super_admin'])

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 print:p-0">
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
    <x-modal id="modal-panduan-alur" title="Cara Menggunakan GudangHUB (4 Langkah Utama)" maxWidth="max-w-2xl">
        <div class="space-y-4 text-sm">
            <p class="text-slate-600">Aplikasi ini menggantikan pencatatan Excel manual menjadi alur yang urut dan otomatis menghitung stok:</p>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <a href="{{ route('training-materials.index') }}" class="rounded-xl border border-blue-100 bg-brand-50/40 p-3.5 hover:border-brand-300 transition">
                    <p class="text-xs font-bold text-brand-700">1. RENCANA BAHAN (Form 1)</p>
                    <p class="mt-1 font-medium text-slate-900">Catat kebutuhan bahan kegiatan</p>
                    <p class="mt-1 text-xs text-slate-500">Hanya perkiraan kebutuhan. Belum mengurangi stok gudang.</p>
                </a>
                <a href="{{ route('receipts.create') }}" class="rounded-xl border border-emerald-200 bg-emerald-50/40 p-3.5 hover:border-emerald-300 transition">
                    <p class="text-xs font-bold text-emerald-700">2. BARANG MASUK (+ Stok)</p>
                    <p class="mt-1 font-medium text-slate-900">Terima kiriman dari penyedia</p>
                    <p class="mt-1 text-xs text-slate-500">Bisa langsung salin-tempel dari Excel/Sheet. Stok otomatis bertambah.</p>
                </a>
                <a href="{{ route('requests.index') }}" class="rounded-xl border border-amber-200 bg-amber-50/40 p-3.5 hover:border-amber-300 transition">
                    <p class="text-xs font-bold text-amber-700">3. PERMINTAAN &amp; PENYERAHAN (- Stok)</p>
                    <p class="mt-1 font-medium text-slate-900">Proses permintaan &amp; cetak BA</p>
                    <p class="mt-1 text-xs text-slate-500">Bagian/kejuruan minta barang (Form 3), lalu gudang serahkan &amp; cetak Berita Acara.</p>
                </a>
                <a href="{{ route('documents.index') }}" class="rounded-xl border border-indigo-200 bg-indigo-50/40 p-3.5 hover:border-indigo-300 transition">
                    <p class="text-xs font-bold text-indigo-700">4. STOK, BERKAS &amp; SISA BAHAN</p>
                    <p class="mt-1 font-medium text-slate-900">Pantau sisa stok &amp; 8 berkas wajib</p>
                    <p class="mt-1 text-xs text-slate-500">Cek Kartu Stok (Form 2), lengkapi berkas/foto, &amp; lapor sisa bahan (Form 4).</p>
                </a>
            </div>
            <div class="rounded-lg bg-slate-50 p-3 text-xs text-slate-600">
                <strong class="text-slate-800">Tips:</strong> Data pegawai, barang, penyedia, dan kegiatan cukup diatur sekali di menu <strong>Data Master</strong> di sidebar kiri.
            </div>
            <div class="flex justify-end">
                <button type="button" data-modal-close="modal-panduan-alur" class="btn btn-primary btn-sm">Mengerti</button>
            </div>
        </div>
    </x-modal>

    @stack('scripts')
</body>
</html>
