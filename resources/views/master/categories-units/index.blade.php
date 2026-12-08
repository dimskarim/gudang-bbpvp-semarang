@extends('layouts.app')

@section('title', 'Kategori & Satuan')
@section('page-title', 'Data Master / Kategori & Satuan')

@section('content')
@php $tab = $tab ?? 'kategori'; @endphp

<div class="space-y-6">
    <x-page-header title="Kategori &amp; Satuan" description="Pengelompokan kategori dan satuan hitung barang gudang.">
        <x-slot:actions>
            <button type="button" data-modal-open="{{ $tab === 'satuan' ? 'modal-satuan' : 'modal-kategori' }}" class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah {{ $tab === 'satuan' ? 'Satuan' : 'Kategori' }}</span>
            </button>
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
                        @foreach([
                            ['kode' => 'KAT-ATK', 'nama' => 'Alat Tulis Kantor (ATK)', 'desk' => 'Kertas HVS, ballpoint, binder clip, toner, lakband, stapler, map, dll. (34 item SP LSP)', 'status' => 'aktif'],
                            ['kode' => 'KAT-LSP', 'nama' => 'Bahan Sertifikasi (LSP)', 'desk' => 'Perlengkapan uji kompetensi dan administrasi LSP BBPVP Semarang', 'status' => 'aktif'],
                            ['kode' => 'KAT-LAS', 'nama' => 'Bahan Pelatihan Kejuruan Las', 'desk' => 'Perlengkapan dan bahan praktik Kejuruan Las', 'status' => 'aktif'],
                            ['kode' => 'KAT-TIK', 'nama' => 'Bahan Pelatihan Kejuruan TIK', 'desk' => 'Perlengkapan dan bahan praktik Kejuruan TIK', 'status' => 'aktif'],
                            ['kode' => 'KAT-FSN', 'nama' => 'Bahan Pelatihan Kejuruan Fashion', 'desk' => 'Perlengkapan dan bahan praktik Kejuruan Fashion Technology', 'status' => 'aktif'],
                        ] as $kat)
                            <tr class="hover:bg-slate-50/60">
                                <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900">{{ $kat['nama'] }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $kat['desk'] }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$kat['status']" /></td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <button type="button" data-modal-open="modal-kategori" class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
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
                                <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900">{{ $sat['nama'] }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $sat['simbol'] }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$sat['status']" /></td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <button type="button" data-modal-open="modal-satuan" class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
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
    <form class="space-y-4">
        <div><label class="block text-xs font-medium text-slate-700">Kode Kategori *</label><input type="text" placeholder="KAT-OTM" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Kategori *</label><input type="text" placeholder="Bahan Otomotif" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-medium text-slate-700">Deskripsi</label><textarea rows="2" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div><label class="block text-xs font-medium text-slate-700">Status</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Aktif</option><option>Nonaktif</option></select></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-kategori" class="btn btn-secondary">Batal</button>
            <button type="button" data-demo-action="Kategori berhasil disimpan (simulasi UI)." data-close-modal="modal-kategori" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>

<x-modal id="modal-satuan" title="Formulir Satuan">
    <form class="space-y-4">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Kode Satuan *</label><input type="text" placeholder="SAT-08" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Simbol *</label><input type="text" placeholder="lbr" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Satuan *</label><input type="text" placeholder="Lembar" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-medium text-slate-700">Status</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Aktif</option><option>Nonaktif</option></select></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-satuan" class="btn btn-secondary">Batal</button>
            <button type="button" data-demo-action="Satuan berhasil disimpan (simulasi UI)." data-close-modal="modal-satuan" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
