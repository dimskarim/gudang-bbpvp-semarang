@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@php
    $activeRole = $activeRole ?? 'super_admin';
    $periode = $periode ?? 'bulan_ini';
    $isPanitia = $activeRole === 'panitia';

    $roleLabels = [
        'super_admin' => 'Super Admin',
        'admin_gudang' => 'Admin Gudang',
        'panitia' => 'Panitia / Petugas',
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Header & Filter Periode -->
    <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-lg font-bold tracking-tight text-slate-900">Ringkasan Operasional Gudang</h2>
                <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700 ring-1 ring-inset ring-brand-200">
                    {{ $roleLabels[$activeRole] ?? 'Super Admin' }}
                </span>
            </div>
            <p class="mt-1 text-sm text-slate-500">
                @if($isPanitia)
                    Pantau status permintaan barang, jadwal pengambilan, dan progres bahan kegiatan pelatihan Anda.
                @else
                    Pantau posisi stok barang, transaksi masuk/keluar, tindak lanjut permintaan, dan kelengkapan dokumen administrasi.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Mobile Role Switcher -->
            <form method="GET" action="{{ route('dashboard') }}" class="flex md:hidden items-center gap-1.5">
                <input type="hidden" name="periode" value="{{ $periode }}">
                <select name="role"
                        onchange="this.form.submit()"
                        class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 focus:border-brand-500 focus:outline-none">
                    <option value="super_admin" @selected($activeRole === 'super_admin')>Role: Super Admin</option>
                    <option value="admin_gudang" @selected($activeRole === 'admin_gudang')>Role: Admin Gudang</option>
                    <option value="panitia" @selected($activeRole === 'panitia')>Role: Panitia</option>
                </select>
            </form>

            <!-- Filter Periode (PRD 6.3) -->
            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                <input type="hidden" name="role" value="{{ $activeRole }}">
                <label for="filter-periode" class="sr-only">Filter Periode</label>
                <select id="filter-periode"
                        name="periode"
                        onchange="this.form.submit()"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-brand-500 focus:outline-none">
                    <option value="hari_ini" @selected($periode === 'hari_ini')>Periode: Hari Ini</option>
                    <option value="7_hari" @selected($periode === '7_hari')>Periode: 7 Hari Terakhir</option>
                    <option value="bulan_ini" @selected($periode === 'bulan_ini')>Periode: Bulan Ini</option>
                    <option value="tahun_ini" @selected($periode === 'tahun_ini')>Periode: Tahun Berjalan</option>
                </select>
            </form>

            @if($isPanitia)
                <a href="{{ route('requests.create') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-brand-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Buat Permintaan</span>
                </a>
            @else
                <a href="{{ route('receipts.create') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-brand-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Catat Penerimaan</span>
                </a>
            @endif
        </div>
    </div>

    <!-- KPI Cards (PRD 6.2) -->
    @if(!$isPanitia)
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6">
            @foreach([
                ['label' => 'Total Jenis Barang', 'value' => '148', 'sub' => '142 aktif • 6 nonaktif', 'color' => 'bg-brand-50 text-brand-600'],
                ['label' => 'Total Stok Barang', 'value' => '4.820', 'sub' => 'Akumulasi seluruh item', 'color' => 'bg-emerald-50 text-emerald-600'],
                ['label' => 'Transaksi Penerimaan', 'value' => '24', 'sub' => '21 diposting • 3 draft', 'color' => 'bg-sky-50 text-sky-600'],
                ['label' => 'Permintaan Barang', 'value' => '38', 'sub' => '5 perlu tindak lanjut', 'color' => 'bg-amber-50 text-amber-600'],
                ['label' => 'Pengambilan Barang', 'value' => '31', 'sub' => '4 pemenuhan parsial', 'color' => 'bg-indigo-50 text-indigo-600'],
                ['label' => 'Pelatihan Aktif', 'value' => '7', 'sub' => '5 kejuruan berjalan', 'color' => 'bg-slate-100 text-slate-700'],
            ] as $kpi)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-slate-300">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-xs font-medium text-slate-500">{{ $kpi['label'] }}</p>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $kpi['color'] }}">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-2.5 text-2xl font-bold tracking-tight text-slate-900">{{ $kpi['value'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $kpi['sub'] }}</p>
                </div>
            @endforeach
        </div>
    @else
        <!-- KPI Khusus Panitia / Petugas -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['label' => 'Permintaan Saya', 'value' => '8', 'sub' => 'Total diajukan periode ini', 'color' => 'bg-brand-50 text-brand-600'],
                ['label' => 'Belum Selesai', 'value' => '2', 'sub' => 'Diajukan / Diproses gudang', 'color' => 'bg-amber-50 text-amber-600'],
                ['label' => 'Sebagian Diambil', 'value' => '1', 'sub' => 'Menunggu sisa stok tersedia', 'color' => 'bg-indigo-50 text-indigo-600'],
                ['label' => 'Kegiatan Saya', 'value' => '2', 'sub' => 'Pelatihan aktif terkait', 'color' => 'bg-emerald-50 text-emerald-600'],
            ] as $kpi)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-xs font-medium text-slate-500">{{ $kpi['label'] }}</p>
                    <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ $kpi['value'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $kpi['sub'] }}</p>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Panel Tindak Lanjut -->
    <div class="grid grid-cols-1 gap-6 {{ $isPanitia ? '' : 'xl:grid-cols-2' }}">
        <!-- Permintaan Belum Selesai & Dipenuhi Sebagian -->
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">
                        {{ $isPanitia ? 'Status Permintaan Saya' : 'Permintaan Perlu Ditindaklanjuti' }}
                    </h3>
                    <p class="text-xs text-slate-500">Permintaan berstatus diajukan, diproses, dan sebagian diambil</p>
                </div>
                <a href="{{ route('requests.index') }}"
                   class="text-xs font-semibold text-brand-600 hover:text-brand-700">
                    Lihat semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach([
                    [
                        'no' => 'REQ-2026-0038',
                        'kegiatan' => 'Las SMAW 3G — Angkatan II',
                        'pemohon' => 'Kejuruan Teknik Las',
                        'progress' => 70,
                        'qty' => '70 / 100 unit',
                        'status' => 'sebagian',
                        'tanggal' => '07 Des 2026',
                    ],
                    [
                        'no' => 'REQ-2026-0037',
                        'kegiatan' => 'Instalasi Listrik Bangunan Sederhana',
                        'pemohon' => 'Kejuruan Teknik Listrik',
                        'progress' => 0,
                        'qty' => '0 / 45 item',
                        'status' => 'diajukan',
                        'tanggal' => '07 Des 2026',
                    ],
                    [
                        'no' => 'REQ-2026-0035',
                        'kegiatan' => 'Pemeliharaan AC Split (Umum)',
                        'pemohon' => 'Kejuruan Teknik Pendingin',
                        'progress' => 40,
                        'qty' => '12 / 30 pcs',
                        'status' => 'diproses',
                        'tanggal' => '06 Des 2026',
                    ],
                ] as $req)
                    <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold text-slate-900">{{ $req['no'] }}</span>
                                <x-status-badge :status="$req['status']" />
                                <span class="text-[11px] text-slate-400">&bull; {{ $req['tanggal'] }}</span>
                            </div>
                            <p class="mt-1 truncate text-sm font-medium text-slate-800">{{ $req['kegiatan'] }}</p>
                            <p class="text-xs text-slate-500">{{ $req['pemohon'] }}</p>

                            <div class="mt-2.5 flex items-center gap-2.5">
                                <div class="h-1.5 w-32 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full {{ $req['progress'] > 0 ? 'bg-brand-600' : 'bg-slate-300' }}"
                                         style="width: {{ $req['progress'] }}%"></div>
                                </div>
                                <span class="text-[11px] font-medium text-slate-500">{{ $req['qty'] }}</span>
                            </div>
                        </div>

                        <div class="shrink-0">
                            <a href="{{ route('requests.show', ['code' => $req['no']]) }}"
                               class="inline-flex items-center rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                                {{ $isPanitia ? 'Detail' : 'Proses' }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        @if(!$isPanitia)
            <!-- Dokumen Transaksi Belum Lengkap (PRD 6.2 & Bab 13) -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Dokumen Transaksi Belum Lengkap</h3>
                        <p class="text-xs text-slate-500">Checklist administrasi yang masih memerlukan unggahan berkas</p>
                    </div>
                    <a href="{{ route('documents.index') }}"
                       class="text-xs font-semibold text-brand-600 hover:text-brand-700">
                        Kelola dokumen &rarr;
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach([
                        [
                            'trx' => 'RCV-2026-0024',
                            'jenis' => 'Penerimaan Barang',
                            'ket' => 'CV Sumber Teknik Jaya',
                            'persen' => 75,
                            'kurang' => 'BAHP Gudang belum diunggah',
                        ],
                        [
                            'trx' => 'ISS-2026-0031',
                            'jenis' => 'Pengambilan Barang',
                            'ket' => 'Las SMAW 3G — Angkatan II',
                            'persen' => 50,
                            'kurang' => 'Dokumentasi Pengambilan belum diunggah',
                        ],
                        [
                            'trx' => 'RCV-2026-0022',
                            'jenis' => 'Penerimaan Barang',
                            'ket' => 'PT Baja Pratama Mandiri',
                            'persen' => 50,
                            'kurang' => 'Faktur Pengiriman & Dokumentasi belum lengkap',
                        ],
                    ] as $doc)
                        <div class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-bold text-slate-900">{{ $doc['trx'] }}</span>
                                    <x-status-badge status="belum_lengkap" />
                                    <span class="text-[11px] font-medium text-slate-500">{{ $doc['jenis'] }}</span>
                                </div>
                                <p class="mt-1 text-sm font-medium text-slate-800">{{ $doc['ket'] }}</p>
                                <p class="mt-0.5 text-xs text-amber-700">{{ $doc['kurang'] }}</p>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <div class="text-right">
                                    <span class="block text-xs font-bold text-slate-700">{{ $doc['persen'] }}%</span>
                                    <span class="block text-[10px] text-slate-400">Kelengkapan</span>
                                </div>
                                <a href="{{ route('documents.index') }}"
                                   class="inline-flex items-center rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                                    Lengkapi
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <!-- Aktivitas Transaksi Terbaru + Ringkasan Kegiatan Pelatihan -->
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <!-- Tabel Aktivitas Transaksi Terbaru (PRD 6.2) -->
        <section class="xl:col-span-2 rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Aktivitas Transaksi Terbaru</h3>
                    <p class="text-xs text-slate-500">Riwayat penerimaan, permintaan, dan pengambilan barang terkini</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Nomor</th>
                            <th class="px-5 py-3">Jenis</th>
                            <th class="px-5 py-3">Keterangan / Kegiatan</th>
                            <th class="px-5 py-3">Petugas</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach([
                            ['no' => 'ISS-2026-0031', 'jenis' => 'Pengambilan', 'ket' => 'Las SMAW 3G — Elektroda E6013 (70 kg)', 'user' => 'Siti Rahmawati', 'status' => 'diposting'],
                            ['no' => 'REQ-2026-0038', 'jenis' => 'Permintaan', 'ket' => 'Las SMAW 3G — Kebutuhan Praktik Minggu II', 'user' => 'Andi Pratama', 'status' => 'sebagian'],
                            ['no' => 'RCV-2026-0024', 'jenis' => 'Penerimaan', 'ket' => 'CV Sumber Teknik Jaya (120 item)', 'user' => 'Siti Rahmawati', 'status' => 'diposting'],
                            ['no' => 'REQ-2026-0037', 'jenis' => 'Permintaan', 'ket' => 'Instalasi Listrik Bangunan Sederhana', 'user' => 'Rudi Hartono', 'status' => 'diajukan'],
                            ['no' => 'RCV-2026-0023', 'jenis' => 'Penerimaan', 'ket' => 'PT Kabel Nusantara (Draft masuk)', 'user' => 'Siti Rahmawati', 'status' => 'draft'],
                        ] as $row)
                            <tr class="hover:bg-slate-50/80">
                                <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-slate-900">{{ $row['no'] }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs font-medium text-slate-600">{{ $row['jenis'] }}</td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $row['ket'] }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500">{{ $row['user'] }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <x-status-badge :status="$row['status']" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Kegiatan Pelatihan Aktif -->
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Kegiatan Pelatihan Aktif</h3>
                    <p class="text-xs text-slate-500">Realisasi bahan vs kebutuhan pelatihan</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100 p-5 space-y-4">
                @foreach([
                    ['nama' => 'Las SMAW 3G — Angkatan II', 'kejuruan' => 'Teknik Las', 'persen' => 74, 'sisa' => 'Sisa kebutuhan: 8 item'],
                    ['nama' => 'Instalasi Listrik Bangunan', 'kejuruan' => 'Teknik Listrik', 'persen' => 45, 'sisa' => 'Sisa kebutuhan: 14 item'],
                    ['nama' => 'Tata Busana Menjahit Dasar', 'kejuruan' => 'Fashion Technology', 'persen' => 92, 'sisa' => 'Sisa kebutuhan: 2 item'],
                ] as $idx => $act)
                    <div class="{{ $idx > 0 ? 'pt-4' : '' }}">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-semibold text-slate-800">{{ $act['nama'] }}</p>
                            <span class="text-xs font-bold text-brand-700">{{ $act['persen'] }}%</span>
                        </div>
                        <p class="mt-0.5 text-xs text-slate-500">{{ $act['kejuruan'] }} &bull; {{ $act['sisa'] }}</p>
                        <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-brand-600" style="width: {{ $act['persen'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
