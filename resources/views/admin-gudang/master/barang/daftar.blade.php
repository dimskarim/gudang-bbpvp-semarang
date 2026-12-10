@extends('layouts.app')

@section('title', 'Daftar Barang')
@section('page-title', 'Data Master / Daftar Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Daftar Barang" description="Kelola master barang beserta spesifikasi, kategori, dan satuan hitung.">
        <x-slot:actions>
            <button type="button"
                    data-modal-create="{{ json_encode(['modalId' => 'modal-form-barang', 'formId' => 'form-barang', 'action' => route('master.items.store')]) }}"
                    class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Barang</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu: Filter + Tabel + Pagination -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="items-table-body">
            <input id="filter-item-search" data-filter-search type="text" placeholder="Cari nama barang atau spesifikasi..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-item-kat" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->nama }}">{{ $cat->nama }}</option>
                    @endforeach
                </select>
                <select id="filter-item-status" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Barang</th>
                        <th class="px-5 py-3">Spesifikasi</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Satuan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="items-table-body" class="divide-y divide-slate-100">
                    @foreach($items as $item)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('stocks.card', ['code' => $item->kode]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $item->nama }}</a>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $item->spek ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $item->category?->nama ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $item->unit?->simbol ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$item->status" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-3">
                                <button type="button"
                                        data-modal-edit="{{ json_encode([
                                            'modalId' => 'modal-form-barang',
                                            'formId' => 'form-barang',
                                            'action' => route('master.items.update', $item),
                                            'fields' => [
                                                'kode' => $item->kode,
                                                'status' => $item->status,
                                                'nama' => $item->nama,
                                                'category_id' => $item->category_id,
                                                'unit_id' => $item->unit_id,
                                                'lokasi_nama' => $item->location?->nama,
                                                'spek' => $item->spek,
                                            ]
                                        ]) }}"
                                        class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
                                <form method="POST" action="{{ route('master.items.toggle', $item) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-medium {{ $item->status === 'aktif' ? 'text-rose-600' : 'text-emerald-700' }} hover:underline">
                                        {{ $item->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="7" class="px-5 py-8 text-center text-sm text-slate-400">Barang tidak ditemukan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="min(20, $items->count())" :total="$items->count()" />
    </div>
</div>

<x-modal id="modal-form-barang" title="Formulir Data Barang" maxWidth="max-w-xl">
    <form id="form-barang" method="POST" action="{{ route('master.items.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Kode Barang *</label><input name="kode" type="text" required placeholder="BRG-ATK-035" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Status *</label><select name="status" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Barang *</label><input name="nama" type="text" required placeholder="Nama lengkap barang" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div><label class="block text-xs font-medium text-slate-700">Kategori *</label><select name="category_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->nama }}</option>@endforeach</select></div>
            <div><label class="block text-xs font-medium text-slate-700">Satuan *</label><select name="unit_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">@foreach($units as $u)<option value="{{ $u->id }}">{{ $u->simbol }} ({{ $u->nama }})</option>@endforeach</select></div>
            <div>
                <label class="block text-xs font-medium text-slate-700">Lokasi Default</label>
                <input name="lokasi_nama" type="text" list="lokasi-list-barang" placeholder="Opsional, misal: Gudang Utama" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <datalist id="lokasi-list-barang">@foreach($locations as $loc)<option value="{{ $loc->nama }}">@endforeach</datalist>
            </div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Spesifikasi / Merk</label><textarea name="spek" rows="2" placeholder="Ukuran, merek, atau ciri khusus barang" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-form-barang" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
