@extends('layouts.app')

@section('title', 'Kegiatan Pelatihan')
@section('page-title', 'Data Master / Kegiatan Pelatihan')

@section('content')
<div class="space-y-6">
    <x-page-header title="Kegiatan Pelatihan" description="Daftar kegiatan pelatihan &amp; pengadaan unit kerja BBPVP Semarang beserta tahun anggaran, kejuruan/bagian, dan penanggung jawabnya.">
        <x-slot:actions>
            <button type="button"
                    data-modal-create="{{ json_encode(['modalId' => 'modal-kegiatan', 'formId' => 'form-kegiatan', 'action' => route('master.activities.store')]) }}"
                    class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Kegiatan</span>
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
                    @foreach($activities as $act)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('training-materials.card-activity', ['code' => $act->kode]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $act->nama }}</a>
                                <p class="text-xs text-slate-400">{{ $act->kejuruan }} - {{ $act->jenis }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                <span class="block">{{ $act->tgl }}</span>
                                <span class="block text-xs text-slate-400">{{ $act->lokasi }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $act->pj }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$act->status" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-3">
                                <a href="{{ route('training-materials.card-activity', ['code' => $act->kode]) }}" class="text-xs font-medium text-slate-500 hover:text-brand-600">Kartu Bahan</a>
                                <button type="button"
                                        data-modal-edit="{{ json_encode(['modalId' => 'modal-kegiatan', 'formId' => 'form-kegiatan', 'action' => route('master.activities.update', $act), 'fields' => ['kode' => $act->kode, 'jenis' => $act->jenis, 'nama' => $act->nama, 'lokasi' => $act->lokasi, 'kejuruan' => $act->kejuruan, 'pj' => $act->pj, 'tgl' => $act->tgl, 'nomor_sp' => $act->nomor_sp, 'status' => $act->status]]) }}"
                                        class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Kegiatan tidak ditemukan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="min(20, $activities->count())" :total="$activities->count()" />
    </div>
</div>

<x-modal id="modal-kegiatan" title="Formulir Kegiatan Pelatihan" maxWidth="max-w-xl">
    <form id="form-kegiatan" method="POST" action="{{ route('master.activities.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Kode Kegiatan *</label><input name="kode" type="text" required placeholder="PLT-2026-019" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Jenis Pelatihan *</label><input name="jenis" type="text" placeholder="Pelatihan (TA 2026)" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Nama Kegiatan / Pekerjaan *</label><input name="nama" type="text" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Unit Kerja / Lokasi *</label><input name="lokasi" type="text" value="BBPVP Semarang" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Bagian / Kejuruan *</label><input name="kejuruan" type="text" placeholder="LAS / LSP / TIK / FASHION / BAHASA" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Penanggung Jawab / Kajur *</label><select name="pj" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Nur Tri Anggraini, S.Pd.</option>@foreach($kajurs as $k)<option>{{ $k->nama }}</option>@endforeach</select></div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div><label class="block text-xs font-medium text-slate-700">Periode / Tanggal</label><input name="tgl" type="text" value="Tahun Anggaran 2026" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Nomor SP (Opsional)</label><input name="nomor_sp" type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Status</label><select name="status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="berjalan">Berjalan</option><option value="rencana">Direncanakan</option><option value="selesai">Selesai</option></select></div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-kegiatan" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
