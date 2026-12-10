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
            <img src="{{ asset('images/logo-putih.png') }}" alt="Logo KEMNAKER" class="h-12 w-12 shrink-0 object-contain">
            <div>
                <p class="text-xl font-bold tracking-tight">Gudang</p>
                <p class="text-xs font-medium text-brand-100">BBPVP Semarang</p>
            </div>
        </div>

        <!-- Deskripsi Sistem -->
        <div class="relative my-auto max-w-lg py-10">
            <span class="inline-flex items-center rounded-full bg-amber-300 px-3 py-1 text-lg font-medium text-amber-900 ring-1 ring-amber-300">
                Sistem Persediaan &amp; Pengeluaran Bahan
            </span>
            <h1 class="mt-4 text-3xl text-white font-bold leading-snug tracking-tight xl:text-4xl">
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
            &copy; {{ date('Y') }} Gudang - Balai Besar Pelatihan Vokasi dan Produktivitas Semarang
        </p>
    </div>

    <!-- Panel Kanan: Form Login -->
    <div class="flex flex-1 flex-col justify-center px-5 py-10 sm:px-10 lg:px-14 xl:px-20 bg-slate-50">
        <div class="mx-auto w-full max-w-lg">
            <!-- Header Mobile -->
            <div class="mb-8 flex items-center gap-3 lg:hidden">
                <img src="{{ asset('images/logo-kemnaker.png') }}" alt="Logo KEMNAKER" class="h-10 w-10 shrink-0 object-contain">
                <div>
                    <p class="text-lg font-bold text-slate-900">GudangHUB</p>
                    <p class="text-xs text-slate-500">BBPVP Semarang</p>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200/90 bg-white p-8 shadow-sm sm:p-10">
                <div class="mb-8 text-center">
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">Masuk</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Silakan masuk menggunakan akun terdaftar.</p>
                </div>

                @if ($errors->any())
                <x-alert type="error" class="mb-6" title="Gagal Masuk">
                    {{ $errors->first() }}
                </x-alert>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-6">
                    @csrf

                    <!-- Username / Email -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-slate-700">
                            Username atau Email
                        </label>
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </span>
                            <input id="username"
                                name="username"
                                type="text"
                                value="{{ old('username') }}"
                                autocomplete="username"
                                required
                                placeholder="Masukkan username atau email"
                                class="block w-full rounded-xl border border-slate-300 bg-white py-3.5 pl-11 pr-4 text-base text-slate-900 placeholder-slate-400 transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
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
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </span>
                            <input id="password"
                                name="password"
                                type="password"
                                value=""
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan password"
                                class="block w-full rounded-xl border border-slate-300 bg-white py-3.5 pl-11 pr-12 text-base text-slate-900 placeholder-slate-400 transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                            <button type="button"
                                data-toggle-password="password"
                                aria-label="Tampilkan atau sembunyikan password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center justify-center px-4 text-slate-400 transition-all duration-150 hover:text-brand-600 active:scale-90 focus:outline-none">
                                <span class="relative block h-5 w-5">
                                    <svg data-eye-open class="absolute inset-0 h-5 w-5 transition-all duration-200 ease-out opacity-100 scale-100 rotate-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <svg data-eye-closed class="absolute inset-0 h-5 w-5 transition-all duration-200 ease-out opacity-0 scale-75 rotate-12 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </span>
                            </button>
                        </div>
                        @error('password')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember & Bantuan -->
                    <div class="flex items-center justify-between text-sm pt-0.5">
                        <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            <span>Ingat sesi saya</span>
                        </label>
                        <span class="text-xs text-slate-400">Lupa password? Hubungi Super Admin</span>
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-b from-brand-500 to-brand-600 px-5 py-3.5 text-base font-semibold text-white shadow-sm shadow-brand-600/20 transition hover:from-brand-600 hover:to-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 active:scale-[0.99]">
                        <span>Masuk</span>
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection