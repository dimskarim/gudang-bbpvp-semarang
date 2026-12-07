@extends('layouts.app')

@section('title', 'Penerimaan Barang')
@section('page-title', 'Penerimaan Barang')

@section('content')
<div class="space-y-6">
    <x-page-header title="Transaksi Penerimaan Barang" description="Catat barang masuk dari penyedia. Stok gudang bertambah setelah transaksi berstatus Diposting.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-import-penerimaan"
                    class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                Import Excel
            </button>
            <a href="{{ route('receipts.create') }}"
               class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                + Buat Penerimaan
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- Filter -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <input type="text" placeholder="Cari nomor penerimaan / no. SP..." class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:border-brand-500 focus:outline-none">
            <select class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700">
                <option value="">Semua Penyedia</option>
                <option>CV Sumber Teknik Jaya</option>
                <option>PT Baja Pratama Mandiri</option>
                <option>PT Kabel Nusantara</option>
            </select>
            <select class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700">
                <option value="">Semua Status</option>
                <option>Draft</option>
                <option>Diposting</option>
            </select>
            <input type="date" class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-700">
        </div>
    </div>

    <!-- Tabel Penerimaan -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Nomor &amp; Tanggal</th>
                        <th class="px-5 py-3">Penyedia &amp; No. Surat Pesanan</th>
                        <th class="px-5 py-3">Lokasi Gudang</th>
                        <th class="px-5 py-3">Item</th>
                        <th class="px-5 py-3">Kelengkapan Dokumen</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['no' => 'RCV-2026-0024', 'tgl' => '07 Des 2026', 'sup' => 'CV Sumber Teknik Jaya', 'sp' => 'SP-088/BBPVP/XII/2026', 'lok' => 'Gudang Utama BBPVP', 'items' => '3 jenis (120 unit)', 'doc' => '75%', 'status' => 'diposting'],
                        ['no' => 'RCV-2026-0023', 'tgl' => '06 Des 2026', 'sup' => 'PT Kabel Nusantara', 'sp' => 'SP-087/BBPVP/XII/2026', 'lok' => 'Rak Komponen Listrik', 'items' => '4 jenis (250 unit)', 'doc' => '50%', 'status' => 'draft'],
                        ['no' => 'RCV-2026-0022', 'tgl' => '04 Des 2026', 'sup' => 'PT Baja Pratama Mandiri', 'sp' => 'SP-084/BBPVP/XI/2026', 'lok' => 'Ruang Bahan Las', 'items' => '2 jenis (180 unit)', 'doc' => '100%', 'status' => 'diposting'],
                    ] as $r)
                        <tr class="hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="block font-mono text-xs font-bold text-slate-900">{{ $r['no'] }}</span>
                                <span class="block text-xs text-slate-400">{{ $r['tgl'] }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $r['sup'] }}</p>
                                <p class="text-xs text-slate-500">Ref: {{ $r['sp'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $r['lok'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-700">{{ $r['items'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">{{ $r['doc'] }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$r['status']" /></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <a href="{{ route('receipts.show', ['code' => $r['no']]) }}"
                                   class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="3" :total="24" />
    </div>
</div>

<x-modal id="modal-import-penerimaan" title="Import Penerimaan Barang (Excel)">
    <div class="space-y-4">
        <p class="text-xs text-slate-600">Unggah file <code>.xlsx</code> untuk membuat draft transaksi penerimaan secara massal.</p>
        <input type="file" accept=".xlsx,.xls" class="block w-full rounded-xl border border-slate-200 p-2 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-700">
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-import-penerimaan" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
            <button type="button" data-demo-action="Draft penerimaan dari Excel berhasil diimpor (simulasi UI)." data-close-modal="modal-import-penerimaan" class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white">Proses Import</button>
        </div>
    </div>
</x-modal>
@endsection
