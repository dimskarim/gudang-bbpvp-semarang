@extends('layouts.app')

@section('title', 'Pengguna & Hak Akses')
@section('page-title', 'Sistem / Pengguna & Hak Akses')

@php $tab = $tab ?? 'pengguna'; @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Manajemen Pengguna, Role &amp; Hak Akses" description="Pengelolaan akun pengguna dan matriks izin modul khusus Super Admin.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-user"
                    class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                + Tambah Pengguna
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="inline-flex rounded-xl border border-slate-200 bg-white p-1 shadow-sm">
        <a href="{{ route('admin.users', ['tab' => 'pengguna']) }}"
           class="rounded-lg px-4 py-2 text-xs font-semibold {{ $tab === 'pengguna' ? 'bg-brand-600 text-white' : 'text-slate-600 hover:text-slate-900' }}">Daftar Pengguna</a>
        <a href="{{ route('admin.users', ['tab' => 'role']) }}"
           class="rounded-lg px-4 py-2 text-xs font-semibold {{ $tab === 'role' ? 'bg-brand-600 text-white' : 'text-slate-600 hover:text-slate-900' }}">Matriks Role &amp; Permission</a>
    </div>

    @if($tab === 'pengguna')
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Username</th>
                            <th class="px-5 py-3">Nama Lengkap</th>
                            <th class="px-5 py-3">Role</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach([
                            ['username' => 'super.admin', 'nama' => 'Budi Santoso, S.Kom', 'role' => 'Super Admin', 'status' => 'aktif'],
                            ['username' => 'admin.gudang', 'nama' => 'Siti Rahmawati, A.Md', 'role' => 'Admin Gudang', 'status' => 'aktif'],
                            ['username' => 'panitia.las', 'nama' => 'Andi Pratama, S.T.', 'role' => 'Panitia / Petugas', 'status' => 'aktif'],
                        ] as $u)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-5 py-3.5 font-mono text-xs font-semibold text-brand-700">{{ $u['username'] }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $u['nama'] }}</td>
                                <td class="px-5 py-3.5"><span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $u['role'] }}</span></td>
                                <td class="px-5 py-3.5"><x-status-badge :status="$u['status']" /></td>
                                <td class="px-5 py-3.5 text-right space-x-1.5">
                                    <button type="button" data-modal-open="modal-user" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-700">Ubah</button>
                                    <button type="button" data-demo-action="Password akun {{ $u['username'] }} berhasil direset (simulasi UI)." class="rounded-lg border border-amber-200 px-2.5 py-1 text-xs font-medium text-amber-700">Reset Password</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- Matriks Permission (PRD Bab 4) -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Modul / Hak Akses</th>
                            <th class="px-5 py-3 text-center">Super Admin</th>
                            <th class="px-5 py-3 text-center">Admin Gudang</th>
                            <th class="px-5 py-3 text-center">Panitia / Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach([
                            ['modul' => 'Kelola Pengguna, Role & Audit Trail', 'sa' => true, 'ag' => false, 'pt' => false],
                            ['modul' => 'Kelola Master Data', 'sa' => true, 'ag' => true, 'pt' => false],
                            ['modul' => 'Penerimaan Barang & Posting Stok', 'sa' => true, 'ag' => true, 'pt' => false],
                            ['modul' => 'Kegiatan Pelatihan & Kebutuhan Bahan', 'sa' => true, 'ag' => true, 'pt' => false],
                            ['modul' => 'Buat & Lihat Permintaan Barang Miliknya', 'sa' => true, 'ag' => true, 'pt' => true],
                            ['modul' => 'Proses Permintaan & Pengambilan Barang', 'sa' => true, 'ag' => true, 'pt' => false],
                            ['modul' => 'Kelola Dokumen & Cetak Laporan Operasional', 'sa' => true, 'ag' => true, 'pt' => false],
                        ] as $perm)
                            <tr>
                                <td class="px-5 py-3.5 font-medium text-slate-800">{{ $perm['modul'] }}</td>
                                <td class="px-5 py-3.5 text-center"><input type="checkbox" @checked($perm['sa']) class="h-4 w-4 rounded border-slate-300 text-brand-600"></td>
                                <td class="px-5 py-3.5 text-center"><input type="checkbox" @checked($perm['ag']) class="h-4 w-4 rounded border-slate-300 text-brand-600"></td>
                                <td class="px-5 py-3.5 text-center"><input type="checkbox" @checked($perm['pt']) class="h-4 w-4 rounded border-slate-300 text-brand-600"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex justify-end border-t border-slate-100 p-4">
                <button type="button" data-demo-action="Matriks hak akses role berhasil diperbarui (simulasi UI)." class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white">Simpan Hak Akses</button>
            </div>
        </div>
    @endif
</div>

<x-modal id="modal-user" title="Formulir Akun Pengguna">
    <form class="space-y-4">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-700">Username *</label><input type="text" placeholder="petugas.baru" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-700">Role *</label><select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"><option>Admin Gudang</option><option>Panitia / Petugas</option><option>Super Admin</option></select></div>
        </div>
        <div><label class="block text-xs font-semibold text-slate-700">Nama Lengkap (atau pilih Pegawai) *</label><input type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-semibold text-slate-700">Password Awal *</label><input type="password" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-user" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
            <button type="button" data-demo-action="Akun pengguna berhasil disimpan (simulasi UI)." data-close-modal="modal-user" class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
