@extends('layouts.app')

@section('title', 'Penyedia / Supplier')
@section('page-title', 'Data Master / Penyedia')

@section('content')
<div class="space-y-6">
    <x-page-header title="Data Penyedia" description="Daftar rekanan penyedia barang gudang.">
        <x-slot:actions>
            <button type="button"
                    data-modal-create="{{ json_encode(['modalId' => 'modal-penyedia', 'formId' => 'form-penyedia', 'action' => route('master.suppliers.store')]) }}"
                    class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Penyedia</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="border-b border-slate-100 p-4" data-filter-container="suppliers-table-body">
            <input data-filter-search type="text" placeholder="Cari nama penyedia, kota, atau kontak..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Penyedia</th>
                        <th class="px-5 py-3">Kontak</th>
                        <th class="px-5 py-3">Telepon / Email</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="suppliers-table-body" class="divide-y divide-slate-100">
                    @foreach($suppliers as $sup)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-slate-900">{{ $sup->nama }}</p>
                                <p class="text-xs text-slate-400">{{ $sup->ket ?? $sup->alamat }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-700">{{ $sup->kontak ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                <span class="block">{{ $sup->telp ?? '-' }}</span>
                                <span class="block text-xs text-slate-400">{{ $sup->email ?? '-' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button type="button"
                                            data-modal-edit="{{ json_encode(['modalId' => 'modal-penyedia', 'formId' => 'form-penyedia', 'action' => route('master.suppliers.update', $sup), 'fields' => ['kode' => $sup->kode, 'kontak' => $sup->kontak, 'nama' => $sup->nama, 'telp' => $sup->telp, 'email' => $sup->email, 'alamat' => $sup->alamat, 'ket' => $sup->ket]]) }}"
                                            class="tbl-btn tbl-btn-primary">Ubah</button>
                                    <form method="POST" action="{{ route('master.suppliers.destroy', $sup) }}" class="inline" onsubmit="return confirm('Hapus penyedia {{ $sup->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tbl-btn tbl-btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-400">Penyedia tidak ditemukan.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="min(20, $suppliers->count())" :total="$suppliers->count()" />
    </div>
</div>

<x-modal id="modal-penyedia" title="Formulir Data Penyedia" maxWidth="max-w-xl">
    <form id="form-penyedia" method="POST" action="{{ route('master.suppliers.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" value="POST">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Kode Penyedia *</label><input name="kode" type="text" required placeholder="SUP-002" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Nama Kontak</label><input name="kontak" type="text" placeholder="Nama PIC penyedia" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Nama Penyedia *</label><input name="nama" type="text" required placeholder="PT / CV Penyedia" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-medium text-slate-700">Nomor Telepon</label><input name="telp" type="text" placeholder="024-xxxxxxx" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Email</label><input name="email" type="email" placeholder="email@penyedia.id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Alamat</label><textarea name="alamat" rows="2" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div><label class="block text-xs font-medium text-slate-700">Keterangan</label><input name="ket" type="text" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-penyedia" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
