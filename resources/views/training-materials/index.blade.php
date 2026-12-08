@extends('layouts.app')

@section('title', 'Rencana Bahan Pelatihan')
@section('page-title', 'Rencana Bahan Pelatihan')

@section('content')
<div class="space-y-6">
    <x-page-header title="Rencana Bahan Pelatihan" description="Catat kebutuhan bahan per kegiatan (Form 1) dan sisa bahan selesai kegiatan (Form 4).">
        <x-slot:actions>
            <button type="button" data-print-page class="btn btn-secondary print:hidden">Cetak Form 1</button>
            <button type="button" data-modal-open="modal-sisa-bahan" class="btn btn-secondary print:hidden">Catat Sisa (Form 4)</button>
            <button type="button" data-modal-open="modal-kebutuhan-bahan" class="btn btn-primary print:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Bahan</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu: Pilih Kegiatan, Cari, Tabel -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between print:hidden" data-filter-container="materials-table-body">
            <div class="flex flex-wrap items-center gap-2.5">
                <select id="select-pelatihan" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700">
                    @foreach($activities as $act)
                        <option value="{{ $act['kode'] }}">{{ $act['nama'] }}</option>
                    @endforeach
                </select>
                <input data-filter-search type="text" placeholder="Cari nama barang..."
                       class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:w-56">
            </div>

            <a id="link-kartu-kegiatan" href="{{ route('training-materials.card-activity', ['code' => 'KEG-LSP-2026']) }}"
               class="text-xs font-medium text-brand-600 hover:underline">
                Lihat Kartu Bahan Kegiatan
            </a>
        </div>

        <div class="border-b border-slate-100 bg-slate-50/40 px-5 py-3 text-xs text-slate-500">
            <span id="info-pelatihan">Bagian LSP | Unit Kerja: BBPVP Semarang | Penanggung Jawab: Nur Tri Anggraini, S.Pd.</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Barang</th>
                        <th class="px-5 py-3">Spesifikasi</th>
                        <th class="px-5 py-3 text-right">Jumlah</th>
                        <th class="px-5 py-3">Satuan</th>
                        <th class="px-5 py-3">Sisa Kebutuhan</th>
                        <th class="px-5 py-3">Ket</th>
                        <th class="px-5 py-3 text-right print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody id="materials-table-body" class="divide-y divide-slate-100">
                    @foreach($items as $row)
                        @php $sisa = 0; @endphp
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('training-materials.card-item', ['code' => $row['kode']]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $row['nama'] }}</a>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $row['spek'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-slate-700">{{ $row['jumlah'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $row['satuan'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="font-semibold tabular-nums text-emerald-700">
                                    {{ $sisa }} {{ $row['satuan'] }}
                                </span>
                                <span class="block text-xs text-slate-400">{{ $row['jumlah'] }} {{ $row['satuan'] }} sudah diambil</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-400">-</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-3 print:hidden">
                                <a href="{{ route('training-materials.card-item', ['code' => $row['kode']]) }}" class="text-xs font-medium text-slate-500 hover:text-slate-900">Pemakaian</a>
                                <button type="button" data-modal-open="modal-kebutuhan-bahan" class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="8" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada barang yang cocok.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="min(20, count($items))" :total="count($items)" />
    </div>
</div>

<x-modal id="modal-kebutuhan-bahan" title="Tambah / Ubah Rencana Bahan">
    <form class="space-y-4">
        <div>
            <label class="block text-xs font-medium text-slate-700">Kegiatan Pelatihan *</label>
            <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach($activities as $act)
                    <option>{{ $act['nama'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-700">Barang *</label>
            <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach($items as $it)
                    <option>{{ $it['nama'] }} ({{ $it['spek'] }}, {{ $it['satuan'] }})</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Jumlah Dibutuhkan *</label><input type="number" min="1" value="100" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Tanggal Dicatat</label><input type="date" value="2026-12-07" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Keterangan (Opsional)</label><input type="text" placeholder="Contoh: Untuk praktik minggu 1-3" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-kebutuhan-bahan" class="btn btn-secondary">Batal</button>
            <button type="button" data-demo-action="Rencana kebutuhan bahan disimpan (stok gudang tidak berkurang)." data-close-modal="modal-kebutuhan-bahan" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>

<x-modal id="modal-sisa-bahan" title="Laporan Sisa Bahan Pelatihan (Form 4)" maxWidth="max-w-lg">
    <form class="space-y-4">
        <p class="text-xs text-slate-500">Catat sisa fisik bahan setelah pelatihan berakhir beserta kondisi barangnya untuk laporan Operator BMN.</p>
        <div>
            <label class="block text-xs font-medium text-slate-700">Kegiatan Pelatihan *</label>
            <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach($activities as $act)
                    <option>{{ $act['nama'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-700">Barang *</label>
            <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach($items as $it)
                    <option>{{ $it['nama'] }} ({{ $it['spek'] }}, {{ $it['satuan'] }})</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Kondisi Baik</label><input type="number" min="0" value="0" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm tabular-nums"></div>
            <div><label class="block text-xs font-medium text-slate-700">Kondisi Rusak</label><input type="number" min="0" value="0" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm tabular-nums"></div>
            <div><label class="block text-xs font-medium text-slate-700">Kondisi Usang</label><input type="number" min="0" value="0" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm tabular-nums"></div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Kajur / Instruktur</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Dwi Nugroho Susanto, S.T.</option><option>Nur Tri Anggraini, S.Pd.</option></select></div>
            <div><label class="block text-xs font-medium text-slate-700">Operator BMN</label><select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Debi Hartanti, S.Pd.</option></select></div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-sisa-bahan" class="btn btn-secondary">Batal</button>
            <button type="button" data-demo-action="Laporan sisa bahan (Form 4) berhasil dicatat (simulasi UI)." data-close-modal="modal-sisa-bahan" class="btn btn-primary">Simpan Sisa Bahan</button>
        </div>
    </form>
</x-modal>
@endsection

@push('scripts')
<script>
    const pelatihanSelect = document.getElementById('select-pelatihan');
    const infoPelatihan = document.getElementById('info-pelatihan');
    const linkKartu = document.getElementById('link-kartu-kegiatan');
    const baseKartuUrl = @json(route('training-materials.card-activity', ['code' => '__CODE__']));

    const pelatihanMeta = {
        @foreach($activities as $act)
            @json($act['kode']): @json($act['kejuruan'] . ' | Unit Kerja: ' . $act['lokasi'] . ' | Kajur/PJ: ' . $act['pj']),
        @endforeach
    };

    pelatihanSelect?.addEventListener('change', () => {
        const code = pelatihanSelect.value;
        if (infoPelatihan && pelatihanMeta[code]) {
            infoPelatihan.textContent = pelatihanMeta[code];
        }
        if (linkKartu) {
            linkKartu.href = baseKartuUrl.replace('__CODE__', code);
        }
    });
</script>
@endpush
