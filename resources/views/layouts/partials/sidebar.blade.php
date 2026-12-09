@php
$activeRole = $activeRole ?? 'super_admin';
$canTraining = $authUser?->canAccessModule('training_materials') ?? false;
$canReceipts = $authUser?->canAccessModule('receipts') ?? false;
$canRequests = $authUser?->canAccessModule('requests') ?? false;
$canIssues = $authUser?->canAccessModule('issues') ?? false;
$canMaster = $authUser?->canAccessModule('master') ?? false;
$canDocsReports = $authUser?->canAccessModule('documents_reports') ?? false;
$canAdmin = $authUser?->canAccessModule('admin') ?? false;
$hasWarehouseOps = $canReceipts || $canIssues || $canDocsReports || $canMaster;

$navClass = function (bool $active) {
return $active
? 'bg-white text-brand-800 font-semibold shadow-sm'
: 'text-blue-50/90 hover:bg-white/10 hover:text-white';
};

$iconClass = function (bool $active) {
return $active ? 'text-brand-600' : 'text-sky-200/80';
};
@endphp

<!-- Backdrop Mobile -->
<div id="sidebar-backdrop"
    class="fixed inset-0 z-30 hidden bg-slate-900/30 backdrop-blur-sm lg:hidden print:hidden"
    aria-hidden="true"></div>

