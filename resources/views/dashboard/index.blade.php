@extends('layouts.app')

@section('title', 'Ringkasan')
@section('page-title', 'Ringkasan')

@php
    $activeRole = $activeRole ?? 'super_admin';
    $periode = $periode ?? 'bulan_ini';
    $isPanitia = in_array($activeRole, ['pegawai', 'panitia'], true);
@endphp

@section('content')
<div class="space-y-6">
    <!-- Header & Filter -->
    <x-page-header title="Ringkasan Gudang"
                   description="{{ $isPanitia ? 'Pantau status permintaan barang dan kebutuhan bahan pelatihan Anda.' : 'Ringkasan persediaan, transaksi gudang, dan hal yang perlu ditindaklanjuti.' }}">
        <x-slot:actions>
            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center">
                <input type="hidden" name="role" value="{{ $activeRole }}">
                <select id="filter-periode" name="periode" onchange="this.form.submit()"
                        class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-500 focus:outline-none">
                    <option value="hari_ini" @selected($periode === 'hari_ini')>Hari Ini</option>
                    <option value="7_hari" @selected($periode === '7_hari')>7 Hari Terakhir</option>
                    <option value="bulan_ini" @selected($periode === 'bulan_ini')>Bulan Ini</option>
                    <option value="tahun_ini" @selected($periode === 'tahun_ini')>Tahun Berjalan</option>
                </select>
            </form>

            @if($isPanitia)
                <a href="{{ route('requests.create') }}" class="btn btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    <span>Ajukan Permintaan</span>
                </a>
            @else
                <a href="{{ route('receipts.create') }}" class="btn btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    <span>Catat Barang Masuk</span>
                </a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <!-- Alur Singkat (Ringkas & Tidak Rame) -->
    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-200/80 bg-white px-4 py-3 text-xs">
        <span class="font-medium text-slate-500">Alur Kerja:</span>
        <div class="flex flex-wrap items-center gap-1.5">
            @if(!$isPanitia)
                <a href="{{ route('training-materials.index') }}" class="rounded-md px-2 py-1 font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">1. Rencana Bahan</a>
                <svg class="h-3.5 w-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                <a href="{{ route('receipts.create') }}" class="rounded-md px-2 py-1 font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">2. Barang Masuk</a>
                <svg class="h-3.5 w-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                <a href="{{ route('requests.index') }}" class="rounded-md px-2 py-1 font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">3. Permintaan</a>
                <svg class="h-3.5 w-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                <a href="{{ route('issues.index') }}" class="rounded-md px-2 py-1 font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">4. Penyerahan &amp; BA</a>
                <svg class="h-3.5 w-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                <a href="{{ route('documents.index') }}" class="rounded-md px-2 py-1 font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">5. Stok &amp; Berkas</a>
            @else
                <a href="{{ route('training-materials.index') }}" class="rounded-md px-2 py-1 font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">1. Rencana Bahan</a>
                <svg class="h-3.5 w-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                <a href="{{ route('requests.create') }}" class="rounded-md px-2 py-1 font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">2. Ajukan Permintaan</a>
                <svg class="h-3.5 w-3.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                <a href="{{ route('requests.index') }}" class="rounded-md px-2 py-1 font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">3. Riwayat &amp; Ambil Barang</a>
            @endif
        </div>
    </div>

    <!-- 1 Kartu Statistik Terpadu (4 Kolom Bersih) -->
    @if(!$isPanitia)
        <div class="grid grid-cols-1 divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200/80 bg-white sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
            <a href="{{ route('stocks.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Total Daftar Bahan</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ $stats['total_in_qty'] }}</p>
                <p class="mt-1 text-xs text-slate-400">Dari {{ $stats['total_items'] }} jenis barang (Stok sisa: {{ $stats['total_stock_qty'] }})</p>
            </a>
            <a href="{{ route('receipts.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Barang Masuk</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ $stats['receipts_count'] }}</p>
                <p class="mt-1 text-xs text-slate-400">Transaksi penerimaan diposting</p>
            </a>
            <a href="{{ route('requests.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Permintaan &amp; Penyerahan</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ $stats['requests_count'] }} <span class="text-sm font-normal text-slate-400">/ {{ $stats['issues_count'] }}</span></p>
                <p class="mt-1 text-xs text-slate-400">Total permintaan / pengambilan</p>
            </a>
            <a href="{{ route('documents.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Pegawai &amp; Berkas</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ $stats['employees_count'] }} <span class="text-sm font-normal text-slate-400">pegawai</span></p>
                <p class="mt-1 text-xs text-brand-600">{{ $stats['docs_ready'] }} / {{ $stats['docs_total'] }} berkas tersedia</p>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200/80 bg-white sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
            <a href="{{ route('requests.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Permintaan Saya</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ $myRequests->count() }}</p>
                <p class="mt-1 text-xs text-slate-400">Riwayat pengajuan saya</p>
            </a>
            <a href="{{ route('requests.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Menunggu Diproses</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ $myRequests->whereIn('status', ['diajukan', 'diproses', 'sebagian'])->count() }}</p>
                <p class="mt-1 text-xs text-slate-400">Permintaan aktif</p>
            </a>
            <a href="{{ route('requests.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Selesai Diambil</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ $myRequests->where('status', 'selesai')->count() }}</p>
                <p class="mt-1 text-xs text-slate-400">Permintaan terpenuhi</p>
            </a>
            <a href="{{ route('training-materials.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Kegiatan Aktif</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ $activities->count() }}</p>
                <p class="mt-1 text-xs text-slate-400">Kejuruan &amp; LSP</p>
            </a>
        </div>
    @endif

    <!-- Konten Utama: 2 Kolom Seimbang -->
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <!-- Kiri (2/3): Aktivitas Transaksi Terbaru -->
        <section class="xl:col-span-2 overflow-hidden rounded-xl border border-slate-200/80 bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h3 class="text-sm font-semibold text-slate-900">
                    {{ $isPanitia ? 'Riwayat Permintaan Terakhir' : 'Aktivitas Transaksi Terbaru' }}
                </h3>
                <a href="{{ route('requests.index') }}" class="text-xs font-medium text-brand-600 hover:underline">Lihat semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-16 px-5 py-3">Nomor</th>
                            <th class="px-5 py-3">Jenis</th>
                            <th class="px-5 py-3">Keterangan</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @if($isPanitia)
                            @forelse($myRequests as $row)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $row->bagian }}</td>
                                    <td class="px-5 py-3.5">
                                        <a href="{{ route('requests.show', ['code' => $row->code]) }}" class="font-medium text-slate-800 hover:text-brand-600">{{ $row->keperluan }}</a>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$row->status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-6 text-center text-slate-400">Belum ada permintaan barang.</td></tr>
                            @endforelse
                        @else
                            @forelse($recentTransactions as $row)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $row['jenis'] }}</td>
                                    <td class="px-5 py-3.5">
                                        <a href="{{ $row['url'] }}" class="font-medium text-slate-800 hover:text-brand-600">{{ $row['ket'] }}</a>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$row['status']" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-6 text-center text-slate-400">Belum ada aktivitas transaksi.</td></tr>
                            @endforelse
                        @endif
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Kanan (1/3): Panel Ringkas dengan Tab Bersih -->
        <section class="rounded-xl border border-slate-200/80 bg-white flex flex-col">
            @if(!$isPanitia)
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                    <h3 class="text-sm font-semibold text-slate-900">Tindak Lanjut</h3>
                    <div class="inline-flex rounded-lg bg-slate-100 p-0.5 text-xs" role="tablist">
                        <button type="button" data-dash-tab="permintaan" class="dash-tab-btn rounded-md bg-brand-600 px-2.5 py-1 font-medium text-white shadow-sm">Permintaan</button>
                        <button type="button" data-dash-tab="dokumen" class="dash-tab-btn rounded-md px-2.5 py-1 font-medium text-slate-600 hover:text-brand-700">Dokumen</button>
                        <button type="button" data-dash-tab="pelatihan" class="dash-tab-btn rounded-md px-2.5 py-1 font-medium text-slate-600 hover:text-brand-700">Pelatihan</button>
                    </div>
                </div>

                <!-- Tab 1: Permintaan -->
                <div id="dash-panel-permintaan" class="dash-tab-panel divide-y divide-slate-100">
                    @foreach($pendingRequests as $req)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="truncate text-sm font-medium text-slate-900">{{ $req->activity?->nama ?? $req->keperluan }}</span>
                                    <x-status-badge :status="$req->status" />
                                </div>
                                <p class="mt-0.5 truncate text-xs text-slate-500">{{ $req->bagian }} - {{ $req->requester_name }}</p>
                            </div>
                            <a href="{{ route('requests.show', ['code' => $req->code]) }}" class="shrink-0 text-xs font-medium text-brand-600 hover:underline">{{ $req->status === 'selesai' ? 'Detail' : 'Proses' }}</a>
                        </div>
                    @endforeach
                </div>

                <!-- Tab 2: Dokumen -->
                <div id="dash-panel-dokumen" class="dash-tab-panel hidden divide-y divide-slate-100">
                    @forelse($missingDocs as $doc)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-900">{{ $doc->doc_type }}</p>
                                <p class="mt-0.5 truncate text-xs text-amber-600">{{ $doc->title }} (Belum tersedia)</p>
                            </div>
                            <a href="{{ route('documents.index') }}" class="shrink-0 text-xs font-medium text-brand-600 hover:underline">Upload</a>
                        </div>
                    @empty
                        <div class="px-5 py-6 text-center text-xs text-slate-400">Semua berkas wajib tersedia.</div>
                    @endforelse
                </div>

                <!-- Tab 3: Pelatihan -->
                <div id="dash-panel-pelatihan" class="dash-tab-panel hidden divide-y divide-slate-100">
                    @foreach($activities as $act)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-900">{{ $act->nama }}</p>
                                <p class="mt-0.5 truncate text-xs text-slate-500">{{ $act->kejuruan }}, {{ $act->pj }}</p>
                            </div>
                            <a href="{{ route('training-materials.index', ['activity' => $act->kode]) }}" class="shrink-0 text-xs font-medium text-brand-600 hover:underline">Detail</a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h3 class="text-sm font-semibold text-slate-900">Bahan Pelatihan Saya</h3>
                    <a href="{{ route('training-materials.index') }}" class="text-xs font-medium text-brand-600 hover:underline">Detail</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($activities->take(3) as $act)
                        <div class="px-5 py-4">
                            <p class="text-sm font-medium text-slate-900">{{ $act->nama }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $act->kejuruan }} - {{ $act->tgl }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-dash-tab]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-dash-tab');
            document.querySelectorAll('.dash-tab-btn').forEach((b) => {
                b.classList.remove('bg-brand-600', 'text-white', 'shadow-sm');
                b.classList.add('text-slate-600');
            });
            btn.classList.add('bg-brand-600', 'text-white', 'shadow-sm');
            btn.classList.remove('text-slate-600');

            document.querySelectorAll('.dash-tab-panel').forEach((panel) => {
                panel.classList.toggle('hidden', panel.id !== `dash-panel-${target}`);
            });
        });
    });
</script>
@endpush
