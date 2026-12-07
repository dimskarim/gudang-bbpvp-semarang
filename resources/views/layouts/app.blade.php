<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — GudangHUB BBPVP Semarang</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 text-slate-800 font-sans">
    <div class="min-h-full">
        @include('layouts.partials.sidebar', ['activeRole' => $activeRole ?? 'super_admin'])

        <div class="flex min-h-screen flex-col lg:pl-72 print:pl-0">
            @include('layouts.partials.topbar', ['activeRole' => $activeRole ?? 'super_admin'])

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 print:p-0">
                <!-- Toast info simulasi interaksi UI -->
                <div id="ui-toast"
                     class="mb-5 hidden items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 print:hidden">
                    <p id="ui-toast-message" class="font-medium"></p>
                    <button type="button" id="ui-toast-close" class="rounded-lg px-2 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                        Tutup
                    </button>
                </div>

                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white px-4 py-3.5 text-xs text-slate-500 sm:px-6 lg:px-8 print:hidden">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <span>GudangHUB &mdash; Sistem Informasi Manajemen Persediaan &amp; Pengeluaran Bahan Gudang</span>
                    <span>BBPVP Semarang</span>
                </div>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
