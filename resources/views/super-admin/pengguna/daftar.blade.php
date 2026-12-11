@extends('layouts.app')

@section('title', 'Akun & Hak Akses')
@section('page-title', 'Pengaturan / Akun & Hak Akses')

@php $tab = $tab ?? 'pengguna'; @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Akun Pengguna &amp; Hak Akses" description="Kelola akun login pengguna dan atur kewenangan menu per peran.">
        <x-slot:actions>
            <button type="button"
                    data-modal-create="{{ json_encode(['modalId' => 'modal-user', 'formId' => 'form-user', 'action' => route('admin.users.store')]) }}"
                    class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Akun</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="border-b border-slate-100 px-5 py-3">
            <div class="inline-flex rounded-lg bg-slate-100 p-0.5 text-xs">
                <a href="{{ route('admin.users', ['tab' => 'pengguna']) }}"
                   class="rounded-md px-3 py-1.5 font-medium {{ $tab === 'pengguna' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">Daftar Akun</a>
                <a href="{{ route('admin.users', ['tab' => 'role']) }}"
                   class="rounded-md px-3 py-1.5 font-medium {{ $tab === 'role' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">Pengaturan Hak Akses</a>
            </div>
        </div>

        @if($tab === 'pengguna')
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-16 px-5 py-3">Nomor</th>
                            <th class="px-5 py-3">Username</th>
                            <th class="px-5 py-3">Nama Lengkap</th>
                            <th class="px-5 py-3">Peran</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($users as $u)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                                <td class="px-5 py-3.5 font-medium text-slate-900">{{ $u->username }}</td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $u->name }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $u->roleLabel() }}</td>
                                <td class="px-5 py-3.5"><x-status-badge :status="$u->status" /></td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button type="button"
                                                data-modal-edit="{{ json_encode(['modalId' => 'modal-user', 'formId' => 'form-user', 'action' => route('admin.users.update', $u), 'fields' => ['username' => $u->username, 'name' => $u->name, 'role' => $u->role, 'status' => $u->status]]) }}"
                                                class="tbl-btn tbl-btn-primary">Ubah</button>
                                        <form method="POST" action="{{ route('admin.users.reset', $u) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="tbl-btn tbl-btn-amber">Reset Password</button>
                                        </form>
                                        @if(($authUser?->id ?? null) !== $u->id)
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Hapus akun {{ $u->username }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tbl-btn tbl-btn-danger">Hapus</button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <form method="POST" action="{{ route('admin.permissions.save') }}">
                @csrf
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                            <tr>
                                <th class="w-16 px-5 py-3">Nomor</th>
                                <th class="px-5 py-3">Fitur / Kewenangan</th>
                                <th class="px-5 py-3 text-center">Super Admin</th>
                                <th class="px-5 py-3 text-center">Admin Gudang</th>
                                <th class="px-5 py-3 text-center">Pegawai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($permissions as $perm)
                                <tr>
                                    <td class="px-5 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                    <td class="px-5 py-3.5 text-slate-800">{{ $perm->module_label }}</td>
                                    <td class="px-5 py-3.5 text-center">
                                        @if($perm->module_key === 'admin')
                                            <input type="hidden" name="permissions[{{ $perm->id }}][super_admin]" value="1">
                                            <input type="checkbox" checked disabled title="Super Admin selalu memiliki akses pengaturan akun &amp; hak akses" class="h-4 w-4 rounded border-slate-300 text-brand-600 opacity-60">
                                        @else
                                            <input type="checkbox" name="permissions[{{ $perm->id }}][super_admin]" @checked($perm->super_admin) class="h-4 w-4 rounded border-slate-300 text-brand-600">
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-center"><input type="checkbox" name="permissions[{{ $perm->id }}][admin_gudang]" @checked($perm->admin_gudang) class="h-4 w-4 rounded border-slate-300 text-brand-600"></td>
                                    <td class="px-5 py-3.5 text-center"><input type="checkbox" name="permissions[{{ $perm->id }}][panitia]" @checked($perm->panitia) class="h-4 w-4 rounded border-slate-300 text-brand-600"></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-end border-t border-slate-100 bg-slate-50/50 p-4">
                    <button type="submit" class="btn btn-primary">Simpan Hak Akses</button>
                </div>
            </form>
        @endif
    </div>
</div>

<x-modal id="modal-user" title="Formulir Akun Pengguna">
    <form id="form-user" method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Username Login *</label><input name="username" type="text" required placeholder="petugas.baru" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Peran *</label><select name="role" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="admin_gudang">Admin Gudang</option><option value="pegawai">Pegawai</option><option value="super_admin">Super Admin</option></select></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Lengkap *</label><input name="name" type="text" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Password (untuk akun baru)</label><input name="password" type="password" value="password" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Status</label><select name="status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-user" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
