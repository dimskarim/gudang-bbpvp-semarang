@extends('layouts.app')

@section('title', 'Data Pegawai')
@section('page-title', 'Data Master / Pegawai')

@section('content')
<div class="space-y-6">
    <x-page-header title="Data Pegawai" description="Daftar nominatif pegawai BBPVP Semarang (NIP, jabatan, pangkat/golongan, unit/kejuruan, serta peran penanda tangan dokumen).">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-import-pegawai" class="btn btn-secondary">Import Excel (Nomi)</button>
            <button type="button" data-modal-open="modal-pegawai" class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Pegawai</span>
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
                            <td class="px-5 py-3.5 font-medium text-slate-900">{{ $emp['nama'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-600">{{ $emp['nip'] }}</td>
                            <td class="px-5 py-3.5">
                                <p class="text-slate-700">{{ $emp['jabatan'] }}</p>
                                <p class="text-xs text-slate-400">{{ $emp['unit'] }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-slate-700">{{ $emp['golongan'] !== '-' ? $emp['golongan'] : '-' }}</p>
                                @if($emp['peran'] !== '-')
                                    <p class="text-xs text-brand-700">{{ $emp['peran'] }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$emp['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button" data-modal-open="modal-pegawai" class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="7" class="px-5 py-8 text-center text-sm text-slate-400">Pegawai tidak ditemukan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="min(20, count($employees))" :total="count($employees)" />
    </div>
</div>

<x-modal id="modal-pegawai" title="Formulir Data Pegawai" maxWidth="max-w-xl">
    <form class="space-y-4">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">NIP / Identitas Pegawai</label><input type="text" placeholder="19xxxxxxxxxxxxxxxx" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Pangkat / Golongan</label><input type="text" placeholder="Penata Muda / III/a" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Pegawai (beserta gelar) *</label><input type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Jabatan</label><input type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Bagian / Subkelompok / Kejuruan</label><input type="text" placeholder="Bagian Umum / Kejuruan Las / LSP" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Peran Penanda Tangan Dokumen</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Tidak Ditentukan</option><option>Petugas Gudang / Tim Pendukung PPK</option><option>Kajur / Instruktur</option><option>Subkoor Penyelenggara</option><option>Operator BMN</option><option>Kabag Umum</option></select></div>
            <div><label class="block text-xs font-medium text-slate-700">Status</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Aktif</option><option>Nonaktif</option></select></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nomor Telepon</label><input type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-pegawai" class="btn btn-secondary">Batal</button>
            <button type="button" data-demo-action="Data pegawai berhasil disimpan (simulasi UI)." data-close-modal="modal-pegawai" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>

<x-modal id="modal-import-pegawai" title="Import Daftar Nominatif Pegawai (Excel)">
    <div class="space-y-4">
        <p class="text-sm text-slate-600">Unggah file .xlsx daftar nominatif pegawai (seperti sheet <strong>Nomi per bidang per januari</strong>) untuk memperbarui master pegawai secara massal.</p>
        <input type="file" accept=".xlsx,.xls,.csv" class="block w-full rounded-lg border border-slate-200 p-2 text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-brand-700">
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-import-pegawai" class="btn btn-secondary">Batal</button>
            <button type="button" data-demo-action="Data nominatif pegawai berhasil diimpor (simulasi UI)." data-close-modal="modal-import-pegawai" class="btn btn-primary">Proses Import</button>
        </div>
    </div>
</x-modal>
@endsection
