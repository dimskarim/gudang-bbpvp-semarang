@extends('layouts.app')

@section('title', 'Akun & Hak Akses')
@section('page-title', 'Pengaturan / Akun & Hak Akses')

@php $tab = $tab ?? 'pengguna'; @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Akun Pengguna &amp; Hak Akses" description="Kelola akun login pengguna dan atur kewenangan menu per peran.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-user" class="btn btn-primary">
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
                        @foreach([
                            ['username' => 'kabag.umum', 'nama' => 'Arne Saputra, S.T., M.M.', 'role' => 'Super Admin', 'status' => 'aktif'],
                            ['username' => 'petugas.gudang', 'nama' => 'Jumadi', 'role' => 'Admin Gudang', 'status' => 'aktif'],
                            ['username' => 'operator.bmn', 'nama' => 'Debi Hartanti, S.Pd.', 'role' => 'Admin Gudang', 'status' => 'aktif'],
                            ['username' => 'pemohon.lsp', 'nama' => 'Nur Tri Anggraini, S.Pd.', 'role' => 'Panitia / Petugas', 'status' => 'aktif'],
                        ] as $u)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                                <td class="px-5 py-3.5 font-medium text-slate-900">{{ $u['username'] }}</td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $u['nama'] }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $u['role'] }}</td>
                                <td class="px-5 py-3.5"><x-status-badge :status="$u['status']" /></td>
                                <td class="px-5 py-3.5 text-right space-x-3">
                                    <button type="button" data-modal-open="modal-user" class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
                                    <button type="button" data-demo-action="Password akun {{ $u['username'] }} berhasil direset (simulasi UI)." class="text-xs font-medium text-amber-700 hover:underline">Reset Password</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-16 px-5 py-3">Nomor</th>
                            <th class="px-5 py-3">Fitur / Kewenangan</th>
                            <th class="px-5 py-3 text-center">Super Admin</th>
                            <th class="px-5 py-3 text-center">Admin Gudang</th>
                            <th class="px-5 py-3 text-center">Panitia / Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach([
                            ['modul' => 'Kelola Akun, Hak Akses & Catatan Aktivitas', 'sa' => true, 'ag' => false, 'pt' => false],
                            ['modul' => 'Kelola Data Master (Barang, Penyedia, Kegiatan)', 'sa' => true, 'ag' => true, 'pt' => false],
                            ['modul' => 'Catat Barang Masuk & Masukkan ke Stok', 'sa' => true, 'ag' => true, 'pt' => false],
                            ['modul' => 'Atur Rencana Bahan Pelatihan', 'sa' => true, 'ag' => true, 'pt' => false],
                            ['modul' => 'Ajukan & Pantau Permintaan Barang Miliknya', 'sa' => true, 'ag' => true, 'pt' => true],
                            ['modul' => 'Proses Pengambilan & Pengurangan Stok', 'sa' => true, 'ag' => true, 'pt' => false],
                            ['modul' => 'Kelola Dokumen & Cetak Laporan', 'sa' => true, 'ag' => true, 'pt' => false],
                        ] as $perm)
                            <tr>
                                <td class="px-5 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-5 py-3.5 text-slate-800">{{ $perm['modul'] }}</td>
                                <td class="px-5 py-3.5 text-center"><input type="checkbox" @checked($perm['sa']) class="h-4 w-4 rounded border-slate-300 text-brand-600"></td>
                                <td class="px-5 py-3.5 text-center"><input type="checkbox" @checked($perm['ag']) class="h-4 w-4 rounded border-slate-300 text-brand-600"></td>
                                <td class="px-5 py-3.5 text-center"><input type="checkbox" @checked($perm['pt']) class="h-4 w-4 rounded border-slate-300 text-brand-600"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex justify-end border-t border-slate-100 bg-slate-50/50 p-4">
                <button type="button" data-demo-action="Pengaturan hak akses berhasil disimpan (simulasi UI)." class="btn btn-primary">Simpan Hak Akses</button>
            </div>
        @endif
    </div>
</div>

<x-modal id="modal-user" title="Formulir Akun Pengguna">
    <form class="space-y-4">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Username Login *</label><input type="text" placeholder="petugas.baru" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Peran *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Admin Gudang</option><option>Panitia / Petugas</option><option>Super Admin</option></select></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Lengkap *</label><input type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-medium text-slate-700">Password Awal *</label><input type="password" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-user" class="btn btn-secondary">Batal</button>
            <button type="button" data-demo-action="Akun pengguna berhasil disimpan (simulasi UI)." data-close-modal="modal-user" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
