@extends('layouts.app')

@section('title', 'Kategori & Satuan')
@section('page-title', 'Data Master / Kategori & Satuan')

@section('content')
@php $tab = $tab ?? 'kategori'; @endphp

<div class="space-y-6">
    <x-page-header title="Kategori &amp; Satuan" description="Pengelompokan kategori dan satuan hitung barang gudang.">
        <x-slot:actions>
            @if($tab === 'satuan')
                <button type="button"
                        data-modal-create="{{ json_encode(['modalId' => 'modal-satuan', 'formId' => 'form-satuan', 'action' => route('master.units.store')]) }}"
                        class="btn btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    <span>Tambah Satuan</span>
                </button>
            @else
                <button type="button"
                        data-modal-create="{{ json_encode(['modalId' => 'modal-kategori', 'formId' => 'form-kategori', 'action' => route('master.categories.store')]) }}"
                        class="btn btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    <span>Tambah Kategori</span>
                </button>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
            <div class="inline-flex rounded-lg bg-slate-100 p-0.5 text-xs">
                <a href="{{ route('master.categories-units', ['tab' => 'kategori']) }}"
                   class="rounded-md px-3 py-1.5 font-medium {{ $tab === 'kategori' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">Kategori</a>
                <a href="{{ route('master.categories-units', ['tab' => 'satuan']) }}"
                   class="rounded-md px-3 py-1.5 font-medium {{ $tab === 'satuan' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">Satuan</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            @if($tab === 'kategori')
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-16 px-5 py-3">Nomor</th>
                            <th class="px-5 py-3">Nama Kategori</th>
                            <th class="px-5 py-3">Deskripsi</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($categories as $kat)
                            <tr class="hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900">{{ $kat->nama }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $kat->deskripsi ?? '-' }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$kat->status" /></td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button type="button"
                                                data-modal-edit="{{ json_encode(['modalId' => 'modal-kategori', 'formId' => 'form-kategori', 'action' => route('master.categories.update', $kat), 'fields' => ['kode' => $kat->kode, 'nama' => $kat->nama, 'deskripsi' => $kat->deskripsi, 'status' => $kat->status]]) }}"
                                                class="tbl-btn tbl-btn-primary">Ubah</button>
                                        <form method="POST" action="{{ route('master.categories.destroy', $kat) }}" class="inline" onsubmit="return confirm('Hapus kategori {{ $kat->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tbl-btn tbl-btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-16 px-5 py-3">Nomor</th>
                            <th class="px-5 py-3">Nama Satuan</th>
                            <th class="px-5 py-3">Simbol</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($units as $sat)
                            <tr class="hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900">{{ $sat->nama }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $sat->simbol }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$sat->status" /></td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button type="button"
                                                data-modal-edit="{{ json_encode(['modalId' => 'modal-satuan', 'formId' => 'form-satuan', 'action' => route('master.units.update', $sat), 'fields' => ['kode' => $sat->kode, 'nama' => $sat->nama, 'simbol' => $sat->simbol, "status" => $sat->status]]) }}"
                                                class="tbl-btn tbl-btn-primary">Ubah</button>
                                        <form method="POST" action="{{ route('master.units.destroy', $sat) }}" class="inline" onsubmit="return confirm('Hapus satuan {{ $sat->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tbl-btn tbl-btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>

<x-modal id="modal-kategori" title="Formulir Kategori">
    <form id="form-kategori" method="POST" action="{{ route('master.categories.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div><label class="block text-xs font-medium text-slate-700">Kode Kategori *</label><input name="kode" type="text" required placeholder="KAT-OTM" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Kategori *</label><input name="nama" type="text" required placeholder="Bahan Otomotif" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-medium text-slate-700">Deskripsi</label><textarea name="deskripsi" rows="2" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div><label class="block text-xs font-medium text-slate-700">Status</label><select name="status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-kategori" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>

<x-modal id="modal-satuan" title="Formulir Satuan">
    <form id="form-satuan" method="POST" action="{{ route('master.units.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Kode Satuan *</label><input name="kode" type="text" required placeholder="SAT-07" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Simbol *</label><input name="simbol" type="text" required placeholder="lbr" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Satuan *</label><input name="nama" type="text" required placeholder="Lembar" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-medium text-slate-700">Status</label><select name="status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-satuan" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
