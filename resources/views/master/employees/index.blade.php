@extends('layouts.app')

@section('title', 'Master Data Pegawai')
@section('page-title', 'Master Data / Pegawai')

@section('content')
<div class="space-y-6">
    <x-page-header title="Data Pegawai" description="Data pegawai yang berperan sebagai petugas gudang, penanggung jawab kegiatan, atau penerima barang.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-pegawai"
                    class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                + Tambah Pegawai
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">NIP / Identitas</th>
                        <th class="px-5 py-3">Nama Pegawai</th>
                        <th class="px-5 py-3">Jabatan</th>
                        <th class="px-5 py-3">Bagian / Unit</th>
                        <th class="px-5 py-3">Telepon</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['nip' => '198804122015031002', 'nama' => 'Budi Santoso, S.Kom', 'jabatan' => 'Koordinator Sarpras & Gudang', 'unit' => 'Subbag Umum', 'telp' => '0812-3456-7890', 'status' => 'aktif'],
                        ['nip' => '199107192019022004', 'nama' => 'Siti Rahmawati, A.Md', 'jabatan' => 'Pengelola Persediaan', 'unit' => 'Gudang Bahan Pelatihan', 'telp' => '0813-2244-5566', 'status' => 'aktif'],
                        ['nip' => '198511032014021001', 'nama' => 'Andi Pratama, S.T.', 'jabatan' => 'Instruktur / Panitia Pelatihan', 'unit' => 'Kejuruan Teknik Las', 'telp' => '0856-9876-5432', 'status' => 'aktif'],
                        ['nip' => '199302212020121003', 'nama' => 'Rudi Hartono, S.T.', 'jabatan' => 'Instruktur Pelatihan', 'unit' => 'Kejuruan Teknik Listrik', 'telp' => '0819-3322-1100', 'status' => 'aktif'],
                    ] as $emp)
                        <tr class="hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs text-slate-600">{{ $emp['nip'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-slate-900">{{ $emp['nama'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $emp['jabatan'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $emp['unit'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500">{{ $emp['telp'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$emp['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button" data-modal-open="modal-pegawai" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-700 hover:border-brand-300">Ubah</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="4" :total="32" />
    </div>
</div>

<x-modal id="modal-pegawai" title="Formulir Data Pegawai">
    <form class="space-y-4">
        <div><label class="block text-xs font-semibold text-slate-700">NIP / Identitas Pegawai</label><input type="text" placeholder="19xxxxxxxxxxxxxxxx" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-semibold text-slate-700">Nama Pegawai *</label><input type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-700">Jabatan</label><input type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-700">Bagian / Unit</label><input type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-700">Nomor Telepon</label><input type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-700">Status</label><select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"><option>Aktif</option><option>Nonaktif</option></select></div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-pegawai" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
            <button type="button" data-demo-action="Data pegawai berhasil disimpan (simulasi UI)." data-close-modal="modal-pegawai" class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
