@php
$currentProfile = [
    'name' => $authUser?->name ?? 'Pegawai',
    'label' => $authUser?->roleLabel() ?? 'Pegawai',
    'initials' => $authUser?->initials() ?? 'PG',
];
$canTraining = $authUser?->canAccessModule('training_materials') ?? false;
$canRequests = $authUser?->canAccessModule('requests') ?? false;
@endphp

<header class="sticky top-0 z-20 border-b border-blue-200/70 bg-white/95 shadow-sm shadow-brand-900/[0.04] backdrop-blur print:hidden">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <!-- Brand & Menu -->
        <div class="flex items-center gap-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                <img src="{{ asset('images/logo-kemnaker.png') }}" alt="Logo KEMNAKER" class="h-9 w-9 shrink-0 object-contain">
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-tight text-brand-800">GudangHUB</span>
                    <span class="block text-[11px] font-medium text-brand-600/80">BBPVP Semarang</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-1.5 text-sm" aria-label="Navigasi Pegawai">
                <a href="{{ route('dashboard') }}"
                   class="rounded-lg px-3.5 py-1.5 font-medium transition {{ request()->routeIs('dashboard') ? 'bg-brand-600 text-white shadow-sm shadow-brand-600/20' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                    Beranda
                </a>
                @if($canRequests)
                    <a href="{{ route('requests.create') }}"
                       class="rounded-lg px-3.5 py-1.5 font-medium transition {{ request()->routeIs('requests.create') ? 'bg-brand-600 text-white shadow-sm shadow-brand-600/20' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        Ajukan Permintaan
                    </a>
                    <a href="{{ route('requests.index') }}"
                       class="rounded-lg px-3.5 py-1.5 font-medium transition {{ request()->routeIs('requests.index') || request()->routeIs('requests.show') ? 'bg-brand-600 text-white shadow-sm shadow-brand-600/20' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        Riwayat Permintaan
                    </a>
                @endif
                @if($canTraining)
                    <a href="{{ route('training-materials.index') }}"
                       class="rounded-lg px-3.5 py-1.5 font-medium transition {{ request()->routeIs('training-materials.*') ? 'bg-brand-600 text-white shadow-sm shadow-brand-600/20' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        Rencana Bahan
                    </a>
                @endif
            </nav>
        </div>

        <!-- Actions & User Menu -->
        <div class="flex items-center gap-2.5">
            <button type="button" data-modal-open="modal-panduan-alur"
                    class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-100 hover:text-brand-700">
                <svg class="h-4 w-4 text-brand-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" /></svg>
                <span class="hidden sm:inline">Panduan</span>
            </button>

            <div class="relative">
                <button id="user-menu-btn"
                    type="button"
                    class="flex items-center gap-2.5 rounded-lg py-1 pl-1.5 pr-2 text-left transition hover:bg-slate-100"
                    aria-expanded="false"
                    aria-haspopup="true">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-brand-500 to-indigo-600 text-xs font-semibold text-white shadow-sm shadow-brand-600/20">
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
                        @if($canTraining)
                            <a href="{{ route('training-materials.index') }}" class="block rounded-lg px-3 py-1.5 text-sm text-slate-600 hover:bg-slate-50">Rencana Bahan</a>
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
