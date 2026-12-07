@php
$activeRole = $activeRole ?? 'super_admin';
$roleProfiles = [
'super_admin' => ['name' => 'Budi Santoso', 'label' => 'Super Admin', 'initials' => 'BS'],
'admin_gudang' => ['name' => 'Siti Rahmawati', 'label' => 'Admin Gudang', 'initials' => 'SR'],
'panitia' => ['name' => 'Andi Pratama', 'label' => 'Panitia / Petugas', 'initials' => 'AP'],
];
$currentProfile = $roleProfiles[$activeRole] ?? $roleProfiles['super_admin'];
@endphp

<header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between border-b border-slate-200/80 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8 print:hidden">
    <div class="flex items-center gap-3">
        <button id="sidebar-open-btn"
            type="button"
            class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 lg:hidden"
            aria-label="Buka menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('dashboard') }}" class="hidden text-slate-400 hover:text-slate-600 sm:inline">Beranda</a>
            <span class="hidden text-slate-300 sm:inline">/</span>
            <span class="font-medium text-slate-800">@yield('page-title', 'Ringkasan')</span>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <form method="GET" action="{{ url()->current() }}" class="hidden md:flex items-center gap-2">
            <label for="role-switcher" class="text-xs text-slate-500">Lihat sebagai</label>
            <select id="role-switcher"
                name="role"
                onchange="this.form.submit()"
                class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700">
                <option value="super_admin" @selected($activeRole==='super_admin' )>Super Admin</option>
                <option value="admin_gudang" @selected($activeRole==='admin_gudang' )>Admin Gudang</option>
                <option value="panitia" @selected($activeRole==='panitia' )>Panitia / Petugas</option>
            </select>
        </form>

        <div class="relative">
            <button id="user-menu-btn"
                type="button"
                class="flex items-center gap-2.5 rounded-lg py-1 pl-1.5 pr-2 text-left transition hover:bg-slate-100"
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
                class="absolute right-0 mt-1.5 hidden w-48 origin-top-right rounded-xl border border-slate-200/90 bg-white p-1 shadow-md">
                <div class="border-b border-slate-100 px-3 py-2 sm:hidden">
                    <p class="text-xs font-semibold text-slate-800">{{ $currentProfile['name'] }}</p>
                    <p class="text-xs text-slate-500">{{ $currentProfile['label'] }}</p>
                </div>
                <a href="{{ route('password.change') }}"
                    class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900">
                    Ubah Password
                </a>
                <a href="{{ route('login') }}"
                    class="block rounded-lg px-3 py-2 text-sm text-rose-600 hover:bg-rose-50">
                    Keluar
                </a>
            </div>
        </div>
    </div>
</header>