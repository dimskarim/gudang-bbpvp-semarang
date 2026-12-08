@extends('layouts.app')

@section('title', 'Catat Barang Masuk')
@section('page-title', 'Barang Masuk / Catat Baru')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <x-page-header title="Catat Barang Masuk" description="Isi data pengiriman dan daftar barang yang diterima. Bisa langsung copy-paste dari Excel atau Google Sheets.">
        <x-slot:actions>
            <a href="{{ route('receipts.index') }}" class="btn btn-secondary">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>Kembali</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <form class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <!-- Langkah 1: Informasi Utama Pengiriman (4 field inti saja) -->
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-900">1. Data Pengiriman</h3>
                <span class="text-xs tabular-nums text-slate-400">No. Otomatis: RCV-2026-0025</span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600">No. Surat Pesanan (Nomor SP)</label>
                    <input type="text" placeholder="Contoh: EP-01KHAHWBYSMGB6ZNNQAJN3NY4Z" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Tanggal Pesanan</label>
                    <input type="date" value="2026-02-13" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Tanggal Diterima *</label>
                    <input type="date" value="2026-02-13" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-600">Nama Pekerjaan / Pengadaan *</label>
                    <input type="text" placeholder="Contoh: Pengadaan ATK LSP" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Bagian / Kejuruan Tujuan</label>
                    <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option>LSP</option>
                        <option>Kejuruan Teknik Las</option>
                        <option>Kejuruan TIK</option>
                        <option>Kejuruan Fashion Technology</option>
                        <option>Bagian Umum</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Penyedia / Supplier *</label>
                    <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach($suppliers as $sup)
                            <option>{{ $sup['nama'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-600">Disimpan di Lokasi *</label>
                    <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option>Gudang Utama BBPVP Semarang</option>
                        <option>LSP BBPVP Semarang</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Langkah 2: Daftar Barang Diterima -->
        <div class="border-t border-slate-100 p-6 space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">2. Daftar Barang Diterima</h3>
                    <p class="text-xs text-slate-400">Pilih barang di tabel atau tempel beberapa baris sekaligus dari Excel / Google Sheets.</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" data-modal-open="modal-paste-excel" class="btn btn-secondary btn-sm">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" /></svg>
                        <span>Tempel dari Excel / Sheet</span>
                    </button>
                    <button type="button" id="add-receipt-row" class="btn btn-soft btn-sm">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        <span>Tambah Baris</span>
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="w-14 px-3 py-2.5">Nomor</th>
                            <th class="px-3 py-2.5">Barang</th>
                            <th class="px-3 py-2.5 w-24">Jumlah</th>
                            <th class="px-3 py-2.5 w-32">Harga</th>
                            <th class="px-3 py-2.5 w-32">Kondisi</th>
                            <th class="px-3 py-2.5 w-14"></th>
                        </tr>
                    </thead>
                    <tbody id="receipt-items-body" class="divide-y divide-slate-100">
                        <tr>
                            <td class="row-num px-3 py-2.5 tabular-nums text-slate-500">1</td>
                            <td class="py-2.5 pr-3">
                                <select data-col="item" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    @foreach($items as $it)
                                        <option value="{{ $it['kode'] }}">{{ $it['nama'] }} ({{ $it['spek'] }}, {{ $it['satuan'] }})</option>
                                    @endforeach
                                </select>
                                <span data-match-hint class="mt-1 hidden text-xs text-amber-600"></span>
                            </td>
                            <td class="py-2.5 pr-3"><input data-col="qty" type="number" min="1" value="50" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm tabular-nums focus:border-brand-500 focus:outline-none"></td>
                            <td class="py-2.5 pr-3"><input data-col="price" type="number" min="0" placeholder="Opsional" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm tabular-nums focus:border-brand-500 focus:outline-none"></td>
                            <td class="py-2.5 pr-3"><input data-col="condition" type="text" value="Baik" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none"></td>
                            <td class="py-2.5 text-right"><button type="button" class="remove-row text-xs font-medium text-rose-600 hover:underline">Hapus</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Opsi Tambahan (Petugas, Catatan & Lampiran dalam 1 Toggle) -->
        <div class="border-t border-slate-100 px-6 py-4">
            <details class="group">
                <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium text-slate-700 hover:text-slate-900">
                    <span>Petugas, Catatan &amp; Lampiran Dokumen (Opsional)</span>
                    <span class="text-xs text-slate-400 group-open:hidden">Klik untuk membuka</span>
                    <span class="hidden text-xs text-slate-400 group-open:inline">Tutup</span>
                </summary>
                <div class="mt-4 space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-medium text-slate-600">Petugas Penerima</label>
                            <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                @foreach($warehouseStaff as $ws)
                                    <option>{{ $ws['nama'] }} ({{ $ws['jabatan'] }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600">Catatan Pengiriman</label>
                            <input type="text" placeholder="Catatan tambahan (opsional)" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach(['Surat Pesanan', 'Faktur Pengiriman', 'Dokumentasi Pengiriman', 'BAHP Gudang'] as $docLabel)
                            <div class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 px-3.5 py-2.5">
                                <span class="text-xs font-medium text-slate-700">{{ $docLabel }}</span>
                                <input type="file" accept=".pdf,.jpg,.jpeg,.png,.xlsx" class="max-w-[170px] text-xs text-slate-500 file:mr-2 file:rounded-md file:border-0 file:bg-slate-100 file:px-2 file:py-1 file:text-xs file:font-medium">
                            </div>
                        @endforeach
                    </div>
                </div>
            </details>
        </div>

        <!-- Footer Aksi -->
        <div class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/60 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-slate-400">Draft belum menambah stok. Stok bertambah saat Anda memilih <strong>Simpan &amp; Masuk Stok</strong>.</p>
            <div class="flex flex-wrap items-center justify-end gap-2.5">
                <a href="{{ route('receipts.index') }}" class="btn btn-secondary">Batal</a>
                <button type="button" data-demo-action="Disimpan sebagai Draft (stok gudang belum bertambah)." class="btn btn-soft">
                    Simpan Draft
                </button>
                <button type="button" data-demo-action="Barang masuk berhasil diposting. Stok gudang langsung bertambah." class="btn btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    <span>Simpan &amp; Masuk Stok</span>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Modal Tempel dari Excel / Google Sheets -->
<x-modal id="modal-paste-excel" title="Tempel Data dari Excel / Google Sheets" maxWidth="max-w-xl">
    <div class="space-y-4">
        <p class="text-xs text-slate-500">
            Copy baris dari Excel / Google Sheets (misal dari tabel <strong>Daftar Bahan</strong> sheet Master) lalu tekan <strong class="text-slate-700">Ctrl+V</strong> di bawah.
            Mendukung format <strong>No | Nama Barang | Spesifikasi | Jumlah | Satuan</strong> atau <strong>Barang | Jumlah | Harga | Kondisi</strong>.
        </p>

        <textarea id="excel-paste-input" rows="5"
                  placeholder="Contoh dari Excel Master:&#10;1	Remover stapler	SDI	3	pcs&#10;2	Kertas HVS	70/A4 SIDU	6	rim"
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none"></textarea>

        <div class="flex items-center justify-between text-xs">
            <span id="excel-paste-status" class="text-slate-500">Belum ada data ditempel.</span>
            <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                <input id="excel-replace-rows" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-brand-600">
                <span>Ganti isi tabel saat ini</span>
            </label>
        </div>

        <div class="flex justify-end gap-2 pt-1">
            <button type="button" data-modal-close="modal-paste-excel" class="btn btn-secondary">Batal</button>
            <button type="button" id="apply-excel-paste" class="btn btn-primary">Masukkan ke Tabel</button>
        </div>
    </div>
</x-modal>
@endsection

@push('scripts')
<script>
    (() => {
        const tbody = document.getElementById('receipt-items-body');
        if (!tbody) return;

        const rowTemplate = tbody.firstElementChild.cloneNode(true);

        const renumberRows = () => {
            tbody.querySelectorAll('tr').forEach((tr, idx) => {
                const numCell = tr.querySelector('.row-num');
                if (numCell) numCell.textContent = String(idx + 1);
            });
        };

        const createRow = () => {
            const clone = rowTemplate.cloneNode(true);
            clone.querySelectorAll('.custom-select-wrapper').forEach((wrap) => {
                const sel = wrap.querySelector('select');
                if (sel) {
                    sel.classList.remove('hidden');
                    delete sel.dataset.customSelect;
                    sel.selectedIndex = 0;
                    wrap.replaceWith(sel);
                }
            });
            clone.querySelectorAll('input').forEach((input) => {
                const col = input.getAttribute('data-col');
                if (col === 'qty') input.value = '1';
                else if (col === 'condition') input.value = 'Baik';
                else input.value = '';
            });
            const hint = clone.querySelector('[data-match-hint]');
            if (hint) {
                hint.textContent = '';
                hint.classList.add('hidden');
            }
            return clone;
        };

        const parseNumber = (raw) => {
            if (!raw) return '';
            const cleaned = String(raw).replace(/rp|\s/gi, '').replace(/\./g, '').replace(/,/g, '.');
            const num = parseFloat(cleaned);
            return Number.isFinite(num) && num >= 0 ? String(Math.round(num)) : '';
        };

        const parseSpreadsheetText = (rawText) => {
            const lines = String(rawText || '')
                .replace(/\r\n/g, '\n')
                .replace(/\r/g, '\n')
                .split('\n')
                .map((line) => line.trimEnd())
                .filter((line) => line.trim() !== '');

            const parsed = [];
            lines.forEach((line, idx) => {
                const cols = line.includes('\t')
                    ? line.split('\t').map((c) => c.trim())
                    : line.split(';').map((c) => c.trim());

                if (cols.length === 0) return;

                const joinedLower = cols.join(' ').toLowerCase();
                if (idx === 0 && (joinedLower.includes('nama barang') || (joinedLower.includes('barang') && joinedLower.includes('jumlah')))) {
                    return;
                }

                if (cols.length >= 3 && /^\d+$/.test(cols[0])) {
                    cols.shift();
                }

                const itemText = cols[0] || '';
                let qty = '1';
                let price = '';
                let condition = 'Baik';
                let specText = '';

                // Deteksi format Excel BBPVP: [Nama Barang, Spesifikasi, Jumlah, Satuan]
                const col1IsNumber = cols.length >= 2 && /^\d+([.,]\d+)?$/.test(cols[1].trim());
                const col2IsNumber = cols.length >= 3 && /^\d+([.,]\d+)?$/.test(cols[2].trim());

                if (!col1IsNumber && col2IsNumber) {
                    specText = cols[1] || '';
                    qty = parseNumber(cols[2]) || '1';
                    const unit = cols[3] || '';
                    condition = unit ? `Baik (${unit})` : 'Baik';
                } else {
                    qty = parseNumber(cols[1]) || '1';
                    if (cols.length === 3) {
                        const maybePrice = parseNumber(cols[2]);
                        if (maybePrice !== '' && /^\d[\d.,\s]*$/i.test(cols[2].replace(/rp/gi, '').trim())) {
                            price = maybePrice;
                        } else if (cols[2]) {
                            condition = cols[2];
                        }
                    } else if (cols.length >= 4) {
                        price = parseNumber(cols[2]);
                        if (cols[3]) condition = cols[3];
                    }
                }

                if (itemText) {
                    parsed.push({ itemText, specText, qty, price, condition });
                }
            });

            return parsed;
        };

        const applyParsedRows = (rows, replaceExisting = false) => {
            if (!rows.length) return;
            if (replaceExisting) {
                tbody.innerHTML = '';
            }

            rows.forEach((data) => {
                const tr = createRow();
                const select = tr.querySelector('select[data-col="item"]');
                const hint = tr.querySelector('[data-match-hint]');
                const qtyInput = tr.querySelector('input[data-col="qty"]');
                const priceInput = tr.querySelector('input[data-col="price"]');
                const condInput = tr.querySelector('input[data-col="condition"]');

                if (select) {
                    const needle = data.itemText.toLowerCase();
                    const matchedIdx = Array.from(select.options).findIndex((opt) => {
                        const val = opt.value.toLowerCase();
                        const txt = opt.textContent.toLowerCase();
                        return val === needle || txt.includes(needle);
                    });

                    if (matchedIdx >= 0) {
                        select.selectedIndex = matchedIdx;
                    } else if (hint) {
                        const spekInfo = data.specText ? ` (${data.specText})` : '';
                        hint.textContent = `Dari sheet: "${data.itemText}${spekInfo}" (sesuaikan dengan master barang)`;
                        hint.classList.remove('hidden');
                    }
                }

                if (qtyInput) qtyInput.value = data.qty;
                if (priceInput) priceInput.value = data.price;
                if (condInput) condInput.value = data.condition;

                tbody.appendChild(tr);
                window.enhanceSelects?.(tr);
            });

            renumberRows();
        };

        document.getElementById('add-receipt-row')?.addEventListener('click', () => {
            const tr = createRow();
            tbody.appendChild(tr);
            window.enhanceSelects?.(tr);
            renumberRows();
        });

        tbody.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-row')) {
                if (tbody.children.length > 1) {
                    e.target.closest('tr')?.remove();
                    renumberRows();
                }
            }
        });

        tbody.addEventListener('paste', (e) => {
            const text = e.clipboardData?.getData('text/plain') || '';
            if (!text.includes('\t') && !text.includes('\n')) return;

            const rows = parseSpreadsheetText(text);
            if (!rows.length) return;

            e.preventDefault();
            const currentTr = e.target.closest('tr');
            const isOnlyBlankFirstRow = tbody.children.length === 1 && currentTr === tbody.firstElementChild;
            applyParsedRows(rows, isOnlyBlankFirstRow);
        });

        const pasteTextarea = document.getElementById('excel-paste-input');
        const pasteStatus = document.getElementById('excel-paste-status');
        const replaceCheck = document.getElementById('excel-replace-rows');

        pasteTextarea?.addEventListener('input', () => {
            const rows = parseSpreadsheetText(pasteTextarea.value);
            if (pasteStatus) {
                pasteStatus.textContent = rows.length > 0
                    ? `${rows.length} baris barang siap dimasukkan.`
                    : 'Belum ada baris valid terdeteksi.';
            }
        });

        document.getElementById('apply-excel-paste')?.addEventListener('click', () => {
            const rows = parseSpreadsheetText(pasteTextarea?.value || '');
            if (!rows.length) {
                if (pasteStatus) pasteStatus.textContent = 'Tempel data dari Excel / Google Sheets terlebih dahulu.';
                return;
            }

            applyParsedRows(rows, Boolean(replaceCheck?.checked));

            const modal = document.getElementById('modal-paste-excel');
            modal?.classList.add('hidden');
            modal?.classList.remove('flex');
            if (pasteTextarea) pasteTextarea.value = '';
            if (pasteStatus) pasteStatus.textContent = 'Belum ada data ditempel.';
        });
    })();
</script>
@endpush
