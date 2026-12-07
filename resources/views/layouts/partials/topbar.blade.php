@php
    $activeRole = $activeRole ?? 'super_admin';
    $roleProfiles = [
        'super_admin' => ['name' => 'Budi Santoso', 'label' => 'Super Admin', 'initials' => 'BS'],
        'admin_gudang' => ['name' => 'Siti Rahmawati', 'label' => 'Admin Gudang', 'initials' => 'SR'],
        'panitia' => ['name' => 'Andi Pratama', 'label' => 'Panitia / Petugas', 'initials' => 'AP'],
    ];
    $currentProfile = $roleProfiles[$activeRole] ?? $roleProfiles['super_admin'];
@endphp

<header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8 print:hidden">
    <!-- Left: Hamburger + Breadcrumb -->
    <div class="flex items-center gap-3">
        <button id="sidebar-open-btn"
                type="button"
                class="rounded-xl p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 lg:hidden"
                aria-label="Buka menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('dashboard') }}" class="hidden text-slate-400 hover:text-slate-600 sm:inline">GudangHUB</a>
            <span class="hidden text-slate-300 sm:inline">/</span>
            <h1 class="font-semibold text-slate-800">@yield('page-title', 'Dashboard')</h1>
        </div>
    </div>

    <!-- Right: Role Preview Switcher + Notifications + User Menu -->
    <div class="flex items-center gap-2.5 sm:gap-3">
        <!-- Simulasi Role -->
        <form method="GET" action="{{ url()->current() }}" class="hidden md:flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1">
            <label for="role-switcher" class="text-[11px] font-medium text-slate-500">Preview Role:</label>
            <select id="role-switcher"
                    name="role"
                    onchange="this.form.submit()"
                    class="bg-transparent text-xs font-semibold text-slate-700 focus:outline-none">
                <option value="super_admin" @selected($activeRole === 'super_admin')>Super Admin</option>
                <option value="admin_gudang" @selected($activeRole === 'admin_gudang')>Admin Gudang</option>
                <option value="panitia" @selected($activeRole === 'panitia')>Panitia / Petugas</option>
            </select>
        </form>

        <!-- Notifikasi ringkas ke Dokumen / Permintaan -->
        <a href="{{ $activeRole === 'panitia' ? route('requests.index') : route('documents.index') }}"
           class="relative rounded-xl border border-slate-200 bg-white p-2 text-slate-500 transition hover:bg-slate-50 hover:text-slate-700"
           title="Tindak lanjut & kelengkapan dokumen"
           aria-label="Notifikasi">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
            </svg>
            <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-amber-500 ring-2 ring-white"></span>
        </a>

        <!-- User Dropdown -->
        <div class="relative">
            <button id="user-menu-btn"
                    type="button"
                    class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white py-1.5 pl-2 pr-3 text-left transition hover:bg-slate-50"
                    aria-expanded="false"
                    aria-haspopup="true">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-600 text-xs font-bold text-white">
                    {{ $currentProfile['initials'] }}
                </span>
                <span class="hidden sm:block leading-tight">
                    <span class="block text-xs font-semibold text-slate-800">{{ $currentProfile['name'] }}</span>
                    <span class="block text-[11px] text-slate-500">{{ $currentProfile['label'] }}</span>
                </span>
                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div id="user-menu-dropdown"
                 class="absolute right-0 mt-2 hidden w-56 origin-top-right rounded-2xl border border-slate-200 bg-white p-1.5 shadow-lg">
                <div class="border-b border-slate-100 px-3 py-2 sm:hidden">
                    <p class="text-xs font-semibold text-slate-800">{{ $currentProfile['name'] }}</p>
                    <p class="text-[11px] text-slate-500">{{ $currentProfile['label'] }}</p>
                </div>
                <a href="{{ route('password.change') }}"
                   class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                    </svg>
                    <span>Ubah Password</span>
                </a>
                <a href="{{ route('login') }}"
                   class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm text-rose-600 hover:bg-rose-50">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                    </svg>
                    <span>Keluar (Halaman Login)</span>
                </a>
            </div>
        </div>
    </div>
</header>
