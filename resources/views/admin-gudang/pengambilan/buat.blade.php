@extends('layouts.app')

@section('title', 'Catat Pengambilan Barang')
@section('page-title', 'Pengambilan Barang / Catat Baru')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <x-page-header title="Catat Pengambilan Barang" description="Pilih permintaan asal lalu isi jumlah yang diserahkan. Jumlah tidak boleh melebihi sisa permintaan atau stok tersedia.">
        <x-slot:actions>
            <a href="{{ route('issues.index') }}" class="btn btn-secondary">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <form method="POST" action="{{ route('issues.store') }}" enctype="multipart/form-data" class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        @csrf
        <div class="p-6 space-y-4">
            <h3 class="text-sm font-semibold text-slate-900">Informasi Pengambilan</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600">Nomor Pengambilan / BA</label>
                    <input type="text" value="{{ $nextCode }}" readonly class="mt-1.5 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm tabular-nums text-slate-600">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Tanggal Pengambilan *</label>
                    <input name="issue_date" type="date" required value="{{ date('Y-m-d') }}" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Berdasarkan Permintaan *</label>
                    <select name="material_request_id"
                            data-navigate-base="{{ route('issues.create') }}"
                            data-navigate-param="request"
                            class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium">
                        @foreach($openRequests as $req)
                            <option value="{{ $req->id }}" data-navigate-value="{{ $req->code }}" @selected($selectedRequest && $selectedRequest->id === $req->id)>
                                {{ $req->code }} - {{ $req->activity?->nama ?? $req->keperluan }} ({{ $req->status }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Lokasi Gudang Pengeluaran *</label>
                    <input type="text" name="lokasi_nama" list="lokasi-list-issue" required
                        value="{{ old('lokasi_nama', $locations->first()?->nama ?? 'Gudang Utama BBPVP') }}"
                        placeholder="Ketik nama lokasi gudang"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    <datalist id="lokasi-list-issue">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->nama }}">
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">PIHAK KEDUA (Petugas Gudang / PPK) *</label>
                    <select name="pihak_kedua_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach($warehouseStaff as $ws)
                            <option value="{{ $ws->id }}">{{ $ws->nama }} ({{ $ws->jabatan }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">PIHAK PERTAMA (Penerima / Kajur / Instruktur) *</label>
                    <select name="pihak_pertama_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach($kajurs as $k)
                            <option value="{{ $k->id }}" @selected($selectedRequest && $selectedRequest->requester_name === $k->nama)>{{ $k->nama }} ({{ $k->unit }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-100 p-6 space-y-4">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-sm font-semibold text-slate-900">Barang yang Dikeluarkan</h3>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="issue-fill-max-all" class="btn btn-soft btn-sm">Isi Maksimal Semua (Ambil Paket)</button>
                    <button type="button" id="issue-clear-all" class="btn btn-secondary btn-sm">Kosongkan Semua (0)</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-16 px-4 py-2.5">Nomor</th>
                            <th class="px-4 py-2.5">Barang</th>
                            <th class="px-4 py-2.5">Diminta</th>
                            <th class="px-4 py-2.5">Sudah Diambil</th>
                            <th class="px-4 py-2.5">Sisa</th>
                            <th class="px-4 py-2.5">Stok Gudang</th>
                            <th class="px-4 py-2.5 w-36">Ambil Saat Ini *</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($selectedRequest?->items ?? [] as $idx => $ri)
                            @php
                                $sisa = $ri->remainingQty();
                                $stok = (int) ($stocks[$ri->item_id] ?? 0);
                                $defaultTake = min($sisa, $stok);
                            @endphp
                            <tr>
                                <td class="px-4 py-3.5 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-slate-900">{{ $ri->item->nama }} ({{ $ri->item->unit?->simbol }})</p>
                                    <p class="text-xs text-slate-400">{{ $ri->item->spek }}</p>
                                    <input type="hidden" name="items[{{ $idx }}][request_item_id]" value="{{ $ri->id }}">
                                    <input type="hidden" name="items[{{ $idx }}][item_id]" value="{{ $ri->item_id }}">
                                </td>
                                <td class="px-4 py-3.5 tabular-nums">{{ $ri->requested_qty }}</td>
                                <td class="px-4 py-3.5 tabular-nums text-slate-500">{{ $ri->fulfilled_qty }}</td>
                                <td class="px-4 py-3.5 tabular-nums font-semibold text-amber-700">{{ $sisa }}</td>
                                <td class="px-4 py-3.5 tabular-nums font-medium {{ $stok >= $sisa ? 'text-emerald-700' : 'text-rose-600' }}">{{ $stok }}</td>
                                <td class="px-4 py-3.5">
                                    <input data-issue-qty name="items[{{ $idx }}][qty]" type="number" min="0" max="{{ min($sisa, $stok) }}" value="{{ $defaultTake }}"
                                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-semibold tabular-nums text-slate-900 focus:border-brand-500 focus:outline-none">
                                    <span class="mt-1 block text-xs text-slate-400">Maks. {{ min($sisa, $stok) }} {{ $ri->item->unit?->simbol }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-slate-400">Pilih permintaan yang memiliki barang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="border-t border-slate-100 px-6 py-4">
            <details class="group">
                <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium text-slate-700 hover:text-slate-900">
                    <span>Dokumentasi &amp; Catatan Pengambilan (Opsional)</span>
                    <span class="text-xs text-slate-400 group-open:hidden">Klik untuk membuka</span>
                    <span class="hidden text-xs text-slate-400 group-open:inline">Tutup</span>
                </summary>
                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-medium text-slate-600">Foto / Dokumentasi Penyerahan</label>
                        <input name="photo" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1.5 block w-full rounded-lg border border-slate-200 p-2 text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600">Catatan</label>
                        <input name="notes" type="text" placeholder="Keterangan pengambilan" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    </div>
                </div>
            </details>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-slate-100 bg-slate-50/60 px-6 py-4">
            <a href="{{ route('issues.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                <span>Simpan &amp; Posting</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        document.getElementById('issue-fill-max-all')?.addEventListener('click', () => {
            document.querySelectorAll('input[data-issue-qty]').forEach((inp) => {
                inp.value = inp.getAttribute('max') || '0';
            });
        });
        document.getElementById('issue-clear-all')?.addEventListener('click', () => {
            document.querySelectorAll('input[data-issue-qty]').forEach((inp) => {
                inp.value = '0';
            });
        });
    })();
</script>
@endpush
