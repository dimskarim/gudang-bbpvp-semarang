@extends('layouts.app')

@section('title', 'Ringkasan')
@section('page-title', 'Ringkasan')

@php
    $activeRole = $activeRole ?? 'super_admin';
    $periode = $periode ?? 'bulan_ini';
    $isPanitia = $activeRole === 'panitia';
@endphp

@section('content')
<div class="space-y-6">
    <!-- Header & Filter -->
    <x-page-header title="Ringkasan Gudang"
                   description="{{ $isPanitia ? 'Pantau status permintaan barang dan kebutuhan bahan pelatihan Anda.' : 'Ringkasan persediaan, transaksi gudang, dan hal yang perlu ditindaklanjuti.' }}">
        <x-slot:actions>
            <form method="GET" action="{{ route('dashboard') }}" class="flex md:hidden items-center">
                <input type="hidden" name="periode" value="{{ $periode }}">
                <select name="role" onchange="this.form.submit()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="super_admin" @selected($activeRole === 'super_admin')>Super Admin</option>
                    <option value="admin_gudang" @selected($activeRole === 'admin_gudang')>Admin Gudang</option>
                    <option value="panitia" @selected($activeRole === 'panitia')>Panitia</option>
                </select>
            </form>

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
                <a href="{{ route('requests.create') }}" class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                    + Ajukan Permintaan
                </a>
            @else
                <a href="{{ route('receipts.create') }}" class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                    + Catat Barang Masuk
                </a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Baris Ringkasan Statistik (4 Kolom Rapi) -->
    @if(!$isPanitia)
        <div class="grid grid-cols-1 divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200/80 bg-white sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
            <a href="{{ route('stocks.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Total Stok Gudang</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">4.820</p>
                <p class="mt-1 text-xs text-slate-400">Dari 148 jenis barang</p>
            </a>
            <a href="{{ route('receipts.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Barang Masuk</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">24</p>
                <p class="mt-1 text-xs text-slate-400">21 diposting, 3 draft</p>
            </a>
            <a href="{{ route('requests.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Permintaan &amp; Pengambilan</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">38 <span class="text-sm font-normal text-slate-400">/ 31</span></p>
                <p class="mt-1 text-xs text-amber-600">5 permintaan perlu diproses</p>
            </a>
            <a href="{{ route('documents.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Pelatihan &amp; Dokumen</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">7 <span class="text-sm font-normal text-slate-400">aktif</span></p>
                <p class="mt-1 text-xs text-amber-600">3 dokumen belum lengkap</p>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-200/80 bg-white sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x">
            <a href="{{ route('requests.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Permintaan Saya</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">8</p>
                <p class="mt-1 text-xs text-slate-400">Total pengajuan periode ini</p>
            </a>
            <a href="{{ route('requests.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Menunggu Diproses</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">2</p>
                <p class="mt-1 text-xs text-slate-400">Sedang disiapkan gudang</p>
            </a>
            <a href="{{ route('requests.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Diambil Sebagian</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">1</p>
                <p class="mt-1 text-xs text-amber-600">Sisa masih bisa diambil</p>
            </a>
            <a href="{{ route('training-materials.index') }}" class="block p-5 transition hover:bg-slate-50/70">
                <p class="text-xs font-medium text-slate-500">Pelatihan Terkait</p>
                <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">2</p>
                <p class="mt-1 text-xs text-slate-400">Sedang berjalan</p>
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
                            <th class="px-5 py-3">Nomor</th>
                            <th class="px-5 py-3">Jenis</th>
                            <th class="px-5 py-3">Keterangan</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @if($isPanitia)
                            @foreach([
                                ['no' => 'REQ-2026-0038', 'jenis' => 'Pelatihan', 'ket' => 'Las SMAW 3G — Elektroda E6013 (70/100 kg)', 'status' => 'sebagian'],
                                ['no' => 'REQ-2026-0037', 'jenis' => 'Pelatihan', 'ket' => 'Instalasi Listrik Bangunan (45 item)', 'status' => 'diajukan'],
                                ['no' => 'REQ-2026-0032', 'jenis' => 'Pelatihan', 'ket' => 'Tata Busana Menjahit Dasar (40 meter)', 'status' => 'selesai'],
                            ] as $row)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums">
                                        <a href="{{ route('requests.show', ['code' => $row['no']]) }}" class="text-slate-900 hover:text-brand-600">{{ $row['no'] }}</a>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $row['jenis'] }}</td>
                                    <td class="px-5 py-3.5 text-slate-700">{{ $row['ket'] }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$row['status']" /></td>
                                </tr>
                            @endforeach
                        @else
                            @foreach([
                                ['no' => 'ISS-2026-0031', 'jenis' => 'Pengambilan', 'ket' => 'Las SMAW 3G — Elektroda E6013 (70 kg)', 'status' => 'diposting', 'url' => route('issues.show', ['code' => 'ISS-2026-0031'])],
                                ['no' => 'REQ-2026-0038', 'jenis' => 'Permintaan', 'ket' => 'Las SMAW 3G — Praktik Minggu II (70/100)', 'status' => 'sebagian', 'url' => route('requests.show', ['code' => 'REQ-2026-0038'])],
                                ['no' => 'RCV-2026-0024', 'jenis' => 'Barang Masuk', 'ket' => 'CV Sumber Teknik Jaya (120 item)', 'status' => 'diposting', 'url' => route('receipts.show', ['code' => 'RCV-2026-0024'])],
                                ['no' => 'REQ-2026-0037', 'jenis' => 'Permintaan', 'ket' => 'Instalasi Listrik Bangunan Sederhana', 'status' => 'diajukan', 'url' => route('requests.show', ['code' => 'REQ-2026-0037'])],
                                ['no' => 'RCV-2026-0023', 'jenis' => 'Barang Masuk', 'ket' => 'PT Kabel Nusantara (belum masuk stok)', 'status' => 'draft', 'url' => route('receipts.show', ['code' => 'RCV-2026-0023'])],
                            ] as $row)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums">
                                        <a href="{{ $row['url'] }}" class="text-slate-900 hover:text-brand-600">{{ $row['no'] }}</a>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-slate-500">{{ $row['jenis'] }}</td>
                                    <td class="px-5 py-3.5 text-slate-700">{{ $row['ket'] }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$row['status']" /></td>
                                </tr>
                            @endforeach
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
                        <button type="button" data-dash-tab="permintaan" class="dash-tab-btn rounded-md bg-white px-2.5 py-1 font-medium text-slate-900 shadow-sm">Permintaan</button>
                        <button type="button" data-dash-tab="dokumen" class="dash-tab-btn rounded-md px-2.5 py-1 font-medium text-slate-500 hover:text-slate-800">Dokumen</button>
                        <button type="button" data-dash-tab="pelatihan" class="dash-tab-btn rounded-md px-2.5 py-1 font-medium text-slate-500 hover:text-slate-800">Pelatihan</button>
                    </div>
                </div>

                <!-- Tab 1: Permintaan -->
                <div id="dash-panel-permintaan" class="dash-tab-panel divide-y divide-slate-100">
                    @foreach([
                        ['no' => 'REQ-2026-0038', 'ket' => 'Las SMAW 3G (70/100 unit)', 'status' => 'sebagian', 'cta' => 'Keluarkan Sisa'],
                        ['no' => 'REQ-2026-0037', 'ket' => 'Instalasi Listrik (45 item)', 'status' => 'diajukan', 'cta' => 'Siapkan'],
                        ['no' => 'REQ-2026-0035', 'ket' => 'Pemeliharaan AC (12/30 pcs)', 'status' => 'diproses', 'cta' => 'Lanjutkan'],
                    ] as $req)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium tabular-nums text-slate-900">{{ $req['no'] }}</span>
                                    <x-status-badge :status="$req['status']" />
                                </div>
                                <p class="mt-0.5 truncate text-xs text-slate-500">{{ $req['ket'] }}</p>
                            </div>
                            <a href="{{ route('requests.show', ['code' => $req['no']]) }}" class="shrink-0 text-xs font-medium text-brand-600 hover:underline">{{ $req['cta'] }}</a>
                        </div>
                    @endforeach
                </div>

                <!-- Tab 2: Dokumen -->
                <div id="dash-panel-dokumen" class="dash-tab-panel hidden divide-y divide-slate-100">
                    @foreach([
                        ['trx' => 'RCV-2026-0024', 'ket' => 'Kurang: BAHP Gudang (75%)'],
                        ['trx' => 'ISS-2026-0031', 'ket' => 'Kurang: Foto Pengambilan (50%)'],
                        ['trx' => 'RCV-2026-0022', 'ket' => 'Kurang: Faktur & Dokumentasi (50%)'],
                    ] as $doc)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                            <div class="min-w-0">
                                <p class="text-sm font-medium tabular-nums text-slate-900">{{ $doc['trx'] }}</p>
                                <p class="mt-0.5 truncate text-xs text-amber-600">{{ $doc['ket'] }}</p>
                            </div>
                            <a href="{{ route('documents.index') }}" class="shrink-0 text-xs font-medium text-brand-600 hover:underline">Upload</a>
                        </div>
                    @endforeach
                </div>

                <!-- Tab 3: Pelatihan -->
                <div id="dash-panel-pelatihan" class="dash-tab-panel hidden divide-y divide-slate-100">
                    @foreach([
                        ['nama' => 'Las SMAW 3G — Angkatan II', 'ket' => 'Teknik Las • 74% terpenuhi'],
                        ['nama' => 'Instalasi Listrik Bangunan', 'ket' => 'Teknik Listrik • 45% terpenuhi'],
                        ['nama' => 'Tata Busana Menjahit Dasar', 'ket' => 'Fashion • 92% terpenuhi'],
                    ] as $act)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-900">{{ $act['nama'] }}</p>
                                <p class="mt-0.5 truncate text-xs text-slate-500">{{ $act['ket'] }}</p>
                            </div>
                            <a href="{{ route('training-materials.index') }}" class="shrink-0 text-xs font-medium text-brand-600 hover:underline">Detail</a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h3 class="text-sm font-semibold text-slate-900">Bahan Pelatihan Saya</h3>
                    <a href="{{ route('training-materials.index') }}" class="text-xs font-medium text-brand-600 hover:underline">Detail</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach([
                        ['nama' => 'Las SMAW 3G — Angkatan II', 'ket' => '74% terpenuhi • 8 item tersisa'],
                        ['nama' => 'Las GMAW Dasar — Angkatan I', 'ket' => '100% terpenuhi'],
                    ] as $act)
                        <div class="px-5 py-4">
                            <p class="text-sm font-medium text-slate-900">{{ $act['nama'] }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $act['ket'] }}</p>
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
                b.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                b.classList.add('text-slate-500');
            });
            btn.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
            btn.classList.remove('text-slate-500');

            document.querySelectorAll('.dash-tab-panel').forEach((panel) => {
                panel.classList.toggle('hidden', panel.id !== `dash-panel-${target}`);
            });
        });
    });
</script>
@endpush
