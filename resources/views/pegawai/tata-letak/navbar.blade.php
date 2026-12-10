@php
$currentProfile = [
'name' => $authUser?->name ?? 'Pegawai',
'label' => $authUser?->roleLabel() ?? 'Pegawai',
'initials' => $authUser?->initials() ?? 'PG',
];
$canRequests = $authUser?->canAccessModule('requests') ?? false;
$isHome = request()->routeIs('dashboard');
$isCreateReq = request()->routeIs('requests.create');
$isHistoryReq = request()->routeIs('requests.index') || request()->routeIs('requests.show');
@endphp

<header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/95 backdrop-blur print:hidden">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <!-- Brand & Menu -->
        <div class="flex items-center gap-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                <img src="{{ asset('images/logo-kemnaker.png') }}" alt="Logo KEMNAKER" class="h-8 w-8 shrink-0 object-contain">
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-tight text-slate-900">Gudang</span>
                    <span class="block text-xs text-slate-500">BBPVP Semarang</span>
                </div>
            </a>
        </div>

        <!-- Menu -->
        <div class="flex items-center gap-3">
            <nav class="hidden md:flex items-center gap-1 text-sm" aria-label="Navigasi Pegawai">
                <a href="{{ route('dashboard') }}"
                    class="rounded-lg px-3 py-1.5 font-medium transition {{ $isHome ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Beranda
                </a>
                @if($canRequests)
                <a href="{{ route('requests.create') }}"
                    class="rounded-lg px-3 py-1.5 font-medium transition {{ $isCreateReq ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Ajukan Permintaan
                </a>
                <a href="{{ route('requests.index') }}"
                    class="rounded-lg px-3 py-1.5 font-medium transition {{ $isHistoryReq ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    Riwayat Permintaan
                </a>
                @endif
            </nav>
        </div>

        <!-- Actions & User Menu -->
        <div class="flex items-center gap-2">
            <div class="relative">
                <button id="user-menu-btn"
                    type="button"
                    class="flex items-center gap-2 rounded-lg py-1 pl-1.5 pr-2 text-left transition hover:bg-slate-100"
                    aria-expanded="false"
                    aria-haspopup="true">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-600 text-xs font-semibold text-white">
                        {{ $currentProfile['initials'] }}
                    </span>
                    <span class="hidden sm:block leading-tight">
                        <span class="block text-xs font-semibold text-slate-800">{{ $currentProfile['name'] }}</span>
                        <span class="block text-xs text-slate-400">{{ $currentProfile['label'] }}</span>
                    </span>
                    <svg id="user-menu-chevron" class="h-4 w-4 text-slate-400 transition-transform duration-150" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div id="user-menu-dropdown"
                    class="absolute right-0 mt-1.5 hidden w-52 origin-top-right rounded-xl border border-slate-200/90 bg-white p-1 shadow-md">
                    <div class="border-b border-slate-100 px-3 py-2 sm:hidden">
                        <p class="text-xs font-semibold text-slate-800">{{ $currentProfile['name'] }}</p>
                        <p class="text-xs text-slate-500">{{ $currentProfile['label'] }}</p>
                    </div>
                    <div class="border-b border-slate-100 py-1 md:hidden">
                        <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-1.5 text-sm text-slate-600 hover:bg-slate-50">Beranda</a>
                        @if($canRequests)
                        <a href="{{ route('requests.create') }}" class="block rounded-lg px-3 py-1.5 text-sm text-slate-600 hover:bg-slate-50">Ajukan Permintaan</a>
                        <a href="{{ route('requests.index') }}" class="block rounded-lg px-3 py-1.5 text-sm text-slate-600 hover:bg-slate-50">Riwayat Permintaan</a>
                        @endif
                    </div>
                    <a href="{{ route('password.change') }}"
                        class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                        Ubah Password
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="block w-full rounded-lg px-3 py-2 text-left text-sm text-rose-600 hover:bg-rose-50">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>