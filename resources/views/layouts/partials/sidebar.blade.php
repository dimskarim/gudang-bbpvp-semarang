@php
    $activeRole = $activeRole ?? 'super_admin';
    $isSuperAdmin = $activeRole === 'super_admin';
    $isAdminOrSuper = in_array($activeRole, ['super_admin', 'admin_gudang'], true);

    $navClass = function (bool $active) {
        return $active
            ? 'bg-brand-50 text-brand-700 font-semibold'
            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
    };

    $iconClass = function (bool $active) {
        return $active ? 'text-brand-600' : 'text-slate-400';
    };
@endphp

<!-- Backdrop Mobile -->
<div id="sidebar-backdrop"
     class="fixed inset-0 z-30 hidden bg-slate-900/40 backdrop-blur-sm lg:hidden print:hidden"
     aria-hidden="true"></div>

<!-- Sidebar -->
<aside id="app-sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 ease-in-out lg:translate-x-0 print:hidden">

    <!-- Brand Header -->
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-200 px-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-white shadow-sm">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
            </div>
            <div>
                <span class="block text-base font-bold tracking-tight text-slate-900">GudangHUB</span>
                <span class="block text-[11px] font-medium text-slate-500">BBPVP Semarang</span>
            </div>
        </a>

        <button id="sidebar-close-btn"
                type="button"
                class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 lg:hidden"
                aria-label="Tutup menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto px-3.5 py-4 space-y-6" aria-label="Menu Utama">

        <!-- Utama -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Utama</p>
            <ul class="space-y-1">
                <li>
                    @php $active = request()->routeIs('dashboard'); @endphp
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        @if($isAdminOrSuper)
            <!-- Operasional Gudang -->
            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Operasional Gudang</p>
                <ul class="space-y-1">
                    <li>
                        @php $active = request()->routeIs('receipts.*'); @endphp
                        <a href="{{ route('receipts.index') }}"
                           class="flex items-center justify-between rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25H7.5a2.25 2.25 0 00-2.25 2.25v9a2.25 2.25 0 002.25 2.25h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25H15M9 12l3 3m0 0l3-3m-3 3V2.25" />
                                </svg>
                                <span>Penerimaan Barang</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        @php $active = request()->routeIs('training-materials.*'); @endphp
                        <a href="{{ route('training-materials.index') }}"
                           class="flex items-center justify-between rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                                </svg>
                                <span>Kegiatan &amp; Bahan</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        @php $active = request()->routeIs('requests.*'); @endphp
                        <a href="{{ route('requests.index') }}"
                           class="flex items-center justify-between rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                                <span>Permintaan Barang</span>
                            </span>
                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-700">5</span>
                        </a>
                    </li>
                    <li>
                        @php $active = request()->routeIs('issues.*'); @endphp
                        <a href="{{ route('issues.index') }}"
                           class="flex items-center justify-between rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                </svg>
                                <span>Pengambilan Barang</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        @php $active = request()->routeIs('stocks.*'); @endphp
                        <a href="{{ route('stocks.index') }}"
                           class="flex items-center justify-between rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5" />
                                </svg>
                                <span>Manajemen Stok</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Master Data -->
            <div>
                <button type="button"
                        data-collapse-toggle="master-data-menu"
                        class="flex w-full items-center justify-between px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400 hover:text-slate-600">
                    <span>Master Data</span>
                    <svg class="h-3.5 w-3.5 transition-transform" data-collapse-icon fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <ul id="master-data-menu" class="space-y-1">
                    @foreach([
                        ['route' => 'master.items', 'label' => 'Data Barang'],
                        ['route' => 'master.categories-units', 'label' => 'Kategori & Satuan'],
                        ['route' => 'master.suppliers', 'label' => 'Penyedia'],
                        ['route' => 'master.employees', 'label' => 'Pegawai'],
                        ['route' => 'master.locations', 'label' => 'Lokasi Gudang'],
                        ['route' => 'master.activities', 'label' => 'Kegiatan Pelatihan'],
                    ] as $masterItem)
                        @php $active = request()->routeIs($masterItem['route']); @endphp
                        <li>
                            <a href="{{ route($masterItem['route']) }}"
                               class="flex items-center gap-3 rounded-xl px-3 py-1.5 text-sm font-medium transition {{ $navClass($active) }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $active ? 'bg-brand-600' : 'bg-slate-300' }}"></span>
                                <span>{{ $masterItem['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Dokumen & Laporan -->
            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Administrasi</p>
                <ul class="space-y-1">
                    <li>
                        @php $active = request()->routeIs('documents.*'); @endphp
                        <a href="{{ route('documents.index') }}"
                           class="flex items-center justify-between rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 019 9v.375M10.125 2.25A3.375 3.375 0 0113.5 5.625v1.5c0 .621.504 1.125 1.125 1.125h1.5a3.375 3.375 0 013.375 3.375M9 15l2.25 2.25L15 12" />
                                </svg>
                                <span>Dokumen &amp; Checklist</span>
                            </span>
                            <span class="rounded-full bg-rose-100 px-2 py-0.5 text-[11px] font-semibold text-rose-700">3</span>
                        </a>
                    </li>
                    <li>
                        @php $active = request()->routeIs('reports.*'); @endphp
                        <a href="{{ route('reports.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                            <span>Laporan</span>
                        </a>
                    </li>
                </ul>
            </div>
        @else
            <!-- Menu Khusus Panitia / Petugas -->
            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Permintaan Saya</p>
                <ul class="space-y-1">
                    <li>
                        @php $active = request()->routeIs('requests.create'); @endphp
                        <a href="{{ route('requests.create') }}"
                           class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Buat Permintaan</span>
                        </a>
                    </li>
                    <li>
                        @php $active = request()->routeIs('requests.index') || request()->routeIs('requests.show'); @endphp
                        <a href="{{ route('requests.index') }}"
                           class="flex items-center justify-between rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <span class="flex items-center gap-3">
                                <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Riwayat Permintaan</span>
                            </span>
                            <span class="rounded-full bg-brand-100 px-2 py-0.5 text-[11px] font-semibold text-brand-700">2</span>
                        </a>
                    </li>
                    <li>
                        @php $active = request()->routeIs('training-materials.*'); @endphp
                        <a href="{{ route('training-materials.index') }}"
                           class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                            </svg>
                            <span>Kegiatan &amp; Bahan</span>
                        </a>
                    </li>
                </ul>
            </div>
        @endif

        @if($isSuperAdmin)
            <!-- Sistem (Khusus Super Admin) -->
            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Sistem</p>
                <ul class="space-y-1">
                    <li>
                        @php $active = request()->routeIs('admin.users'); @endphp
                        <a href="{{ route('admin.users') }}"
                           class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                            <span>Pengguna &amp; Hak Akses</span>
                        </a>
                    </li>
                    <li>
                        @php $active = request()->routeIs('admin.audit-logs'); @endphp
                        <a href="{{ route('admin.audit-logs') }}"
                           class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                            <svg class="h-5 w-5 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            <span>Audit Trail</span>
                        </a>
                    </li>
                </ul>
            </div>
        @endif
    </nav>

    <!-- Footer Info Role -->
    <div class="border-t border-slate-200 p-3.5">
        <div class="rounded-xl bg-slate-50 px-3 py-2.5">
            <p class="text-xs font-semibold text-slate-700">Frontend UI Preview</p>
            <p class="mt-0.5 text-[11px] text-slate-500">Ganti role di topbar untuk melihat hak akses menu.</p>
        </div>
    </div>
</aside>