<!-- Sidebar -->
<aside id="app-sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-brand-900/40 bg-gradient-to-b from-brand-800 via-brand-700 to-brand-900 text-white shadow-xl shadow-brand-950/15 transition-transform duration-200 ease-in-out lg:translate-x-0 print:hidden">

    <!-- Brand Header -->
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/15 bg-brand-900/20 px-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo-kemnaker.png') }}" alt="Logo KEMNAKER" class="h-9 w-9 shrink-0 object-contain drop-shadow-sm">
            <div>
                <span class="block text-sm font-bold tracking-tight text-white">GudangHUB</span>
                <span class="block text-xs text-sky-200">BBPVP Semarang</span>
            </div>
        </a>

        <button id="sidebar-close-btn"
            type="button"
            class="rounded-lg p-1.5 text-blue-200 hover:bg-white/10 hover:text-white lg:hidden"
            aria-label="Tutup menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5" aria-label="Menu Utama">

        <!-- Beranda -->
        <div>
            <p class="px-3 mb-1.5 text-xs font-medium text-blue-200/75">Beranda</p>
            <ul class="space-y-0.5">
                <li>
                    @php $active = request()->routeIs('dashboard'); @endphp
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <svg class="h-4 w-4 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        @if($hasWarehouseOps)
        <!-- Alur Transaksi Gudang (Urutan Kronologis 1 -> 5) -->
        @if($canTraining || $canReceipts || $canRequests || $canIssues || $canDocsReports)
        <div>
            <p class="px-3 mb-1.5 text-xs font-medium text-blue-200/75">Alur Kerja</p>
            <ul class="space-y-0.5">
                @if($canTraining)
                <li>
                    @php $active = request()->routeIs('training-materials.*'); @endphp
                    <a href="{{ route('training-materials.index') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <span class="w-4 text-xs font-semibold tabular-nums {{ $active ? 'text-brand-600' : 'text-blue-200/80' }}">1.</span>
                        <span>Rencana Bahan</span>
                    </a>
                </li>
                @endif
                @if($canReceipts)
                <li>
                    @php $active = request()->routeIs('receipts.*'); @endphp
                    <a href="{{ route('receipts.index') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <span class="w-4 text-xs font-semibold tabular-nums {{ $active ? 'text-brand-600' : 'text-blue-200/80' }}">2.</span>
                        <span>Barang Masuk</span>
                    </a>
                </li>
                @endif
                @if($canRequests)
                <li>
                    @php $active = request()->routeIs('requests.*'); @endphp
                    <a href="{{ route('requests.index') }}"
                        class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="w-4 text-xs font-semibold tabular-nums {{ $active ? 'text-brand-600' : 'text-blue-200/80' }}">3.</span>
                            <span>Permintaan Barang</span>
                        </span>
                        @if(($sidebarOpenRequestsCount ?? 0) > 0)
                        <span class="inline-flex items-center justify-center rounded bg-amber-400 px-1.5 py-0.5 text-[10px] font-semibold leading-none tabular-nums text-slate-900">{{ $sidebarOpenRequestsCount }}</span>
                        @endif
                    </a>
                </li>
                @endif
                @if($canIssues)
                <li>
                    @php $active = request()->routeIs('issues.*'); @endphp
                    <a href="{{ route('issues.index') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <span class="w-4 text-xs font-semibold tabular-nums {{ $active ? 'text-brand-600' : 'text-blue-200/80' }}">4.</span>
                        <span>Penyerahan &amp; BA</span>
                    </a>
                </li>
                @endif
                @if($canDocsReports)
                <li>
                    @php $active = request()->routeIs('stocks.*'); @endphp
                    <a href="{{ route('stocks.index') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <span class="w-4 text-xs font-semibold tabular-nums {{ $active ? 'text-brand-600' : 'text-blue-200/80' }}">5.</span>
                        <span>Stok &amp; Kartu Stok</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>
        @endif

        @if($canMaster)
        <!-- Data Master -->
        <div>
            <button type="button"
                data-collapse-toggle="master-data-menu"
                aria-expanded="false"
                class="flex w-full items-center justify-between px-3 mb-1.5 text-xs font-medium text-blue-200/75 hover:text-white">
                <span>Data Master</span>
                <svg class="h-3.5 w-3.5 transition-transform -rotate-90" data-collapse-icon fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <ul id="master-data-menu" class="space-y-0.5 hidden">
                @foreach([
                ['route' => 'master.items', 'label' => 'Daftar Barang'],
                ['route' => 'master.categories-units', 'label' => 'Kategori & Satuan'],
                ['route' => 'master.suppliers', 'label' => 'Penyedia / Supplier'],
                ['route' => 'master.employees', 'label' => 'Pegawai'],
                ['route' => 'master.locations', 'label' => 'Lokasi Gudang'],
                ['route' => 'master.activities', 'label' => 'Kegiatan Pelatihan'],
                ] as $masterItem)
                @php $active = request()->routeIs($masterItem['route']); @endphp
                <li>
                    <a href="{{ route($masterItem['route']) }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-1.5 text-sm font-medium transition {{ $navClass($active) }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $active ? 'bg-brand-600' : 'bg-sky-300/70' }}"></span>
                        <span>{{ $masterItem['label'] }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        @endif

        @if($canDocsReports)
        <!-- Arsip & Laporan -->
        <div>
            <p class="px-3 mb-1.5 text-xs font-medium text-blue-200/75">Arsip &amp; Laporan</p>
            <ul class="space-y-0.5">
                <li>
                    @php $active = request()->routeIs('documents.*'); @endphp
                    <a href="{{ route('documents.index') }}"
                        class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 019 9v.375M10.125 2.25A3.375 3.375 0 0113.5 5.625v1.5c0 .621.504 1.125 1.125 1.125h1.5a3.375 3.375 0 013.375 3.375M9 15l2.25 2.25L15 12" />
                            </svg>
                            <span>Kelengkapan Berkas</span>
                        </span>
                        @if(($sidebarPendingDocsCount ?? 0) > 0)
                        <span class="inline-flex items-center justify-center rounded bg-amber-400 px-1.5 py-0.5 text-[10px] font-semibold leading-none tabular-nums text-slate-900">{{ $sidebarPendingDocsCount }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    @php $active = request()->routeIs('reports.*'); @endphp
                    <a href="{{ route('reports.index') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <svg class="h-4 w-4 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        <span>Laporan &amp; Cetak Form</span>
                    </a>
                </li>
            </ul>
        </div>
        @endif
        @else
        <!-- Menu Khusus Pegawai (Urutan 1 -> 3) -->
        <div>
            <p class="px-3 mb-1.5 text-xs font-medium text-blue-200/75">Alur Permintaan</p>
            <ul class="space-y-0.5">
                @if($canTraining)
                <li>
                    @php $active = request()->routeIs('training-materials.*'); @endphp
                    <a href="{{ route('training-materials.index') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <span class="w-4 text-xs font-semibold tabular-nums {{ $active ? 'text-brand-600' : 'text-blue-200/80' }}">1.</span>
                        <span>Rencana Bahan</span>
                    </a>
                </li>
                @endif
                @if($canRequests)
                <li>
                    @php $active = request()->routeIs('requests.create'); @endphp
                    <a href="{{ route('requests.create') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <span class="w-4 text-xs font-semibold tabular-nums {{ $active ? 'text-brand-600' : 'text-blue-200/80' }}">2.</span>
                        <span>Ajukan Permintaan</span>
                    </a>
                </li>
                <li>
                    @php $active = request()->routeIs('requests.index') || request()->routeIs('requests.show'); @endphp
                    <a href="{{ route('requests.index') }}"
                        class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <span class="flex items-center gap-2.5">
                            <span class="w-4 text-xs font-semibold tabular-nums {{ $active ? 'text-brand-600' : 'text-blue-200/80' }}">3.</span>
                            <span>Riwayat Permintaan</span>
                        </span>
                        @if(($sidebarOpenRequestsCount ?? 0) > 0)
                        <span class="inline-flex items-center justify-center rounded bg-amber-400 px-1.5 py-0.5 text-[10px] font-semibold leading-none tabular-nums text-slate-900">{{ $sidebarOpenRequestsCount }}</span>
                        @endif
                    </a>
                </li>
                @endif
            </ul>
        </div>
        @endif

        @if($canAdmin)
        <!-- Pengaturan Sistem -->
        <div>
            <p class="px-3 mb-1.5 text-xs font-medium text-blue-200/75">Pengaturan Sistem</p>
            <ul class="space-y-0.5">
                <li>
                    @php $active = request()->routeIs('admin.users'); @endphp
                    <a href="{{ route('admin.users') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <svg class="h-4 w-4 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        <span>Akun &amp; Hak Akses</span>
                    </a>
                </li>
                <li>
                    @php $active = request()->routeIs('admin.audit-logs'); @endphp
                    <a href="{{ route('admin.audit-logs') }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition {{ $navClass($active) }}">
                        <svg class="h-4 w-4 shrink-0 {{ $iconClass($active) }}" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                        <span>Catatan Aktivitas</span>
                    </a>
                </li>
            </ul>
        </div>
        @endif
    </nav>
</aside>