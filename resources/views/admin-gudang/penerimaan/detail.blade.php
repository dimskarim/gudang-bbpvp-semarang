@extends('layouts.app')

@section('title', 'Detail Barang Masuk ' . $receipt->code)
@section('page-title', 'Barang Masuk / ' . $receipt->code)

@section('content')
<div class="space-y-6">
    <x-page-header title="Detail Barang Masuk - {{ $receipt->code }}" description="Rincian penerimaan barang dan status kelengkapan dokumen.">
        <x-slot:actions>
            <a href="{{ route('receipts.index') }}" class="btn btn-secondary print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
            <button type="button" data-print-page class="btn btn-secondary print:hidden">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" /></svg>
                <span>Cetak Bukti</span>
            </button>
            @if($receipt->status === 'draft')
                <form method="POST" action="{{ route('receipts.post', ['code' => $receipt->code]) }}" class="inline print:hidden">
                    @csrf
                    <button type="submit" class="btn btn-primary">Posting &amp; Masuk Stok</button>
                </form>
                <form method="POST" action="{{ route('receipts.destroy', ['code' => $receipt->code]) }}" class="inline print:hidden" onsubmit="return confirm('Hapus draft penerimaan {{ $receipt->code }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Draft</button>
                </form>
            @else
                <button type="button" data-modal-open="modal-koreksi-penerimaan" class="btn btn-secondary print:hidden">Koreksi</button>
                <a href="{{ route('requests.create') }}" class="btn btn-primary print:hidden">Buat Permintaan</a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 overflow-hidden rounded-xl border border-slate-200/80 bg-white">
            <div class="p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Informasi Penerimaan</h3>
                    <x-status-badge :status="$receipt->status" />
                </div>
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-3">
                    <div><dt class="text-xs text-slate-500">Nomor Penerimaan</dt><dd class="font-semibold tabular-nums text-slate-900">{{ $receipt->code }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Nomor SP</dt><dd class="font-medium tabular-nums text-slate-900">{{ $receipt->nomor_sp ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Tanggal Pesanan / Terima</dt><dd>{{ optional($receipt->order_date)->format('d M Y') ?? '-' }} / {{ $receipt->receipt_date->format('d M Y') }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Nama Pekerjaan</dt><dd class="font-medium text-slate-900">{{ $receipt->pekerjaan ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Penyedia</dt><dd class="font-medium">{{ $receipt->supplier?->nama ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Bagian / Lokasi</dt><dd>{{ $receipt->bagian ?? '-' }} - {{ $receipt->location?->nama ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Petugas Penerima</dt><dd>{{ $receipt->receiver_name ?? '-' }}</dd></div>
                </dl>
            </div>

            <div class="border-t border-slate-100">
                <div class="px-6 py-3.5 bg-slate-50/50 border-b border-slate-100">
                    <h3 class="text-xs font-semibold text-slate-600">Rincian Barang Diterima</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="text-left text-xs font-medium text-slate-500">
                            <tr>
                                <th class="w-16 px-6 py-3">Nomor</th>
                                <th class="px-6 py-3">Nama Barang</th>
                                <th class="px-6 py-3">Spesifikasi</th>
                                <th class="px-6 py-3 text-right">Jumlah</th>
                                <th class="px-6 py-3">Satuan</th>
                                <th class="px-6 py-3">Harga</th>
                                <th class="px-6 py-3">Kondisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($receipt->items as $it)
                                <tr>
                                    <td class="px-6 py-3 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-3 font-medium text-slate-900">{{ $it->item->nama }}</td>
                                    <td class="px-6 py-3 text-slate-600">{{ $it->item->spek ?? '-' }}</td>
                                    <td class="px-6 py-3 text-right font-medium tabular-nums">{{ $it->qty }}</td>
                                    <td class="px-6 py-3 text-slate-600">{{ $it->item->unit?->simbol ?? '-' }}</td>
                                    <td class="px-6 py-3 tabular-nums text-slate-600">{{ $it->price ? number_format($it->price, 0, ',', '.') : '-' }}</td>
                                    <td class="px-6 py-3 text-slate-500">{{ $it->condition }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white h-fit">
            @php
                $docTotal = max(1, $documents->count());
                $docReady = $documents->where('status', 'tersedia')->count();
                $docPct = round(($docReady / $docTotal) * 100);
            @endphp
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h3 class="text-sm font-semibold text-slate-900">Checklist Dokumen</h3>
                <span class="text-xs font-semibold tabular-nums text-amber-700">{{ $docPct }}% lengkap</span>
            </div>

            <ul class="divide-y divide-slate-100 text-sm">
                @forelse($documents as $doc)
                    <li class="px-5 py-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-medium text-slate-800">{{ $doc->doc_type }}</span>
                            <x-status-badge :status="$doc->status" />
                        </div>
                        @if($doc->file_name)
                            <div class="mt-1 flex items-center justify-between text-xs text-slate-400">
                                <span class="truncate">{{ $doc->file_name }}</span>
                                <a href="{{ route('documents.index') }}" class="font-medium text-brand-600 hover:underline">Kelola</a>
                            </div>
                        @else
                            <a href="{{ route('documents.index') }}" class="mt-1 inline-block text-xs font-medium text-brand-600 hover:underline print:hidden">+ Upload Berkas</a>
                        @endif
                    </li>
                @empty
                    <li class="px-5 py-4 text-xs text-slate-400">Belum ada dokumen terkait. <a href="{{ route('documents.index') }}" class="text-brand-600 hover:underline">Kelola berkas</a></li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<x-modal id="modal-koreksi-penerimaan" title="Koreksi Transaksi ({{ $receipt->code }})">
    <form method="POST" action="{{ route('receipts.correct', ['code' => $receipt->code]) }}" class="space-y-4">
        @csrf
        <x-alert type="warning">Transaksi yang sudah diposting tidak dapat dihapus langsung. Koreksi dicatat ke riwayat stok dan catatan aktivitas.</x-alert>
        <div>
            <label class="block text-xs font-medium text-slate-700">Item Barang *</label>
            <select name="receipt_item_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach($receipt->items as $it)
                    <option value="{{ $it->id }}">{{ $it->item->nama }} (Saat ini: {{ $it->qty }} {{ $it->item->unit?->simbol }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-700">Jumlah Baru *</label>
            <input name="qty" type="number" min="1" value="{{ $receipt->items->first()?->qty ?? 1 }}" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-700">Alasan Koreksi *</label>
            <textarea name="reason" rows="2" required placeholder="Jelaskan selisih jumlah atau kesalahan input..." class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-koreksi-penerimaan" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-warning">Simpan Koreksi</button>
        </div>
    </form>
</x-modal>
@endsection
