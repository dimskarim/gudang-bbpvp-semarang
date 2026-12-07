@extends('layouts.app')

@section('title', 'Ubah Password')
@section('page-title', 'Ubah Password')

@section('content')
<div class="mx-auto max-w-lg space-y-6">
    <x-page-header title="Ubah Password" description="Perbarui kata sandi akun Anda secara berkala." />

    <div class="rounded-xl border border-slate-200/80 bg-white p-6 shadow-sm">
        <form class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-slate-700">Password Saat Ini *</label>
                <input type="password" placeholder="Masukkan password lama" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700">Password Baru *</label>
                <input type="password" placeholder="Minimal 8 karakter" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700">Konfirmasi Password Baru *</label>
                <input type="password" placeholder="Ulangi password baru" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('dashboard') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="button" data-demo-action="Password Anda berhasil diperbarui (simulasi UI)." class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan Password</button>
            </div>
        </form>
    </div>
</div>
@endsection
