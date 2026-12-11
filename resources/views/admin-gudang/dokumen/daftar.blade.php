@extends('layouts.app')

@section('title', 'Kelengkapan Dokumen')
@section('page-title', 'Kelengkapan Dokumen')

@section('content')
<div class="space-y-6">
    <x-page-header title="Kelengkapan Berkas (Ceklis 8 Berkas per SP)" description="Pantau kelengkapan 8 berkas wajib per Nomor Surat Pesanan (SP) dari penerimaan hingga pengambilan.">
        <x-slot:actions>
            <button type="button"
                    data-modal-create="{{ json_encode(['modalId' => 'modal-upload-dokumen', 'formId' => 'form-upload-dokumen', 'action' => route('documents.upload'), 'fields' => ['nomor_sp' => $selectedSp]]) }}"
                    class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" /></svg>
                <span>Upload Dokumen</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    @if($spSummaries->isNotEmpty())
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($spSummaries as $spSum)
                @php $isSelected = $selectedSp === $spSum['nomor_sp']; @endphp
                <a href="{{ $isSelected ? route('documents.index') : route('documents.index', ['sp' => $spSum['nomor_sp']]) }}"
                   class="block rounded-xl border p-4 transition {{ $isSelected ? 'border-brand-500 bg-brand-50/40 ring-1 ring-brand-500/20' : 'border-slate-200/80 bg-white hover:border-brand-300' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold tabular-nums text-brand-700">{{ $spSum['nomor_sp'] }}</p>
                            <p class="mt-0.5 truncate text-sm font-semibold text-slate-900">{{ $spSum['pekerjaan'] }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $spSum['supplier'] }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold tabular-nums {{ $spSum['done'] === $spSum['total'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $spSum['done'] }}/{{ $spSum['total'] }}
                        </span>
                    </div>
                    <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full {{ $spSum['done'] === $spSum['total'] ? 'bg-emerald-500' : 'bg-brand-500' }}" style="width: {{ $spSum['percent'] }}%"></div>
                    </div>
                    <p class="mt-1.5 text-xs text-slate-400">{{ $isSelected ? 'Klik untuk tampilkan semua SP' : 'Klik untuk filter berkas SP ini' }}</p>
                </a>
            @endforeach
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="documents-table-body">
            <input id="filter-doc-search" data-filter-search type="text" placeholder="Cari transaksi atau nama dokumen..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-doc-proses" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Proses</option>
                    <option value="Penerimaan">Barang Masuk</option>
                    <option value="Permintaan">Permintaan Barang</option>
                    <option value="Pengambilan">Pengambilan Barang</option>
                </select>
                <select id="filter-doc-status" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Status</option>
                    <option value="Belum Tersedia">Belum Tersedia</option>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Tidak Wajib">Tidak Wajib</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Daftar Berkas</th>
                        <th class="px-5 py-3">Kegiatan / Proses</th>
                        <th class="px-5 py-3">Ceklis</th>
                        <th class="px-5 py-3">Keterangan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="documents-table-body" class="divide-y divide-slate-100">
                    @foreach($documents as $d)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-900">{{ $d->doc_type }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="block text-slate-700">{{ $d->title }}</span>
                                <span class="block text-xs text-slate-400">{{ $d->nomor_sp ? 'SP: ' . $d->nomor_sp . ' | ' : '' }}{{ $d->process_label }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-badge :status="$d->status" /></td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">
                                @if($d->file_name)
                                    {{ $d->file_name }} ({{ $d->uploaded_by }}, {{ optional($d->uploaded_at)->format('d M Y') ?? '-' }})
                                @else
                                    -
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                @if($d->file_path)
                                    <a href="{{ route('documents.download', $d) }}" class="tbl-btn tbl-btn-neutral">Unduh</a>
                                    <form method="POST" action="{{ route('documents.destroy-file', $d) }}" class="inline" onsubmit="return confirm('Hapus file berkas {{ $d->doc_type }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tbl-btn tbl-btn-danger">Hapus</button>
                                    </form>
                                @endif
                                @if($d->status !== 'tidak_wajib')
                                    <button type="button"
                                            data-modal-edit="{{ json_encode(['modalId' => 'modal-upload-dokumen', 'formId' => 'form-upload-dokumen', 'action' => route('documents.upload'), 'method' => 'POST', 'fields' => ['document_id' => $d->id, 'nomor_sp' => $d->nomor_sp, 'title' => $d->title, 'doc_type' => $d->doc_type, 'notes' => $d->notes]]) }}"
                                            class="tbl-btn tbl-btn-primary">{{ $d->file_name ? 'Ganti' : 'Upload' }}</button>
                                @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada berkas yang sesuai filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="1" :to="min(20, $documents->count())" :total="$documents->count()" />
    </div>
</div>

<x-modal id="modal-upload-dokumen" title="Upload / Ganti Dokumen">
    <form id="form-upload-dokumen" method="POST" action="{{ route('documents.upload') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <input type="hidden" name="document_id" value="">
        <div>
            <label class="block text-xs font-medium text-slate-700">Nomor SP / Paket Pengadaan</label>
            <select name="nomor_sp" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">Umum / Tanpa Nomor SP</option>
                @foreach($spSummaries as $spSum)
                    <option value="{{ $spSum['nomor_sp'] }}">{{ $spSum['nomor_sp'] }} - {{ $spSum['pekerjaan'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Untuk Transaksi *</label><select name="title" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>Barang Masuk - CV. Setia</option><option>Pengambilan - Pengadaan ATK LSP</option><option>Permintaan - Pengadaan ATK LSP</option></select></div>
            <div><label class="block text-xs font-medium text-slate-700">Jenis Dokumen *</label><select name="doc_type" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option>BAHP Gudang</option><option>Surat Pesanan</option><option>Faktur Pengiriman</option><option>Dokumentasi pengiriman</option><option>Permohonan pengambilan (Bagian/Kejuruan)</option><option>Berita Acara Pengambilan</option><option>Dokumentasi pengambilan</option><option>Daftar Bahan</option></select></div>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-700">Pilih File (PDF, JPG, JPEG, PNG, XLSX) *</label>
            <input name="file" type="file" required accept=".pdf,.jpg,.jpeg,.png,.xlsx,.xls" class="mt-1.5 block w-full rounded-lg border border-slate-200 p-2 text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-brand-700">
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Catatan</label><input name="notes" type="text" placeholder="Opsional" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-upload-dokumen" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection
