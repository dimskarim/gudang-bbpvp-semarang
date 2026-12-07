@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<div class="flex min-h-screen flex-col lg:flex-row">
    <!-- Panel Kiri: Informasi Instansi & Sistem -->
    <div class="relative hidden lg:flex lg:w-5/12 xl:w-1/2 flex-col justify-between overflow-hidden bg-gradient-to-br from-brand-800 via-brand-700 to-slate-900 p-10 xl:p-14 text-white">
        <!-- Aksen Geometri Halus -->
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-white/5 blur-2xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-brand-400/10 blur-2xl"></div>

        <!-- Brand -->
        <div class="relative flex items-center gap-3.5">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/25 backdrop-blur-sm">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
            </div>
            <div>
                <p class="text-xl font-bold tracking-tight">GudangHUB</p>
                <p class="text-xs font-medium text-brand-100">BBPVP Semarang</p>
            </div>
        </div>

        <!-- Deskripsi Sistem -->
        <div class="relative my-auto max-w-lg py-10">
            <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-brand-100 ring-1 ring-white/15">
                Sistem Persediaan &amp; Pengeluaran Bahan
            </span>
            <h1 class="mt-4 text-3xl font-bold leading-snug tracking-tight xl:text-4xl">
                Pengelolaan Gudang Pelatihan yang Terstruktur &amp; Terlacak.
            </h1>
            <dl class="mt-8 grid grid-cols-2 gap-4 border-t border-white/15 pt-6 text-sm">
                <div>
                    <dt class="text-xs text-brand-200">Kontrol Stok</dt>
                    <dd class="mt-1 font-semibold text-white">Real-time &amp; Anti Negatif</dd>
                </div>
                <div>
                    <dt class="text-xs text-brand-200">Dokumentasi</dt>
                    <dd class="mt-1 font-semibold text-white">Checklist &amp; Audit Trail</dd>
                </div>
            </dl>
        </div>

        <!-- Footer Kiri -->
        <p class="relative text-xs text-brand-200/80">
            &copy; {{ date('Y') }} GudangHUB &mdash; Balai Besar Pelatihan Vokasi dan Produktivitas Semarang
        </p>
    </div>

    <!-- Panel Kanan: Form Login -->
    <div class="flex flex-1 flex-col justify-center px-5 py-10 sm:px-10 lg:px-14 xl:px-20 bg-slate-50">
        <div class="mx-auto w-full max-w-md">
            <!-- Header Mobile -->
            <div class="mb-8 flex items-center gap-3 lg:hidden">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-600 text-white shadow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </div>
                <div>
                    <p class="text-lg font-bold text-slate-900">GudangHUB</p>
                    <p class="text-xs text-slate-500">BBPVP Semarang</p>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm sm:p-8">
                <div class="mb-6">
                    <h2 class="text-xl font-bold tracking-tight text-slate-900">Masuk ke Akun Anda</h2>
                    <p class="mt-1 text-sm text-slate-500">Masukkan username dan password yang telah terdaftar.</p>
                </div>

                @if ($errors->any())
                <x-alert type="error" class="mb-5" title="Gagal Masuk">
                    {{ $errors->first() }}
                </x-alert>
                @endif

                <form method="POST" action="{{ route('login.preview') }}" class="space-y-5">
                    @csrf

                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-slate-700">
                            Username
                        </label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </span>
                            <input id="username"
                                name="username"
                                type="text"
                                value="{{ old('username', 'admin.gudang') }}"
                                autocomplete="username"
                                required
                                placeholder="contoh: admin.gudang"
                                class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-900 placeholder-slate-400 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        </div>
                        @error('username')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">
                            Password
                        </label>
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </span>
                            <input id="password"
                                name="password"
                                type="password"
                                value="••••••••"
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan password"
                                class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-11 text-sm text-slate-900 placeholder-slate-400 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                            <button type="button"
                                data-toggle-password="password"
                                aria-label="Tampilkan atau sembunyikan password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember & Bantuan -->
                    <div class="flex items-center justify-between text-xs">
                        <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            <span>Ingat sesi saya</span>
                        </label>
                        <span class="text-slate-400">Lupa password? Hubungi Super Admin</span>
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
                        <span>Masuk</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Pintasan Preview Dashboard per Role -->
            <div class="mt-5 rounded-xl border border-slate-200 bg-white/80 p-4 text-xs text-slate-600">
                <p class="font-semibold text-slate-700 mb-2">Preview Tampilan Dashboard per Role (UI Mode):</p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('dashboard', ['role' => 'super_admin']) }}"
                        class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-medium text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                        Super Admin
                    </a>
                    <a href="{{ route('dashboard', ['role' => 'admin_gudang']) }}"
                        class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-medium text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                        Admin Gudang
                    </a>
                    <a href="{{ route('dashboard', ['role' => 'panitia']) }}"
                        class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-medium text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                        Panitia / Petugas
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection