@extends('layouts.app')

@section('title', 'Ajukan Permintaan Barang')
@section('page-title', 'Permintaan Barang / Ajukan Baru')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <x-page-header title="Ajukan Permintaan Barang" description="Isi daftar barang yang dibutuhkan dan cek langsung stok yang tersedia di gudang.">
        <x-slot:actions>
            <a href="{{ route('requests.index') }}" class="btn btn-secondary">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <form method="POST" action="{{ route('requests.store') }}" class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        @csrf
        <!-- Bagian 1: Informasi Pemohon -->
        <div class="p-6 space-y-4">
            <h3 class="text-sm font-semibold text-slate-900">Informasi Pemohon &amp; Keperluan</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600">Nomor Permintaan</label>
                    <input type="text" value="{{ $nextCode }}" readonly class="mt-1.5 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm tabular-nums text-slate-600">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Tanggal Permintaan *</label>
                    <input name="request_date" type="date" required value="{{ date('Y-m-d') }}" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Keperluan Untuk *</label>
                    <select id="jenis-permintaan" name="jenis" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="pelatihan">Kegiatan Pelatihan</option>
                        <option value="umum">Keperluan Umum (Non-Pelatihan)</option>
                    </select>
                </div>
                <div id="kegiatan-wrapper">
                    <label class="block text-xs font-medium text-slate-600">Kegiatan Pelatihan / Program</label>
                    <select name="activity_id" id="request-activity-select" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach($activities as $act)
                        <option value="{{ $act->id }}" data-sp="{{ $act->nomor_sp ?? '' }}" data-bagian="{{ $act->kejuruan ?? '' }}">{{ $act->nama }} ({{ $act->kejuruan }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Referensi Nomor SP (Opsional)</label>
                    <select name="nomor_sp" id="request-sp-select" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Tidak terikat SP tertentu / Stok Umum</option>
                        @foreach($spReceipts as $spRow)
                        <option value="{{ $spRow->nomor_sp }}" data-bagian="{{ $spRow->bagian }}">{{ $spRow->nomor_sp }} - {{ $spRow->pekerjaan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Nama Pemohon *</label>
                    <select name="requester_name" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option>Nur Tri Anggraini, S.Pd.</option>
                        @foreach($kajurs as $k)
                        <option>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Bagian / Kejuruan (BBPVP Semarang) *</label>
                    <input name="bagian" type="text" required value="LSP" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-medium text-slate-600">Catatan Keperluan *</label>
                    <input name="keperluan" type="text" required placeholder="Contoh: Pengambilan bahan praktik minggu ke-2" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Bagian 2: Barang Diminta (Grid Excel) -->
        <div class="border-t border-slate-100 p-6 space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Barang yang Diminta</h3>
                    <p id="request-package-hint" class="text-xs text-slate-400">Muat 1 paket SP/Form 1 sekaligus, tempel dari Excel, atau tambah beberapa baris sekaligus.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button type="button" id="load-sp-package-btn" class="btn btn-soft btn-sm">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                        <span>Muat Paket SP</span>
                    </button>
                    <button type="button" id="load-activity-package-btn" class="btn btn-secondary btn-sm">
                        <span>Muat Paket Form 1</span>
                    </button>
                    <button type="button" data-modal-open="modal-paste-request-excel" class="btn btn-secondary btn-sm">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                        </svg>
                        <span>Tempel Excel</span>
                    </button>
                    <button type="button" id="add-request-five-rows" class="btn btn-secondary btn-sm">+5 Baris</button>
                    <button type="button" id="add-request-row" class="btn btn-soft btn-sm">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>+1 Baris</span>
                    </button>
                </div>
            </div>

            <div class="excel-grid overflow-x-auto rounded-lg border border-slate-300">
                <table class="min-w-full border-collapse text-sm">
                    <thead class="border-b border-slate-300 bg-slate-100 text-left text-xs font-semibold text-slate-700">
                        <tr>
                            <th class="w-12 border-r border-slate-300 px-2.5 py-2.5 text-center">No</th>
                            <th class="min-w-[220px] border-r border-slate-300 px-3 py-2.5">Nama Barang</th>
                            <th class="min-w-[170px] border-r border-slate-300 px-3 py-2.5">Spesifikasi</th>
                            <th class="w-28 border-r border-slate-300 px-3 py-2.5 text-right">Stok Gudang</th>
                            <th class="w-32 border-r border-slate-300 px-3 py-2.5 text-right">Jumlah Diminta</th>
                            <th class="w-24 border-r border-slate-300 px-3 py-2.5 text-center">Satuan</th>
                            <th class="min-w-[150px] border-r border-slate-300 px-3 py-2.5">Ket</th>
                            <th class="w-12 px-2 py-2.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="request-items-body"
                        data-sp-packages="{{ json_encode($spPackages) }}"
                        data-activity-packages="{{ json_encode($activityPackages) }}"
                        class="divide-y divide-slate-200 bg-white">
                        @php $firstReqItem = $items->first(); @endphp
                        <tr class="hover:bg-slate-50/50">
                            <td class="req-row-num border-r border-slate-200 bg-slate-50/70 px-2.5 py-2 text-center text-xs font-medium tabular-nums text-slate-500">1</td>
                            <td class="border-r border-slate-200 p-0">
                                <select data-req-col="item" name="items[0][item_id]" class="w-full px-3 py-2 text-sm text-slate-900">
                                    @foreach($items as $it)
                                    <option value="{{ $it->id }}"
                                        data-nama="{{ $it->nama }}"
                                        data-spek="{{ $it->spek }}"
                                        data-satuan="{{ $it->unit?->simbol }}"
                                        data-stok="{{ $it->available_stock }}">{{ $it->nama }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td data-req-col="spek" class="border-r border-slate-200 bg-slate-50/30 px-3 py-2 text-xs text-slate-600">{{ $firstReqItem?->spek ?? '-' }}</td>
                            <td data-req-col="stok" class="border-r border-slate-200 bg-slate-50/30 px-3 py-2 text-right tabular-nums text-xs font-semibold text-emerald-700">{{ $firstReqItem?->available_stock ?? 0 }}</td>
                            <td class="border-r border-slate-200 p-0">
                                <input data-req-col="qty" name="items[0][requested_qty]" type="number" min="1" value="1" required
                                    class="w-full border-0 bg-transparent px-3 py-2 text-right text-sm font-medium tabular-nums text-slate-900 focus:bg-brand-50/40 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-brand-500/30">
                            </td>
                            <td data-req-col="satuan" class="border-r border-slate-200 bg-slate-50/30 px-3 py-2 text-center text-xs text-slate-600">{{ $firstReqItem?->unit?->simbol ?? '-' }}</td>
                            <td class="border-r border-slate-200 p-0">
                                <input data-req-col="ket" name="items[0][ket]" type="text" placeholder="-"
                                    class="w-full border-0 bg-transparent px-3 py-2 text-sm text-slate-700 placeholder-slate-400 focus:bg-brand-50/40 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-brand-500/30">
                            </td>
                            <td class="px-2 py-2 text-center">
                                <button type="button" class="remove-req-row inline-flex items-center justify-center rounded p-1 text-slate-400 hover:bg-rose-50 hover:text-rose-600" title="Hapus baris" aria-label="Hapus baris">
                                    <svg class="pointer-events-none h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="border-t border-slate-300 bg-slate-50 text-xs font-semibold text-slate-700">
                        <tr>
                            <td colspan="4" class="border-r border-slate-200 px-3 py-2 text-right">Total (<span id="req-total-rows">1</span> item)</td>
                            <td id="req-total-qty" class="border-r border-slate-200 px-3 py-2 text-right tabular-nums text-slate-900">1</td>
                            <td colspan="3" class="px-3 py-2 text-slate-500 font-normal">Unit gabungan</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-slate-100 bg-slate-50/60 px-6 py-4">
            <a href="{{ route('requests.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" name="submit_action" value="draft" class="btn btn-soft">Simpan Draft</button>
            <button type="submit" name="submit_action" value="submit" class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                </svg>
                <span>Kirim Permintaan</span>
            </button>
        </div>
    </form>
</div>

<x-modal id="modal-paste-request-excel" title="Tempel Daftar Barang dari Excel" maxWidth="max-w-xl">
    <div class="space-y-4">
        <p class="text-xs text-slate-500">
            Salin baris dari sheet <strong>Form 3</strong> / <strong>Daftar Bahan</strong> Excel lalu tempel (<strong class="text-slate-700">Ctrl+V</strong>) di bawah.
            Format didukung: <strong>No | Nama Barang | Spesifikasi | Jumlah | Satuan | Ket</strong> atau <strong>Nama Barang | Jumlah | Ket</strong>.
        </p>
        <textarea id="req-excel-paste-input" rows="5"
            placeholder="Contoh dari Excel:&#10;1	Remover stapler	SDI	3	pcs&#10;2	Kertas HVS	70/A4 SIDU	6	rim"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none"></textarea>
        <div class="flex items-center justify-between text-xs">
            <span id="req-excel-paste-status" class="text-slate-500">Belum ada data ditempel.</span>
            <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                <input id="req-excel-replace-rows" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-brand-600">
                <span>Ganti isi tabel saat ini</span>
            </label>
        </div>
        <div class="flex justify-end gap-2 pt-1">
            <button type="button" data-modal-close="modal-paste-request-excel" class="btn btn-secondary">Batal</button>
            <button type="button" id="apply-req-excel-paste" class="btn btn-primary">Masukkan ke Tabel</button>
        </div>
    </div>
</x-modal>
@endsection

@push('scripts')
<script>
    (() => {
        const jenisSelect = document.getElementById('jenis-permintaan');
        const kegiatanWrap = document.getElementById('kegiatan-wrapper');
        jenisSelect?.addEventListener('change', () => {
            kegiatanWrap?.classList.toggle('hidden', jenisSelect.value === 'umum');
        });

        const tbody = document.getElementById('request-items-body');
        if (!tbody || !tbody.firstElementChild) return;

        const rowTemplate = tbody.firstElementChild.cloneNode(true);
        const totalRowsEl = document.getElementById('req-total-rows');
        const totalQtyEl = document.getElementById('req-total-qty');

        const syncRow = (tr) => {
            const select = tr.querySelector('[data-req-col="item"]');
            const spekEl = tr.querySelector('[data-req-col="spek"]');
            const stokEl = tr.querySelector('[data-req-col="stok"]');
            const satuanEl = tr.querySelector('[data-req-col="satuan"]');
            const qtyInput = tr.querySelector('[data-req-col="qty"]');
            if (!select) return;

            const opt = select.options[select.selectedIndex];
            const spek = opt?.dataset.spek || '-';
            const satuan = opt?.dataset.satuan || '-';
            const stok = parseInt(opt?.dataset.stok || '0', 10) || 0;
            const qty = parseInt(qtyInput?.value || '0', 10) || 0;

            if (spekEl) spekEl.textContent = spek;
            if (satuanEl) satuanEl.textContent = satuan;
            if (stokEl) {
                stokEl.textContent = String(stok);
                stokEl.classList.toggle('text-emerald-700', qty <= stok);
                stokEl.classList.toggle('text-amber-600', qty > stok);
            }
        };

        const updateSummary = () => {
            const rows = Array.from(tbody.querySelectorAll('tr'));
            let qtySum = 0;
            rows.forEach((tr, idx) => {
                const numCell = tr.querySelector('.req-row-num');
                if (numCell) numCell.textContent = String(idx + 1);
                const sel = tr.querySelector('[data-req-col="item"]');
                const qtyInput = tr.querySelector('[data-req-col="qty"]');
                const ketInput = tr.querySelector('[data-req-col="ket"]');
                if (sel) sel.name = `items[${idx}][item_id]`;
                if (qtyInput) qtyInput.name = `items[${idx}][requested_qty]`;
                if (ketInput) ketInput.name = `items[${idx}][ket]`;
                qtySum += parseInt(qtyInput?.value || '0', 10) || 0;
                syncRow(tr);
            });
            if (totalRowsEl) totalRowsEl.textContent = String(rows.length);
            if (totalQtyEl) totalQtyEl.textContent = String(qtySum);
        };

        const createRow = () => {
            const clone = rowTemplate.cloneNode(true);
            clone.querySelectorAll('.costum-select-wrapper').forEach((wrap) => {
                const select = wrap.querySelector('select');
                if (select) {
                    select.classList.remove('hidden');
                    delete select.dataset.customSelect;
                    select.selectedIndex = 0;
                    wrap.replaceWith(select);
                }
            });
            const qtyInput = clone.querySelector('[data-req-col="qty"]');
            if (qtyInput) qtyInput.value = '1';
            const ketInput = clone.querySelector('[data-req-col="ket"]');
            if (ketInput) ketInput.value = '';
            return clone;
        };

        document.getElementById('add-request-row')?.addEventListener('click', () => {
            const newRow = createRow();
            tbody.appendChild(newRow);
            window.enhanceSelects?.(newRow);
            updateSummary();
        });

        document.getElementById('add-request-five-rows')?.addEventListener('click', () => {
            for (let i = 0; i < 5; i += 1) {
                const newRow = createRow();
                tbody.appendChild(newRow);
                window.enhanceSelects?.(newRow);
            }
            updateSummary();
        });

        const spPackages = JSON.parse(tbody.dataset.spPackages || '{}');
        const actPackages = JSON.parse(tbody.dataset.activityPackages || '{}');
        const packageHint = document.getElementById('request-package-hint');

        const loadPackageRows = (packageRows, sourceLabel) => {
            if (!Array.isArray(packageRows) || !packageRows.length) {
                if (packageHint) packageHint.textContent = `Belum ada daftar barang pada ${sourceLabel}.`;
                return;
            }
            tbody.innerHTML = '';
            packageRows.forEach((pkg) => {
                const row = createRow();
                const select = row.querySelector('[data-req-col="item"]');
                const qtyInput = row.querySelector('[data-req-col="qty"]');
                const ketInput = row.querySelector('[data-req-col="ket"]');
                if (select) {
                    const idx = Array.from(select.options).findIndex((o) => Number(o.value) === Number(pkg.item_id));
                    if (idx >= 0) select.selectedIndex = idx;
                }
                if (qtyInput) qtyInput.value = String(Math.max(1, Number(pkg.qty) || 1));
                if (ketInput && pkg.ket) ketInput.value = pkg.ket;
                tbody.appendChild(row);
                window.enhanceSelects?.(row);
            });
            updateSummary();
            if (packageHint) {
                packageHint.textContent = `${packageRows.length} barang dari ${sourceLabel} berhasil dimuat sekaligus. Silakan sesuaikan jumlah jika perlu.`;
            }
        };

        tbody.addEventListener('change', (e) => {
            if (e.target.matches('[data-req-col="item"]')) updateSummary();
        });

        tbody.addEventListener('input', (e) => {
            if (e.target.matches('[data-req-col="qty"]')) updateSummary();
        });

        tbody.addEventListener('click', (e) => {
            const removeBtn = e.target.closest('.remove-req-row');
            if (removeBtn && tbody.children.length > 1) {
                removeBtn.closest('tr')?.remove();
                updateSummary();
            }
        });

        const pasteInput = document.getElementById('req-excel-paste-input');
        const pasteStatus = document.getElementById('req-excel-paste-status');
        const replaceCheck = document.getElementById('req-excel-replace-rows');
        const applyPasteBtn = document.getElementById('apply-req-excel-paste');

        const findBestOptionIndex = (select, rawName, rawSpek = '') => {
            const targetName = String(rawName || '').trim().toLowerCase();
            const targetSpek = String(rawSpek || '').trim().toLowerCase();
            if (!targetName) return 0;

            const opts = Array.from(select.options);
            let idx = opts.findIndex((o) => {
                const n = (o.dataset.nama || '').toLowerCase();
                const s = (o.dataset.spek || '').toLowerCase();
                return n === targetName && (!targetSpek || s.includes(targetSpek));
            });
            if (idx >= 0) return idx;
            idx = opts.findIndex((o) => (o.dataset.nama || '').toLowerCase().includes(targetName) || targetName.includes((o.dataset.nama || '').toLowerCase()));
            return idx >= 0 ? idx : 0;
        };

        const parseLines = (raw) => {
            return String(raw || '')
                .split(/\r?\n/)
                .map((l) => l.trim())
                .filter(Boolean)
                .map((line) => {
                    const cols = line.includes('\t') ? line.split('\t') : line.split(';');
                    const c = cols.map((v) => v.trim());
                    if (/^(no|nomor)$/i.test(c[0] || '') || /^nama\s*barang$/i.test(c[1] || '')) return null;
                    if (/^\d+$/.test(c[0] || '') && c.length >= 4) {
                        return {
                            name: c[1] || '',
                            spek: c[2] || '',
                            qty: parseInt(c[3], 10) || 1,
                            ket: c[5] || ''
                        };
                    }
                    if (c.length >= 4) {
                        return {
                            name: c[0] || '',
                            spek: c[1] || '',
                            qty: parseInt(c[2], 10) || 1,
                            ket: c[4] || ''
                        };
                    }
                    return {
                        name: c[0] || '',
                        spek: '',
                        qty: parseInt(c[1], 10) || 1,
                        ket: c[2] || ''
                    };
                })
                .filter(Boolean);
        };

        pasteInput?.addEventListener('input', () => {
            const parsed = parseLines(pasteInput.value);
            if (pasteStatus) {
                pasteStatus.textContent = parsed.length > 0 ? `${parsed.length} baris siap dimasukkan.` : 'Belum ada data valid.';
            }
        });

        const actSelect = document.getElementById('request-activity-select');
        const spSelect = document.getElementById('request-sp-select');
        const bagianInput = document.querySelector('input[name="bagian"]');
        actSelect?.addEventListener('change', () => {
            const opt = actSelect.options[actSelect.selectedIndex];
            const sp = opt?.dataset.sp || '';
            const bag = opt?.dataset.bagian || '';
            if (bagianInput && bag) bagianInput.value = bag;
            if (spSelect && sp) {
                const idx = Array.from(spSelect.options).findIndex((o) => o.value === sp);
                if (idx >= 0) {
                    spSelect.selectedIndex = idx;
                    spSelect.dispatchEvent(new Event('change'));
                }
            }
        });
        spSelect?.addEventListener('change', () => {
            const opt = spSelect.options[spSelect.selectedIndex];
            const bag = opt?.dataset.bagian || '';
            if (bagianInput && bag) bagianInput.value = bag;
            const spCode = spSelect.value;
            const isDefaultSingleRow = tbody.querySelectorAll('tr').length === 1;
            if (spCode && spPackages[spCode] && isDefaultSingleRow) {
                loadPackageRows(spPackages[spCode], `Paket SP ${spCode}`);
            }
        });

        document.getElementById('load-sp-package-btn')?.addEventListener('click', () => {
            const spCode = spSelect?.value || '';
            if (!spCode) {
                if (packageHint) packageHint.textContent = 'Pilih Referensi Nomor SP terlebih dahulu untuk memuat barang paket SP.';
                return;
            }
            loadPackageRows(spPackages[spCode] || [], `Paket SP ${spCode}`);
        });

        document.getElementById('load-activity-package-btn')?.addEventListener('click', () => {
            const actId = actSelect?.value || '';
            const actName = actSelect?.options[actSelect.selectedIndex]?.textContent?.trim() || 'Kegiatan';
            loadPackageRows(actPackages[actId] || [], `Rencana Form 1 (${actName})`);
        });

        applyPasteBtn?.addEventListener('click', () => {
            const parsed = parseLines(pasteInput?.value || '');
            if (!parsed.length) return;
            if (replaceCheck?.checked) tbody.innerHTML = '';

            parsed.forEach((item) => {
                const row = createRow();
                const select = row.querySelector('[data-req-col="item"]');
                const qtyInput = row.querySelector('[data-req-col="qty"]');
                const ketInput = row.querySelector('[data-req-col="ket"]');
                if (select) select.selectedIndex = findBestOptionIndex(select, item.name, item.spek);
                if (qtyInput) qtyInput.value = String(Math.max(1, item.qty));
                if (ketInput && item.ket) ketInput.value = item.ket;
                tbody.appendChild(row);
                window.enhanceSelects?.(row);
            });
            updateSummary();
            if (pasteInput) pasteInput.value = '';
            document.querySelector('[data-modal-close="modal-paste-request-excel"]')?.click();
        });

        updateSummary();
    })();
</script>
@endpush