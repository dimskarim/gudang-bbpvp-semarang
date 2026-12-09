@extends('layouts.app')

@section('title', 'Portal Pegawai')
@section('page-title', 'Beranda Pegawai')

@php
    $canTraining = $authUser?->canAccessModule('training_materials') ?? false;
    $canRequests = $authUser?->canAccessModule('requests') ?? false;
@endphp

@section('content')
<div class="space-y-8 py-2">
    <!-- Hero Landing: Bersih, Cerah, Tema Biru -->
    <section class="relative overflow-hidden rounded-3xl border border-blue-100 bg-gradient-to-b from-blue-50/90 via-sky-50/40 to-white px-6 py-10 text-center shadow-sm shadow-blue-900/[0.03] sm:px-12 sm:py-12">
        <div class="pointer-events-none absolute -top-24 left-1/2 h-56 w-96 -translate-x-1/2 rounded-full bg-brand-200/30 blur-3xl"></div>

        <div class="relative mx-auto max-w-2xl">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200/80 bg-white px-3.5 py-1 text-xs font-medium text-brand-700 shadow-sm">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                Portal Layanan Gudang - BBPVP Semarang
            </span>

            <h1 class="mt-5 text-2xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                Halo, <span class="text-brand-700">{{ $authUser?->name ?? 'Pegawai' }}</span>
            </h1>

            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                Ajukan permintaan barang per paket SP atau kegiatan pelatihan, lalu pantau status kesiapan pengambilan Anda secara langsung.
            </p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                @if($canRequests)
                    <a href="{{ route('requests.create') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-b from-brand-500 to-brand-600 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-brand-600/20 transition hover:from-brand-600 hover:to-brand-700 active:scale-[0.99]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        <span>Ajukan Permintaan Barang</span>
                    </a>
                @endif
                @if($canTraining)
                    <a href="{{ route('training-materials.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-white px-5 py-3 text-sm font-semibold text-brand-700 shadow-sm transition hover:border-brand-300 hover:bg-blue-50/50">
                        <span>Rencana Bahan (Form 1)</span>
                    </a>
                @endif
            </div>

            <!-- Strip Ringkasan Minimalis -->
            <div class="mx-auto mt-8 inline-flex flex-wrap items-center justify-center gap-x-6 gap-y-2 rounded-2xl border border-blue-100 bg-white/90 px-6 py-3 text-xs text-slate-600">
                <span class="flex items-center gap-1.5">
                    <strong class="text-sm font-bold tabular-nums text-slate-900">{{ $myTotalCount }}</strong> Total Pengajuan
                </span>
                <span class="hidden h-3.5 w-px bg-slate-200 sm:inline-block"></span>
                <span class="flex items-center gap-1.5">
                    <strong class="text-sm font-bold tabular-nums text-brand-700">{{ $myPendingCount }}</strong> Sedang Diproses
                </span>
                <span class="hidden h-3.5 w-px bg-slate-200 sm:inline-block"></span>
                <span class="flex items-center gap-1.5">
                    <strong class="text-sm font-bold tabular-nums text-emerald-700">{{ $myDoneCount }}</strong> Selesai Diambil
                </span>
            </div>
        </div>
    </section>

    <!-- 3 Langkah Alur Ringkas -->
    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <a href="{{ $canTraining ? route('training-materials.index') : '#' }}"
           class="group flex items-start gap-4 rounded-2xl border border-blue-100 bg-white p-5 transition hover:border-brand-300 hover:shadow-sm">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-xs font-bold text-brand-700 ring-1 ring-brand-200/70 group-hover:bg-brand-600 group-hover:text-white transition">01</span>
            <div>
                <h2 class="text-sm font-semibold text-slate-900 group-hover:text-brand-700">Rencana &amp; Sisa Bahan</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">Catat kebutuhan (Form 1) atau sisa bahan selesai pelatihan (Form 4).</p>
            </div>
        </a>

        <a href="{{ $canRequests ? route('requests.create') : '#' }}"
           class="group flex items-start gap-4 rounded-2xl border border-blue-100 bg-white p-5 transition hover:border-brand-300 hover:shadow-sm">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-xs font-bold text-brand-700 ring-1 ring-brand-200/70 group-hover:bg-brand-600 group-hover:text-white transition">02</span>
            <div>
                <h2 class="text-sm font-semibold text-slate-900 group-hover:text-brand-700">Ajukan Paket (Form 3)</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">Muat seluruh barang 1 paket SP sekaligus dan cek stok gudang.</p>
            </div>
        </a>

        <a href="{{ $canRequests ? route('requests.index') : '#' }}"
           class="group flex items-start gap-4 rounded-2xl border border-blue-100 bg-white p-5 transition hover:border-brand-300 hover:shadow-sm">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-xs font-bold text-brand-700 ring-1 ring-brand-200/70 group-hover:bg-brand-600 group-hover:text-white transition">03</span>
            <div>
                <h2 class="text-sm font-semibold text-slate-900 group-hover:text-brand-700">Pantau &amp; Ambil Barang</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">Lihat progres pemenuhan sebelum serah terima Berita Acara.</p>
            </div>
        </a>
    </section>

    <!-- Daftar Pengajuan Terbaru (Fokus Tunggal yang Bersih) -->
    <section class="overflow-hidden rounded-2xl border border-blue-100 bg-white">
        <div class="flex items-center justify-between border-b border-blue-100/80 px-6 py-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Pengajuan Permintaan Terbaru</h2>
                <p class="text-xs text-slate-400">Klik baris untuk melihat detail barang dan sisa yang belum diambil.</p>
            </div>
            @if($canRequests)
                <a href="{{ route('requests.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700 hover:underline">Lihat Semua &rarr;</a>
            @endif
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($myRequests as $req)
                <a href="{{ route('requests.show', ['code' => $req->code]) }}"
                   class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 transition hover:bg-blue-50/35">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-semibold tabular-nums text-brand-700">{{ $req->code }}</span>
                            <span class="text-xs text-slate-400">{{ $req->request_date->format('d M Y') }}</span>
                            @if($req->nomor_sp)
                                <span class="rounded-md bg-blue-50 px-2 py-0.5 text-[11px] font-medium text-brand-700">SP: {{ $req->nomor_sp }}</span>
                            @endif
                        </div>
                        <p class="mt-1 truncate text-sm text-slate-700">{{ $req->keperluan }}</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="text-xs text-slate-400">{{ $req->items_count }} item</span>
                        <x-status-badge :status="$req->status" />
                    </div>
                </a>
            @empty
                <div class="px-6 py-10 text-center">
                    <p class="text-sm text-slate-500">Anda belum memiliki pengajuan permintaan barang.</p>
                    @if($canRequests)
                        <a href="{{ route('requests.create') }}" class="btn btn-primary btn-sm mt-3">Ajukan Permintaan Pertama</a>
                    @endif
                </div>
            @endforelse
        </div>
    </section>

    <!-- Strip Kegiatan Aktif Ringkas -->
    @if($activities->isNotEmpty())
        <section class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-blue-100/80 bg-white/80 px-5 py-3.5 text-xs">
            <div class="flex flex-wrap items-center gap-2">
                <span class="font-semibold text-slate-600">Kegiatan Aktif:</span>
                @foreach($activities as $act)
                    <a href="{{ $canTraining ? route('training-materials.index', ['activity' => $act->kode]) : '#' }}"
                       class="rounded-lg border border-blue-100 bg-blue-50/50 px-2.5 py-1 font-medium text-brand-800 hover:border-brand-300 hover:bg-blue-50">
                        {{ $act->nama }}
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
