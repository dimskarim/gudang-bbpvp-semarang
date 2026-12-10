@extends('layouts.app')

@section('title', 'Ubah Password')
@section('page-title', 'Ubah Password')

@section('content')
<div class="mx-auto max-w-lg space-y-6">
    <x-page-header title="Ubah Password" description="Perbarui kata sandi akun Anda secara mandiri dan berkala." />

    <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm">
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-blue-100 bg-brand-50/50 px-4 py-3 text-xs text-brand-800">
            <svg class="h-4 w-4 shrink-0 text-brand-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
            </svg>
            <span>Gunakan minimal 6 karakter dan pastikan password baru berbeda dari password saat ini.</span>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf

            <div>
                <label for="current_password" class="block text-xs font-semibold text-slate-700">Password Saat Ini *</label>
                <div class="relative mt-1.5">
                    <input id="current_password" type="password" name="current_password" required autocomplete="current-password"
                        placeholder="Masukkan password saat ini"
                        class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-3.5 pr-11 text-sm text-slate-900 placeholder-slate-400 transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                    <button type="button" data-toggle-password="current_password" aria-label="Tampilkan atau sembunyikan password saat ini" aria-pressed="false"
                        class="absolute inset-y-0 right-0 flex items-center justify-center px-3.5 text-slate-400 transition hover:text-brand-600 active:scale-90 focus:outline-none">
                        <span class="relative block h-4 w-4">
                            <svg data-eye-open class="absolute inset-0 h-4 w-4 transition-all duration-200 ease-out opacity-100 scale-100 rotate-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg data-eye-closed class="pointer-events-none absolute inset-0 h-4 w-4 transition-all duration-200 ease-out opacity-0 scale-75 rotate-12" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </span>
                    </button>
                </div>
                @error('current_password')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="new_password" class="block text-xs font-semibold text-slate-700">Password Baru *</label>
                <div class="relative mt-1.5">
                    <input id="new_password" type="password" name="password" required minlength="6" autocomplete="new-password"
                        placeholder="Minimal 6 karakter"
                        class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-3.5 pr-11 text-sm text-slate-900 placeholder-slate-400 transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                    <button type="button" data-toggle-password="new_password" aria-label="Tampilkan atau sembunyikan password baru" aria-pressed="false"
                        class="absolute inset-y-0 right-0 flex items-center justify-center px-3.5 text-slate-400 transition hover:text-brand-600 active:scale-90 focus:outline-none">
                        <span class="relative block h-4 w-4">
                            <svg data-eye-open class="absolute inset-0 h-4 w-4 transition-all duration-200 ease-out opacity-100 scale-100 rotate-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg data-eye-closed class="pointer-events-none absolute inset-0 h-4 w-4 transition-all duration-200 ease-out opacity-0 scale-75 rotate-12" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </span>
                    </button>
                </div>
                @error('password')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700">Konfirmasi Password Baru *</label>
                <div class="relative mt-1.5">
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="6" autocomplete="new-password"
                        placeholder="Ulangi password baru"
                        class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-3.5 pr-11 text-sm text-slate-900 placeholder-slate-400 transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                    <button type="button" data-toggle-password="password_confirmation" aria-label="Tampilkan atau sembunyikan konfirmasi password" aria-pressed="false"
                        class="absolute inset-y-0 right-0 flex items-center justify-center px-3.5 text-slate-400 transition hover:text-brand-600 active:scale-90 focus:outline-none">
                        <span class="relative block h-4 w-4">
                            <svg data-eye-open class="absolute inset-0 h-4 w-4 transition-all duration-200 ease-out opacity-100 scale-100 rotate-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg data-eye-closed class="pointer-events-none absolute inset-0 h-4 w-4 transition-all duration-200 ease-out opacity-0 scale-75 rotate-12" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </span>
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Password</button>
            </div>
        </form>
    </div>
</div>
@endsection
