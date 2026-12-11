@extends('layouts.app')

@section('title', 'Portal Pegawai')
@section('page-title', 'Beranda Pegawai')

@php
$canRequests = $authUser?->canAccessModule('requests') ?? false;
@endphp

@section('content')
<div class="space-y-8">
    <!-- Hero Banner (Tema Biru Bersih & Ringkas) -->
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-700 via-brand-600 to-blue-900 px-6 py-9 text-white shadow-md shadow-brand-900/10 sm:px-10 sm:py-11">
        <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-sky-300/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/4 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>

        <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-xl">
                <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-sky-100 ring-1 ring-white/25 backdrop-blur-sm">
                    Portal Layanan Gudang - BBPVP Semarang
                </span>
                <h1 class="mt-4 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    Halo, {{ $authUser?->name ?? 'Pegawai' }}
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-blue-100/90">
                    Ajukan permintaan barang ke gudang per kegiatan atau paket SP dengan cepat, lalu pantau kesiapan pengambilan Anda di sini.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    @if($canRequests)
                    <a href="{{ route('requests.create') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-2.5 text-sm font-semibold text-brand-700 shadow-sm transition hover:bg-blue-50 active:scale-[0.99]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Ajukan Permintaan Barang</span>
                    </a>
                    <a href="{{ route('requests.index') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-sm font-medium text-white backdrop-blur-sm transition hover:bg-white/20">
                        <span>Riwayat Pengajuan</span>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Ringkasan Angka (Frosted Blue Glass) -->
            <div class="grid grid-cols-3 gap-3 lg:w-80 shrink-0">
                <div class="rounded-xl border border-white/15 bg-white/10 p-4 text-center backdrop-blur-sm">
                    <p class="text-2xl font-bold tabular-nums text-amber-300">{{ $myTotalCount }}</p>
                    <p class="mt-1 text-xs font-medium text-blue-100/90">Total Pengajuan</p>
                </div>
                <div class="rounded-xl border border-white/15 bg-white/10 p-4 text-center backdrop-blur-sm">
                    <p class="text-2xl font-bold tabular-nums text-sky-200">{{ $myPendingCount }}</p>
                    <p class="mt-1 text-xs font-medium text-blue-100/90">Diproses</p>
                </div>
                <div class="rounded-xl border border-white/15 bg-white/10 p-4 text-center backdrop-blur-sm">
                    <p class="text-2xl font-bold tabular-nums text-emerald-300">{{ $myDoneCount }}</p>
                    <p class="mt-1 text-xs font-medium text-blue-100/90">Selesai</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 2 Langkah Layanan (Seragam Tema Biru) -->
    <section>
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-base font-semibold text-slate-900">Akses Cepat Layanan</h2>
            <span class="text-xs text-slate-400">Alur pengajuan barang gudang</span>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <a href="{{ $canRequests ? route('requests.create') : '#' }}"
                class="group rounded-2xl border border-blue-100 bg-white p-6 transition duration-150 hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-md hover:shadow-brand-900/[0.04]">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 ring-1 ring-brand-200/60 transition group-hover:bg-brand-600 group-hover:text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-sm font-semibold text-slate-900 group-hover:text-brand-700">1. Ajukan Permintaan (Form 3)</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">
                    Muat 1 paket SP dalam sekali klik atau isi daftar barang, lihat stok gudang real-time, lalu kirim pengajuan.
                </p>
            </a>

            <a href="{{ $canRequests ? route('requests.index') : '#' }}"
                class="group rounded-2xl border border-blue-100 bg-white p-6 transition duration-150 hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-md hover:shadow-brand-900/[0.04]">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600 ring-1 ring-brand-200/60 transition group-hover:bg-brand-600 group-hover:text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-sm font-semibold text-slate-900 group-hover:text-brand-700">2. Riwayat &amp; Pantau Status</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">
                    Cek status pemenuhan dan rincian barang yang sudah atau belum diambil sebelum serah terima di gudang.
                </p>
            </a>
        </div>
    </section>

    <!-- Konten Utama: Riwayat Pengajuan + Kegiatan Aktif -->
    <section class="">
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white">
            <div class="flex items-center justify-between border-b border-blue-100/80 bg-brand-50/30 px-6 py-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Riwayat Pengajuan Terakhir</h3>
                </div>
                @if($canRequests)
                <a href="{{ route('requests.index') }}" class="text-xs font-semibold text-brand-900 hover:text-brand-700 hover:underline">Lihat Semua</a>
                @endif
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($myRequests as $req)
                <a href="{{ route('requests.show', ['code' => $req->code]) }}"
                    class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 transition hover:bg-brand-50/30">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-6 min-w-[1.5rem] items-center justify-center rounded-md bg-brand-50 px-1.5 text-xs font-semibold tabular-nums text-brand-700">{{ $loop->iteration }}</span>
                            <span class="text-xs text-slate-400">{{ $req->request_date->format('d M Y') }}</span>
                        </div>
                        <p class="mt-0.5 truncate text-sm text-slate-700">{{ $req->keperluan }}</p>
                        <p class="text-xs text-slate-400">{{ $req->items_count }} jenis barang</p>
                    </div>
                    <x-status-badge :status="$req->status" />
                </a>
                @empty
                <div class="px-6 py-10 text-center">
                    <p class="text-sm text-slate-500">Belum ada pengajuan permintaan barang.</p>
                    @if($canRequests)
                    <a href="{{ route('requests.create') }}" class="btn btn-primary btn-sm mt-3">Ajukan Permintaan Pertama</a>
                    @endif
                </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection