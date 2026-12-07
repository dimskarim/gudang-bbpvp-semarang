@extends('layouts.app')

@section('title', 'Master Data Penyedia')
@section('page-title', 'Master Data / Penyedia')

@section('content')
<div class="space-y-6">
    <x-page-header title="Data Penyedia" description="Daftar rekanan atau penyedia barang yang menyuplai kebutuhan gudang.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-penyedia"
                    class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                + Tambah Penyedia
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Nama Penyedia &amp; Alamat</th>
                        <th class="px-5 py-3">Kontak Person</th>
                        <th class="px-5 py-3">Telepon / Email</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['kode' => 'SUP-001', 'nama' => 'CV Sumber Teknik Jaya', 'alamat' => 'Jl. Majapahit No. 142, Semarang', 'kontak' => 'Hendra Wijaya', 'telp' => '024-6712345', 'email' => 'sales@sumberteknik.co.id'],
                        ['kode' => 'SUP-002', 'nama' => 'PT Baja Pratama Mandiri', 'alamat' => 'Kawasan Industri Terboyo Blok C4, Semarang', 'kontak' => 'Dian Kusuma', 'telp' => '024-6589012', 'email' => 'order@bajapratama.id'],
                        ['kode' => 'SUP-003', 'nama' => 'PT Kabel Nusantara', 'alamat' => 'Jl. Pemuda No. 88, Semarang', 'kontak' => 'Arif Nugroho', 'telp' => '024-3541122', 'email' => 'cs@kabelnusantara.co.id'],
                    ] as $sup)
                        <tr class="hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-semibold text-brand-700">{{ $sup['kode'] }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $sup['nama'] }}</p>
                                <p class="text-xs text-slate-500">{{ $sup['alamat'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-700">{{ $sup['kontak'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-600">
                                <span class="block">{{ $sup['telp'] }}</span>
                                <span class="block text-slate-400">{{ $sup['email'] }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button" data-modal-open="modal-penyedia" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-700 hover:border-brand-300">Ubah</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="3" :total="18" />
    </div>
</div>

<x-modal id="modal-penyedia" title="Formulir Data Penyedia" maxWidth="max-w-xl">
    <form class="space-y-4">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-semibold text-slate-700">Kode Penyedia *</label><input type="text" placeholder="SUP-004" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-700">Nama Kontak</label><input type="text" placeholder="Nama PIC penyedia" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-semibold text-slate-700">Nama Penyedia *</label><input type="text" placeholder="PT / CV Penyedia" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="block text-xs font-semibold text-slate-700">Nomor Telepon</label><input type="text" placeholder="024-xxxxxxx" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-700">Email</label><input type="email" placeholder="email@penyedia.id" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-semibold text-slate-700">Alamat</label><textarea rows="2" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div><label class="block text-xs font-semibold text-slate-700">Keterangan</label><input type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-penyedia" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
            <button type="button" data-demo-action="Data penyedia berhasil disimpan (simulasi UI)." data-close-modal="modal-penyedia" class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
