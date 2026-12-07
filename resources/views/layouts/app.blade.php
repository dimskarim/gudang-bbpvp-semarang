<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — GudangHUB BBPVP Semarang</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kemnaker.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 text-sm text-slate-700 font-sans">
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

            <footer class="border-t border-slate-200/80 bg-white px-4 py-3 text-xs text-slate-400 sm:px-6 lg:px-8 print:hidden">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <span>GudangHUB &mdash; BBPVP Semarang</span>
                    <span>Sistem Informasi Persediaan &amp; Pengeluaran Bahan</span>
                </div>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
