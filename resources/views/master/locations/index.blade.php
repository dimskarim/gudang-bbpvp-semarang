@extends('layouts.app')

@section('title', 'Lokasi Gudang')
@section('page-title', 'Data Master / Lokasi Gudang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Data Lokasi Gudang" description="Daftar gudang, ruangan, rak, dan area penyimpanan bahan.">
        <x-slot:actions>
            <button type="button"
                    data-modal-create="{{ json_encode(['modalId' => 'modal-lokasi', 'formId' => 'form-lokasi', 'action' => route('master.locations.store')]) }}"
                    class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Lokasi</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Lokasi</th>
                        <th class="px-5 py-3">Area</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($locations as $loc)
                        <tr class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-slate-900">{{ $loc->nama }}</p>
                                <p class="text-xs text-slate-400">{{ $loc->deskripsi ?? '-' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $loc->area ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$loc->status" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button"
                                        data-modal-edit="{{ json_encode(['modalId' => 'modal-lokasi', 'formId' => 'form-lokasi', 'action' => route('master.locations.update', $loc), 'fields' => ['kode' => $loc->kode, 'status' => $loc->status, 'nama' => $loc->nama, 'deskripsi' => $loc->deskripsi, 'area' => $loc->area]]) }}"
                                        class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="modal-lokasi" title="Formulir Lokasi Gudang">
    <form id="form-lokasi" method="POST" action="{{ route('master.locations.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Kode Lokasi *</label><input name="kode" type="text" required placeholder="GDG-OTM-01" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Status</label><select name="status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Lokasi *</label><input name="nama" type="text" required placeholder="Gudang / Ruangan / Rak" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-medium text-slate-700">Deskripsi</label><textarea name="deskripsi" rows="2" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div><label class="block text-xs font-medium text-slate-700">Area / Keterangan</label><input name="area" type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-lokasi" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
