@extends('layouts.app')

@section('title', 'Kegiatan Pelatihan & Bahan')
@section('page-title', 'Kegiatan & Bahan')

@section('content')
<div class="space-y-6">
    <x-page-header title="Kebutuhan Bahan Kegiatan Pelatihan" description="Perencanaan kebutuhan bahan per kegiatan. Pencatatan kebutuhan tidak mengurangi stok fisik gudang.">
        <x-slot:actions>
            <a href="{{ route('training-materials.card-activity') }}"
               class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Kartu Bahan per Kegiatan
            </a>
            <a href="{{ route('training-materials.card-item') }}"
               class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Kartu Bahan per Barang
            </a>
            <button type="button" data-modal-open="modal-kebutuhan-bahan"
                    class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                + Tambah Kebutuhan Bahan
            </button>
        </x-slot:actions>
    </x-page-header>

    <x-alert type="info" title="Aturan Perhitungan Bahan Pelatihan">
        <strong>Sisa kebutuhan = Jumlah kebutuhan kegiatan &minus; Jumlah aktual yang telah diambil untuk kegiatan.</strong> Pencatatan kebutuhan di modul ini tidak memotong stok fisik gudang.
    </x-alert>

    <!-- Pilih Kegiatan & Daftar Bahan -->
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Daftar Bahan — PLT-2026-014 (Las SMAW 3G Angkatan II)</h3>
                <p class="text-xs text-slate-500">Kejuruan Teknik Las &bull; Penanggung Jawab: Andi Pratama, S.T.</p>
            </div>
            <div class="flex items-center gap-2">
                <select class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700">
                    <option>PLT-2026-014 — Las SMAW 3G Angkatan II</option>
                    <option>PLT-2026-015 — Instalasi Listrik Bangunan</option>
                    <option>PLT-2026-011 — Tata Busana Menjahit Dasar</option>
                </select>
                <button type="button" data-print-page class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 print:hidden">Cetak Daftar Bahan</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Barang</th>
                        <th class="px-5 py-3">Kebutuhan</th>
                        <th class="px-5 py-3">Sudah Diambil</th>
                        <th class="px-5 py-3">Sisa Kebutuhan</th>
                        <th class="px-5 py-3">Keterangan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['kode' => 'BRG-LAS-001', 'nama' => 'Elektroda Las E6013 2.6mm', 'satuan' => 'kg', 'butuh' => 100, 'ambil' => 70, 'ket' => 'Praktik posisi 3G'],
                        ['kode' => 'BRG-LAS-002', 'nama' => 'Pelat Baja Mild Steel 6mm', 'satuan' => 'lembar', 'butuh' => 80, 'ambil' => 60, 'ket' => 'Material uji kompetensi'],
                        ['kode' => 'BRG-LAS-007', 'nama' => 'Batu Gerinda Potong 4 Inch', 'satuan' => 'buah', 'butuh' => 50, 'ambil' => 50, 'ket' => 'Terpenuhi penuh'],
                    ] as $row)
                        @php $sisa = $row['butuh'] - $row['ambil']; @endphp
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-3.5">
                                <span class="block font-mono text-[11px] font-semibold text-brand-700">{{ $row['kode'] }}</span>
                                <span class="font-semibold text-slate-900">{{ $row['nama'] }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-semibold">{{ $row['butuh'] }} {{ $row['satuan'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-emerald-700 font-semibold">{{ $row['ambil'] }} {{ $row['satuan'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="rounded-lg px-2 py-0.5 text-xs font-bold {{ $sisa > 0 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                    {{ $sisa }} {{ $row['satuan'] }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">{{ $row['ket'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-1.5">
                                <a href="{{ route('training-materials.card-item', ['code' => $row['kode']]) }}" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100">Kartu Barang</a>
                                <button type="button" data-modal-open="modal-kebutuhan-bahan" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-medium text-slate-700">Ubah</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="modal-kebutuhan-bahan" title="Input Kebutuhan Bahan Kegiatan">
    <form class="space-y-4">
        <div><label class="block text-xs font-semibold text-slate-700">Kegiatan Pelatihan *</label><select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"><option>PLT-2026-014 — Las SMAW 3G Angkatan II</option><option>PLT-2026-015 — Instalasi Listrik Bangunan</option></select></div>
        <div><label class="block text-xs font-semibold text-slate-700">Barang *</label><select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"><option>BRG-LAS-001 — Elektroda Las E6013 2.6mm (kg)</option><option>BRG-LAS-002 — Pelat Baja Mild Steel 6mm (lembar)</option></select></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-700">Jumlah Kebutuhan *</label><input type="number" min="1" value="100" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-700">Tanggal Pencatatan</label><input type="date" value="2026-12-07" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-semibold text-slate-700">Keterangan</label><input type="text" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-kebutuhan-bahan" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
            <button type="button" data-demo-action="Kebutuhan bahan kegiatan berhasil dicatat (stok gudang tidak berkurang)." data-close-modal="modal-kebutuhan-bahan" class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
