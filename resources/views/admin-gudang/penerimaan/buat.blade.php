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

    <form method="POST" action="{{ route('receipts.store') }}" enctype="multipart/form-data" class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        @csrf
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-900">1. Data Pengiriman</h3>
                <span class="text-xs tabular-nums text-slate-400">No. Otomatis: {{ $nextCode }}</span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600">No. Surat Pesanan (Nomor SP)</label>
                    <input name="nomor_sp" type="text" placeholder="Contoh: EP-01KHAHWBYSMGB6ZNNQAJN3NY4Z" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Tanggal Pesanan</label>
                    <input name="order_date" type="date" value="{{ date('Y-m-d') }}" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Tanggal Diterima *</label>
                    <input name="receipt_date" type="date" required value="{{ date('Y-m-d') }}" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-600">Nama Pekerjaan / Pengadaan *</label>
                    <input name="pekerjaan" type="text" required placeholder="Contoh: Pengadaan ATK LSP" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Bagian / Kejuruan Tujuan</label>
                    <select name="bagian" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option>LSP</option>
                        <option>Kejuruan Teknik Las</option>
                        <option>Kejuruan TIK</option>
                        <option>Kejuruan Fashion Technology</option>
                        <option>Kejuruan Bahasa</option>
                        <option>Bagian Umum</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Penyedia / Supplier *</label>
                    <select name="supplier_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach($suppliers as $sup)
                            <option value="{{ $sup->id }}">{{ $sup->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-slate-600">Disimpan di Lokasi *</label>
                    <input type="text" name="lokasi_nama" list="lokasi-list-receipt" required
                        value="{{ old('lokasi_nama', $locations->first()?->nama ?? 'Gudang Utama BBPVP') }}"
                        placeholder="Ketik nama lokasi penyimpanan, misal: Gudang Utama BBPVP"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    <datalist id="lokasi-list-receipt">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->nama }}">
                        @endforeach
                    </datalist>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-100 p-6 space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">2. Daftar Barang Diterima</h3>
                    <p class="text-xs text-slate-400">Pilih barang di tabel, tambah item baru SP, atau tempel langsung dari Excel (No | Nama Barang | Spesifikasi | Jumlah | Satuan).</p>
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
                            <th class="px-3 py-2.5 w-28">Harga (Ops.)</th>
                            <th class="px-3 py-2.5 w-32">Kondisi</th>
                            <th class="px-3 py-2.5 w-14"></th>
                        </tr>
                    </thead>
                    <tbody id="receipt-items-body" class="divide-y divide-slate-100">
                        <tr>
                            <td class="row-num px-3 py-2.5 tabular-nums text-slate-500">1</td>
                            <td class="py-2.5 pr-3">
                                <select data-col="item" name="items[0][item_id]" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    @foreach($items as $it)
                                        <option value="{{ $it->id }}" data-kode="{{ $it->kode }}">{{ $it->nama }} ({{ $it->spek }}, {{ $it->unit?->simbol }})</option>
                                    @endforeach
                                    <option value="__new__">+ Tambah Barang Baru SP (Otomatis ke Master)</option>
                                </select>
                                <div data-new-item-fields class="mt-2 hidden grid-cols-1 gap-2 rounded-lg border border-brand-200 bg-brand-50/40 p-2.5 sm:grid sm:grid-cols-3">
                                    <input data-col="new_nama" name="items[0][new_nama]" type="text" placeholder="Nama barang baru *" class="rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand-500 focus:outline-none">
                                    <input data-col="new_spek" name="items[0][new_spek]" type="text" placeholder="Spesifikasi (opsional)" class="rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand-500 focus:outline-none">
                                    <input data-col="new_satuan" name="items[0][new_satuan]" type="text" placeholder="Satuan (pcs/rim/dos)" class="rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-brand-500 focus:outline-none">
                                </div>
                                <span data-match-hint class="mt-1 hidden text-xs text-emerald-700"></span>
                            </td>
                            <td class="py-2.5 pr-3"><input data-col="qty" name="items[0][qty]" type="number" min="1" value="1" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm tabular-nums focus:border-brand-500 focus:outline-none"></td>
                            <td class="py-2.5 pr-3"><input data-col="price" name="items[0][price]" type="number" min="0" placeholder="Opsional" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm tabular-nums focus:border-brand-500 focus:outline-none"></td>
                            <td class="py-2.5 pr-3"><input data-col="condition" name="items[0][condition]" type="text" value="Baik" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none"></td>
                            <td class="py-2.5 text-right"><button type="button" class="remove-row text-xs font-medium text-rose-600 hover:underline">Hapus</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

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
                            <select name="receiver_name" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                @foreach($warehouseStaff as $ws)
                                    <option value="{{ $ws->nama }} ({{ $ws->jabatan }})">{{ $ws->nama }} ({{ $ws->jabatan }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600">Catatan Pengiriman</label>
                            <input name="notes" type="text" placeholder="Catatan tambahan (opsional)" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach([
                            ['key' => 'surat_pesanan', 'label' => 'Surat Pesanan (PDF/JPG)'],
                            ['key' => 'faktur', 'label' => 'Faktur Pengiriman (PDF/JPG)'],
                            ['key' => 'foto', 'label' => 'Foto Dokumentasi Pengiriman (JPG/PNG)'],
                            ['key' => 'bahp', 'label' => 'BAHP Gudang (PDF)'],
                        ] as $att)
                            <div class="rounded-lg border border-dashed border-slate-200 bg-slate-50/50 p-3">
                                <label class="block text-xs font-medium text-slate-700 mb-1.5">{{ $att['label'] }}</label>
                                <input name="attachments[{{ $att['key'] }}]" type="file" accept=".pdf,.jpg,.jpeg,.png,.xlsx" class="block w-full text-xs text-slate-500 file:mr-2.5 file:rounded-md file:border-0 file:bg-white file:px-2.5 file:py-1 file:text-xs file:font-medium file:text-slate-700">
                            </div>
                        @endforeach
                    </div>
                </div>
            </details>
        </div>

        <div class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/60 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-slate-400">Draft belum menambah stok. Stok bertambah saat Anda memilih <strong>Simpan &amp; Masuk Stok</strong>.</p>
            <div class="flex flex-wrap items-center justify-end gap-2.5">
                <a href="{{ route('receipts.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" name="submit_action" value="draft" class="btn btn-soft">Simpan Draft</button>
                <button type="submit" name="submit_action" value="post" class="btn btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    <span>Simpan &amp; Masuk Stok</span>
                </button>
            </div>
        </div>
    </form>
</div>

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
        if (!tbody || !tbody.firstElementChild) return;

        const rowTemplate = tbody.firstElementChild.cloneNode(true);

        const renumberRows = () => {
            tbody.querySelectorAll('tr').forEach((tr, idx) => {
                const numCell = tr.querySelector('.row-num');
                if (numCell) numCell.textContent = String(idx + 1);
                const sel = tr.querySelector('select[data-col="item"]');
                const newNama = tr.querySelector('input[data-col="new_nama"]');
                const newSpek = tr.querySelector('input[data-col="new_spek"]');
                const newSatuan = tr.querySelector('input[data-col="new_satuan"]');
                const qty = tr.querySelector('input[data-col="qty"]');
                const price = tr.querySelector('input[data-col="price"]');
                const cond = tr.querySelector('input[data-col="condition"]');
                if (sel) sel.name = `items[${idx}][item_id]`;
                if (newNama) newNama.name = `items[${idx}][new_nama]`;
                if (newSpek) newSpek.name = `items[${idx}][new_spek]`;
                if (newSatuan) newSatuan.name = `items[${idx}][new_satuan]`;
                if (qty) qty.name = `items[${idx}][qty]`;
                if (price) price.name = `items[${idx}][price]`;
                if (cond) cond.name = `items[${idx}][condition]`;
            });
        };

        const toggleNewFields = (tr) => {
            const sel = tr.querySelector('select[data-col="item"]');
            const box = tr.querySelector('[data-new-item-fields]');
            if (!sel || !box) return;
            const isNew = sel.value === '__new__';
            box.classList.toggle('hidden', !isNew);
            box.classList.toggle('grid', isNew);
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
            const box = clone.querySelector('[data-new-item-fields]');
            if (box) {
                box.classList.add('hidden');
                box.classList.remove('grid');
            }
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
                let unitText = '';

                const col1IsNumber = cols.length >= 2 && /^\d+([.,]\d+)?$/.test(cols[1].trim());
                const col2IsNumber = cols.length >= 3 && /^\d+([.,]\d+)?$/.test(cols[2].trim());

                if (!col1IsNumber && col2IsNumber) {
                    specText = cols[1] || '';
                    qty = parseNumber(cols[2]) || '1';
                    unitText = cols[3] || '';
                    condition = 'Baik';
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
                    parsed.push({ itemText, specText, unitText, qty, price, condition });
                }
            });

            return parsed;
        };

        const applyParsedRows = (rows, replaceExisting = false) => {
            if (!rows.length) return;
            if (replaceExisting) tbody.innerHTML = '';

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
                        const kode = (opt.dataset.kode || '').toLowerCase();
                        const txt = opt.textContent.toLowerCase();
                        return kode === needle || txt.includes(needle);
                    });

                    if (matchedIdx >= 0) {
                        select.selectedIndex = matchedIdx;
                    } else {
                        const newIdx = Array.from(select.options).findIndex((opt) => opt.value === '__new__');
                        if (newIdx >= 0) select.selectedIndex = newIdx;
                        const newNama = tr.querySelector('input[data-col="new_nama"]');
                        const newSpek = tr.querySelector('input[data-col="new_spek"]');
                        const newSatuan = tr.querySelector('input[data-col="new_satuan"]');
                        if (newNama) newNama.value = data.itemText;
                        if (newSpek) newSpek.value = data.specText || '-';
                        if (newSatuan) newSatuan.value = data.unitText || 'pcs';
                        toggleNewFields(tr);
                        if (hint) {
                            hint.textContent = 'Item baru dari Excel: akan otomatis ditambahkan ke Master Barang saat disimpan.';
                            hint.classList.remove('hidden');
                        }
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

        tbody.addEventListener('change', (e) => {
            if (e.target.matches('select[data-col="item"]')) {
                const tr = e.target.closest('tr');
                if (tr) toggleNewFields(tr);
            }
        });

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
                pasteStatus.textContent = rows.length > 0 ? `${rows.length} baris barang siap dimasukkan.` : 'Belum ada baris valid terdeteksi.';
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

        renumberRows();
    })();
</script>
@endpush
