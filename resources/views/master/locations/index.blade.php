@extends('layouts.app')

@section('title', 'Master Lokasi Gudang')
@section('page-title', 'Master Data / Lokasi Gudang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Data Lokasi Gudang" description="Kelola gudang, ruangan, rak, dan area penyimpanan bahan pelatihan.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-lokasi"
                    class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                + Tambah Lokasi
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        @foreach([
            ['kode' => 'GDG-UTAMA', 'nama' => 'Gudang Utama BBPVP', 'desk' => 'Gudang induk penerimaan barang masuk dan stok umum', 'ket' => 'Rak A1 - D4', 'status' => 'aktif'],
            ['kode' => 'GDG-LAS-01', 'nama' => 'Ruang Penyimpanan Bahan Las', 'desk' => 'Penyimpanan elektroda, pelat baja, dan bahan fabrikasi', 'ket' => 'Workshop Teknik Las', 'status' => 'aktif'],
            ['kode' => 'GDG-ELK-01', 'nama' => 'Rak Komponen Listrik & Otomasi', 'desk' => 'Lemari komponen kabel, MCB, PLC, dan panel instrumen', 'ket' => 'Gedung Listrik Lt. 1', 'status' => 'aktif'],
            ['kode' => 'GDG-BSN-01', 'nama' => 'Gudang Tekstil & Tata Busana', 'desk' => 'Penyimpanan rol kain, benang, dan perlengkapan menjahit', 'ket' => 'Gedung Fashion Lt. 2', 'status' => 'aktif'],
        ] as $loc)
            <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs font-semibold text-brand-700">{{ $loc['kode'] }}</span>
                        <x-status-badge :status="$loc['status']" />
                    </div>
                    <h3 class="mt-2 text-base font-bold text-slate-900">{{ $loc['nama'] }}</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $loc['desk'] }}</p>
                </div>
                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                    <span class="text-slate-500">Area: <strong class="text-slate-700">{{ $loc['ket'] }}</strong></span>
                    <button type="button" data-modal-open="modal-lokasi" class="font-semibold text-brand-600 hover:underline">Ubah</button>
                </div>
            </div>
        @endforeach
    </div>
</div>

<x-modal id="modal-lokasi" title="Formulir Lokasi Gudang">
    <form class="space-y-4">
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-700">Kode Lokasi *</label><input type="text" placeholder="GDG-OTM-01" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-700">Status</label><select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"><option>Aktif</option><option>Nonaktif</option></select></div>
        </div>
        <div><label class="block text-xs font-semibold text-slate-700">Nama Lokasi *</label><input type="text" placeholder="Gudang / Ruangan / Rak" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div><label class="block text-xs font-semibold text-slate-700">Deskripsi</label><textarea rows="2" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div><label class="block text-xs font-semibold text-slate-700">Keterangan</label><input type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-lokasi" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
            <button type="button" data-demo-action="Lokasi gudang berhasil disimpan (simulasi UI)." data-close-modal="modal-lokasi" class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
