@extends('layouts.app')

@section('title', 'Catat Barang Masuk')
@section('page-title', 'Barang Masuk / Catat Baru')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <x-page-header title="Catat Barang Masuk" description="Isi data pengiriman dan daftar barang yang diterima. Bisa langsung copy-paste dari Excel atau Google Sheets.">
        <x-slot:actions>
            <a href="{{ route('receipts.index') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">&larr; Kembali</a>
        </x-slot:actions>
    </x-page-header>

    <form class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <!-- Langkah 1: Informasi Utama Pengiriman (4 field inti saja) -->
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-900">1. Data Pengiriman</h3>
                <span class="text-xs tabular-nums text-slate-400">No. Otomatis: RCV-2026-0025</span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-medium text-slate-600">Tanggal Diterima *</label>
                    <input type="date" value="2026-12-07" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Penyedia / Supplier *</label>
                    <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option>CV Sumber Teknik Jaya</option>
                        <option>PT Baja Pratama Mandiri</option>
                        <option>PT Kabel Nusantara</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Disimpan di Lokasi *</label>
                    <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option>Gudang Utama BBPVP</option>
                        <option>Ruang Penyimpanan Bahan Las</option>
                        <option>Rak Komponen Listrik &amp; Otomasi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">No. Surat Pesanan (Opsional)</label>
                    <input type="text" placeholder="Contoh: SP-089/BBPVP/XII/2026" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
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
                    <button type="button" data-modal-open="modal-paste-excel"
                            class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                        Tempel dari Excel / Sheet
                    </button>
                    <button type="button" id="add-receipt-row"
                            class="rounded-lg border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-medium text-brand-700 hover:bg-brand-100">
                        + Tambah Baris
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
                                    <option value="BRG-LAS-001">BRG-LAS-001 — Elektroda Las E6013 2.6mm (kg)</option>
                                    <option value="BRG-LAS-002">BRG-LAS-002 — Pelat Baja Mild Steel 6mm (lembar)</option>
                                    <option value="BRG-ELK-014">BRG-ELK-014 — Kabel NYM 3x2.5mm (meter)</option>
                                    <option value="BRG-ELK-021">BRG-ELK-021 — MCB 1 Phase 10A (buah)</option>
                                    <option value="BRG-BSN-005">BRG-BSN-005 — Kain Katun Toyobo Polos (meter)</option>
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
                                <option>Siti Rahmawati, A.Md</option>
                                <option>Budi Santoso, S.Kom</option>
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
                <a href="{{ route('receipts.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="button" data-demo-action="Disimpan sebagai Draft (stok gudang belum bertambah)."
                        class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Simpan Draft
                </button>
                <button type="button" data-demo-action="Barang masuk berhasil diposting. Stok gudang langsung bertambah."
                        class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">
                    Simpan &amp; Masuk Stok
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Modal Tempel dari Excel / Google Sheets -->
<x-modal id="modal-paste-excel" title="Tempel Data dari Excel / Google Sheets" maxWidth="max-w-xl">
    <div class="space-y-4">
        <p class="text-xs text-slate-500">
            Copy baris dari Excel / Google Sheets lalu tekan <strong class="text-slate-700">Ctrl+V</strong> di bawah.
            Urutan kolom: <strong class="text-slate-700">Kode/Nama Barang</strong>, <strong class="text-slate-700">Jumlah</strong>, <strong class="text-slate-700">Harga</strong> (opsional), <strong class="text-slate-700">Kondisi</strong> (opsional).
        </p>

        <textarea id="excel-paste-input" rows="5"
                  placeholder="Contoh:&#10;BRG-LAS-001	80	38000	Baik&#10;Pelat Baja Mild Steel 6mm	40	95000	Baik"
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none"></textarea>

        <div class="flex items-center justify-between text-xs">
            <span id="excel-paste-status" class="text-slate-500">Belum ada data ditempel.</span>
            <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                <input id="excel-replace-rows" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-brand-600">
                <span>Ganti isi tabel saat ini</span>
            </label>
        </div>

        <div class="flex justify-end gap-2 pt-1">
            <button type="button" data-modal-close="modal-paste-excel" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</button>
            <button type="button" id="apply-excel-paste" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Masukkan ke Tabel</button>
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
                const qty = parseNumber(cols[1]) || '1';
                let price = '';
                let condition = 'Baik';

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

                if (itemText) {
                    parsed.push({ itemText, qty, price, condition });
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
                        hint.textContent = `Dari sheet: "${data.itemText}" (silakan sesuaikan pilihan barang)`;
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
