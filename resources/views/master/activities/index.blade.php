@extends('layouts.app')

@section('title', 'Kegiatan Pelatihan')
@section('page-title', 'Data Master / Kegiatan Pelatihan')

@section('content')
<div class="space-y-6">
    <x-page-header title="Kegiatan Pelatihan" description="Daftar kelas pelatihan beserta periode, kejuruan, dan penanggung jawabnya.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-kegiatan"
                    class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700">
                + Tambah Kegiatan
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="border-b border-slate-100 p-4" data-filter-container="activities-table-body">
            <input data-filter-search type="text" placeholder="Cari kegiatan, kejuruan, atau penanggung jawab..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Kegiatan</th>
                        <th class="px-5 py-3">Periode &amp; Lokasi</th>
                        <th class="px-5 py-3">Penanggung Jawab</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="activities-table-body" class="divide-y divide-slate-100">
                    @foreach([
                        ['kode' => 'PLT-2026-014', 'nama' => 'Las SMAW 3G — Angkatan II', 'jenis' => 'Pelatihan Institusional', 'kejuruan' => 'Teknik Las', 'tgl' => '01 Des – 23 Des 2026', 'lokasi' => 'Workshop Las B', 'pj' => 'Andi Pratama, S.T.', 'status' => 'berjalan'],
                        ['kode' => 'PLT-2026-015', 'nama' => 'Instalasi Listrik Bangunan Sederhana', 'jenis' => 'Pelatihan Institusional', 'kejuruan' => 'Teknik Listrik', 'tgl' => '03 Des – 28 Des 2026', 'lokasi' => 'Lab Listrik 1', 'pj' => 'Rudi Hartono, S.T.', 'status' => 'berjalan'],
                        ['kode' => 'PLT-2026-011', 'nama' => 'Tata Busana Menjahit Dasar', 'jenis' => 'PBK Boarding', 'kejuruan' => 'Fashion Technology', 'tgl' => '10 Nov – 12 Des 2026', 'lokasi' => 'Workshop Busana 2', 'pj' => 'Dewi Lestari, S.Pd', 'status' => 'berjalan'],
                        ['kode' => 'PLT-2026-018', 'nama' => 'Servis Sepeda Motor Injeksi', 'jenis' => 'Pelatihan Institusional', 'kejuruan' => 'Teknik Otomotif', 'tgl' => '05 Jan – 30 Jan 2027', 'lokasi' => 'Workshop Otomotif', 'pj' => 'Agus Setiawan, S.T.', 'status' => 'rencana'],
                    ] as $act)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('training-materials.card-activity', ['code' => $act['kode']]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $act['nama'] }}</a>
                                <p class="text-xs text-slate-400">{{ $act['kejuruan'] }} &bull; {{ $act['jenis'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                <span class="block">{{ $act['tgl'] }}</span>
                                <span class="block text-xs text-slate-400">{{ $act['lokasi'] }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $act['pj'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$act['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-3">
                                <a href="{{ route('training-materials.card-activity', ['code' => $act['kode']]) }}" class="text-xs font-medium text-slate-500 hover:text-brand-600">Kartu Bahan</a>
                                <button type="button" data-modal-open="modal-kegiatan" class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Kegiatan tidak ditemukan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="4" :total="18" />
    </div>
</div>

<x-modal id="modal-kegiatan" title="Formulir Kegiatan Pelatihan" maxWidth="max-w-xl">
    <form class="space-y-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Kode Kegiatan *</label><input type="text" placeholder="PLT-2026-019" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Jenis Pelatihan *</label><input type="text" placeholder="PBK Institusional / MTU" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Kegiatan *</label><input type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Bagian / Kejuruan *</label><input type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Penanggung Jawab *</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Andi Pratama, S.T.</option><option>Rudi Hartono, S.T.</option></select></div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Tanggal Mulai *</label><input type="date" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Tanggal Selesai *</label><input type="date" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Lokasi Kegiatan</label><input type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Status</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Berjalan</option><option>Direncanakan</option><option>Selesai</option></select></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Deskripsi</label><textarea rows="2" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-kegiatan" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600">Batal</button>
            <button type="button" data-demo-action="Kegiatan pelatihan berhasil disimpan (simulasi UI)." data-close-modal="modal-kegiatan" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
