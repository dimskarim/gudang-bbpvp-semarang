@extends('layouts.app')

@section('title', 'Data Pegawai')
@section('page-title', 'Data Master / Pegawai')

@section('content')
<div class="space-y-6">
    <x-page-header title="Data Pegawai" description="Pegawai yang bertugas sebagai pengelola gudang, penanggung jawab pelatihan, atau penerima barang.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-pegawai"
                    class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                + Tambah Pegawai
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="border-b border-slate-100 p-4" data-filter-container="employees-table-body">
            <input data-filter-search type="text" placeholder="Cari nama, NIP, atau bagian..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Pegawai</th>
                        <th class="px-5 py-3">Jabatan &amp; Bagian</th>
                        <th class="px-5 py-3">Telepon</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="employees-table-body" class="divide-y divide-slate-100">
                    @foreach([
                        ['nip' => '198804122015031002', 'nama' => 'Budi Santoso, S.Kom', 'jabatan' => 'Koordinator Sarpras & Gudang', 'unit' => 'Subbag Umum', 'telp' => '0812-3456-7890', 'status' => 'aktif'],
                        ['nip' => '199107192019022004', 'nama' => 'Siti Rahmawati, A.Md', 'jabatan' => 'Pengelola Persediaan', 'unit' => 'Gudang Bahan Pelatihan', 'telp' => '0813-2244-5566', 'status' => 'aktif'],
                        ['nip' => '198511032014021001', 'nama' => 'Andi Pratama, S.T.', 'jabatan' => 'Instruktur / Panitia Pelatihan', 'unit' => 'Kejuruan Teknik Las', 'telp' => '0856-9876-5432', 'status' => 'aktif'],
                        ['nip' => '199302212020121003', 'nama' => 'Rudi Hartono, S.T.', 'jabatan' => 'Instruktur Pelatihan', 'unit' => 'Kejuruan Teknik Listrik', 'telp' => '0819-3322-1100', 'status' => 'aktif'],
                    ] as $emp)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-slate-900">{{ $emp['nama'] }}</p>
                                <p class="text-xs tabular-nums text-slate-400">NIP {{ $emp['nip'] }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-slate-700">{{ $emp['jabatan'] }}</p>
                                <p class="text-xs text-slate-400">{{ $emp['unit'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-500">{{ $emp['telp'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$emp['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button" data-modal-open="modal-pegawai" class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Pegawai tidak ditemukan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="4" :total="32" />
    </div>
</div>

<x-modal id="modal-pegawai" title="Formulir Data Pegawai">
    <form class="space-y-4">
        <div><label class="block text-xs font-medium text-slate-700">NIP / Identitas Pegawai</label><input type="text" placeholder="19xxxxxxxxxxxxxxxx" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Pegawai *</label><input type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Jabatan</label><input type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Bagian / Unit</label><input type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Nomor Telepon</label><input type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Status</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Aktif</option><option>Nonaktif</option></select></div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-pegawai" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600">Batal</button>
            <button type="button" data-demo-action="Data pegawai berhasil disimpan (simulasi UI)." data-close-modal="modal-pegawai" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
