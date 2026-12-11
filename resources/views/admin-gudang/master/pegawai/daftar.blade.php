@extends('layouts.app')

@section('title', 'Pegawai')
@section('page-title', 'Data Master / Pegawai')

@section('content')
<div class="space-y-6">
    <x-page-header title="Data Pegawai BBPVP Semarang" description="Daftar pegawai BBPVP Semarang (sheet Nominatif), meliputi nama, NIP, jabatan, unit/kejuruan, serta peran penanda tangan dokumen.">
        <x-slot:actions>
            <button type="button"
                    data-modal-create="{{ json_encode(['modalId' => 'modal-pegawai', 'formId' => 'form-pegawai', 'action' => route('master.employees.store')]) }}"
                    class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Pegawai</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="employees-table-body">
            <input data-filter-search type="text" placeholder="Cari nama, NIP, jabatan, atau kejuruan..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">
            <select data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                <option value="">Semua Bagian / Kejuruan</option>
                <option value="BAGIAN UMUM">Bagian Umum</option>
                <option value="KEJURUAN BAHASA">Kejuruan Bahasa</option>
                <option value="KEJURUAN TIK">Kejuruan TIK</option>
                <option value="KEJURUAN LAS">Kejuruan Las</option>
                <option value="KEJURUAN BISNIS">Kejuruan Bisnis &amp; Manajemen</option>
                <option value="KEJURUAN TATA KECANTIKAN">Kejuruan Tata Kecantikan</option>
                <option value="KEJURUAN FASHION">Kejuruan Fashion</option>
                <option value="KEJURUAN PARIWISATA">Kejuruan Pariwisata / Barista</option>
                <option value="LSP">LSP</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Pegawai</th>
                        <th class="px-5 py-3">NIP</th>
                        <th class="px-5 py-3">Jabatan</th>
                        <th class="px-5 py-3">Pangkat / Golongan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="employees-table-body" class="divide-y divide-slate-100">
                    @foreach($employees as $emp)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-900">{{ $emp->nama }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-600">{{ $emp->nip ?? '-' }}</td>
                            <td class="px-5 py-3.5">
                                <p class="text-slate-700">{{ $emp->jabatan ?? '-' }}</p>
                                <p class="text-xs text-slate-400">{{ $emp->unit ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-slate-700">{{ $emp->golongan !== '-' ? ($emp->golongan ?? '-') : '-' }}</p>
                                @if($emp->peran && $emp->peran !== '-')
                                    <p class="text-xs text-brand-700">{{ $emp->peran }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$emp->status" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button type="button"
                                            data-modal-edit="{{ json_encode(['modalId' => 'modal-pegawai', 'formId' => 'form-pegawai', 'action' => route('master.employees.update', $emp), 'fields' => ['nip' => $emp->nip, 'golongan' => $emp->golongan, 'nama' => $emp->nama, 'jabatan' => $emp->jabatan, 'unit' => $emp->unit, 'peran' => $emp->peran, 'status' => $emp->status, 'telp' => $emp->telp]]) }}"
                                            class="tbl-btn tbl-btn-primary">Ubah</button>
                                    <form method="POST" action="{{ route('master.employees.destroy', $emp) }}" class="inline" onsubmit="return confirm('Hapus data pegawai {{ $emp->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tbl-btn tbl-btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="7" class="px-5 py-8 text-center text-sm text-slate-400">Pegawai tidak ditemukan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="min(20, $employees->count())" :total="$employees->count()" />
    </div>
</div>

<x-modal id="modal-pegawai" title="Formulir Data Pegawai" maxWidth="max-w-xl">
    <form id="form-pegawai" method="POST" action="{{ route('master.employees.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">NIP / Identitas Pegawai</label><input name="nip" type="text" placeholder="19xxxxxxxxxxxxxxxx" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Pangkat / Golongan</label><input name="golongan" type="text" placeholder="Penata Muda (III/a)" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Pegawai (beserta gelar) *</label><input name="nama" type="text" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Jabatan</label><input name="jabatan" type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Bagian / Subkelompok / Kejuruan</label><input name="unit" type="text" placeholder="BAGIAN UMUM / KEJURUAN LAS / LSP" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Peran Penanda Tangan Dokumen</label><select name="peran" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="-">Tidak Ditentukan</option><option>Petugas Gudang</option><option>Petugas Gudang / Tim Pendukung PPK</option><option>Kajur / Instruktur</option><option>Subkoor Penyelenggara</option><option>Operator BMN</option><option>Kabag Umum (Menyetujui)</option></select></div>
            <div><label class="block text-xs font-medium text-slate-700">Status</label><select name="status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nomor Telepon</label><input name="telp" type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-pegawai" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
