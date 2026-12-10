@extends('layouts.app')

@section('title', 'Ajukan Permintaan Barang')
@section('page-title', 'Permintaan Barang / Ajukan Baru')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <x-page-header title="Ajukan Permintaan Barang">
        <x-slot:actions>
            <a href="{{ route('requests.index') }}" class="btn btn-secondary">
                <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <form method="POST" action="{{ route('requests.store') }}" class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
        @csrf
        <!-- Bagian 1: Informasi Pemohon & Keperluan -->
        <div class="border-b border-blue-100/80 bg-gradient-to-r from-brand-50/70 via-white to-white px-6 py-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-brand-600 text-xs font-bold text-white shadow-sm shadow-brand-600/20">1</span>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Informasi Pemohon &amp; Keperluan</h3>
                        <p class="text-xs text-slate-500">Lengkapi formulir pengajuan.</p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200/80 bg-white px-3 py-1 text-xs font-semibold tabular-nums text-brand-700">
                    <span class="text-slate-400 font-medium">No:</span> {{ $nextCode }}
                </span>
            </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            @php
            $inputClass = 'mt-2 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/15';
            $pemohonNames = collect(['Nur Tri Anggraini, S.Pd.'])
            ->merge($kajurs->pluck('nama'))
            ->filter()
            ->unique()
            ->values();
            @endphp

            <div class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-600">Nomor Permintaan</label>
                    <input type="text" value="{{ $nextCode }}" readonly
                        class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50/90 px-3.5 py-2.5 text-sm font-semibold tabular-nums text-slate-600 focus:outline-none">
                </div>
                <div>
                    <label for="request_date" class="block text-xs font-semibold text-slate-600">Tanggal Permintaan <span class="text-rose-500">*</span></label>
                    <input id="request_date" name="request_date" type="date" required value="{{ old('request_date', date('Y-m-d')) }}" class="{{ $inputClass }}">
                </div>

                <div>
                    <label for="requester_name" class="block text-xs font-semibold text-slate-600">Nama Pemohon <span class="text-rose-500">*</span></label>
                    <select id="requester_name" name="requester_name"
                        data-searchable="true"
                        data-search-placeholder="Cari nama pemohon..."
                        class="{{ $inputClass }}">
                        @foreach($pemohonNames as $pemohonNama)
                        <option value="{{ $pemohonNama }}" @selected(old('requester_name')===$pemohonNama)>{{ $pemohonNama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="bagian_input" class="block text-xs font-semibold text-slate-600">Bagian / Kejuruan <span class="text-rose-500">*</span></label>
                    <input id="bagian_input" name="bagian" type="text" required value="{{ old('bagian', 'LSP') }}"
                        placeholder="Misal: LSP, Las, Otomotif, Bagian Umum"
                        class="{{ $inputClass }}">
                </div>

                <div>
                    <label for="jenis-permintaan" class="block text-xs font-semibold text-slate-600">Keperluan Untuk <span class="text-rose-500">*</span></label>
                    <select id="jenis-permintaan" name="jenis" class="{{ $inputClass }}">
                        <option value="pelatihan" @selected(old('jenis')==='pelatihan' )>Kegiatan Pelatihan</option>
                        <option value="umum" @selected(old('jenis')==='umum' )>Keperluan Umum (Non-Pelatihan)</option>
                    </select>
                </div>
                <div>
                    <label for="request-sp-select" class="block text-xs font-semibold text-slate-600">Referensi Nomor SP <span class="font-normal text-slate-400">(Opsional)</span></label>
                    <select name="nomor_sp" id="request-sp-select"
                        data-searchable="true"
                        data-search-placeholder="Cari nomor SP atau pekerjaan..."
                        class="{{ $inputClass }}">
                        <option value="">Tidak terikat SP tertentu / Stok Umum</option>
                        @foreach($spReceipts as $spRow)
                        <option value="{{ $spRow->nomor_sp }}" data-bagian="{{ $spRow->bagian }}" @selected(old('nomor_sp')===$spRow->nomor_sp)>{{ $spRow->nomor_sp }} - {{ $spRow->pekerjaan }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="kegiatan-wrapper" class="sm:col-span-2">
                    <label for="request-activity-input" class="block text-xs font-semibold text-slate-600">Kegiatan Pelatihan / Program</label>
                    <input type="text" name="kegiatan_nama" id="request-activity-input" list="kegiatan-list-request"
                        value="{{ old('kegiatan_nama', $activities->first()?->nama ?? '') }}"
                        placeholder="Ketik nama kegiatan pelatihan..."
                        class="{{ $inputClass }}">
                    <datalist id="kegiatan-list-request">
                        @foreach($activities as $act)
                        <option value="{{ $act->nama }}" data-id="{{ $act->id }}" data-sp="{{ $act->nomor_sp ?? '' }}" data-bagian="{{ $act->kejuruan ?? '' }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div class="sm:col-span-2">
                    <label for="keperluan_input" class="block text-xs font-semibold text-slate-600">Catatan Keperluan <span class="text-rose-500">*</span></label>
                    <input id="keperluan_input" name="keperluan" type="text" required value="{{ old('keperluan') }}"
                        placeholder="Contoh: Pengambilan bahan praktik minggu ke-2"
                        class="{{ $inputClass }}">
                </div>
            </div>
        </div>

        <!-- Bagian 2: Barang Diminta (Grid Excel) -->
        <div class="border-t border-slate-100 p-6 space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-700">2</span>
                    <h3 class="text-sm font-semibold text-slate-900">Barang yang Diminta</h3>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button type="button" data-modal-open="modal-paste-request-excel" class="btn btn-secondary btn-sm">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                        </svg>
                        <span>Tempel Excel</span>
                    </button>
                    <button type="button" id="add-request-five-rows" class="btn btn-secondary btn-sm">+5 Baris</button>
                    <button type="button" id="add-request-row" class="btn btn-soft btn-sm">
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
                        <tr class="hover:bg-slate-50/50">
                            <td class="req-row-num border-r border-slate-200 bg-slate-50/70 px-2.5 py-2 text-center text-xs font-medium tabular-nums text-slate-500">1</td>
                            <td class="border-r border-slate-200 p-0">
                                <input data-req-col="item_id" name="items[0][item_id]" type="hidden" value="">
                                <input data-req-col="nama" name="items[0][item_name]" type="text" list="request-items-datalist" required
                                    placeholder="Ketik nama barang..."
                                    class="w-full border-0 bg-transparent px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:bg-brand-50/40 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-brand-500/30">
                            </td>
                            <td class="border-r border-slate-200 p-0">
                                <input data-req-col="spek" name="items[0][spek]" type="text" placeholder="Opsional"
                                    class="w-full border-0 bg-transparent px-3 py-2 text-xs text-slate-700 placeholder-slate-400 focus:bg-brand-50/40 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-brand-500/30">
                            </td>
                            <td data-req-col="stok" class="border-r border-slate-200 bg-slate-50/30 px-3 py-2 text-right tabular-nums text-xs font-semibold text-slate-400">-</td>
                            <td class="border-r border-slate-200 p-0">
                                <input data-req-col="qty" name="items[0][requested_qty]" type="number" min="1" value="1" required
                                    class="w-full border-0 bg-transparent px-3 py-2 text-right text-sm font-medium tabular-nums text-slate-900 focus:bg-brand-50/40 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-brand-500/30">
                            </td>
                            <td class="border-r border-slate-200 p-0">
                                <input data-req-col="satuan" name="items[0][satuan]" type="text" placeholder="pcs"
                                    class="w-full border-0 bg-transparent px-3 py-2 text-center text-xs text-slate-700 placeholder-slate-400 focus:bg-brand-50/40 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-brand-500/30">
                            </td>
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
                    <datalist id="request-items-datalist">
                        @foreach($items as $it)
                        <option value="{{ $it->nama }}"
                            data-id="{{ $it->id }}"
                            data-nama="{{ $it->nama }}"
                            data-spek="{{ $it->spek }}"
                            data-satuan="{{ $it->unit?->simbol }}"
                            data-stok="{{ $it->available_stock }}"></option>
                        @endforeach
                    </datalist>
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
        const itemDatalist = document.getElementById('request-items-datalist');
        const catalogOptions = itemDatalist ? Array.from(itemDatalist.options) : [];

        const findCatalogByName = (rawName, rawSpek = '') => {
            const target = String(rawName || '').trim().toLowerCase();
            const targetSpek = String(rawSpek || '').trim().toLowerCase();
            if (!target) return null;
            return catalogOptions.find((o) => {
                const n = (o.dataset.nama || o.value || '').trim().toLowerCase();
                const s = (o.dataset.spek || '').trim().toLowerCase();
                return n === target && (!targetSpek || s.includes(targetSpek));
            }) || catalogOptions.find((o) => (o.dataset.nama || o.value || '').trim().toLowerCase() === target) || null;
        };

        const findCatalogById = (itemId) => {
            return catalogOptions.find((o) => Number(o.dataset.id) === Number(itemId)) || null;
        };

        const syncRow = (tr, fillFromCatalog = false) => {
            const idInput = tr.querySelector('[data-req-col="item_id"]');
            const namaInput = tr.querySelector('[data-req-col="nama"]');
            const spekInput = tr.querySelector('[data-req-col="spek"]');
            const stokEl = tr.querySelector('[data-req-col="stok"]');
            const satuanInput = tr.querySelector('[data-req-col="satuan"]');
            const qtyInput = tr.querySelector('[data-req-col="qty"]');
            if (!namaInput) return;

            const matched = findCatalogByName(namaInput.value);
            if (idInput) idInput.value = matched ? (matched.dataset.id || '') : '';

            if (fillFromCatalog && matched) {
                if (spekInput && (!spekInput.value || spekInput.dataset.autoFilled === '1')) {
                    spekInput.value = matched.dataset.spek && matched.dataset.spek !== '-' ? matched.dataset.spek : '';
                    spekInput.dataset.autoFilled = '1';
                }
                if (satuanInput && (!satuanInput.value || satuanInput.dataset.autoFilled === '1')) {
                    satuanInput.value = matched.dataset.satuan || '';
                    satuanInput.dataset.autoFilled = '1';
                }
            }

            const qty = parseInt(qtyInput?.value || '0', 10) || 0;
            if (stokEl) {
                if (matched) {
                    const stok = parseInt(matched.dataset.stok || '0', 10) || 0;
                    stokEl.textContent = String(stok);
                    stokEl.classList.remove('text-slate-400');
                    stokEl.classList.toggle('text-emerald-700', qty <= stok);
                    stokEl.classList.toggle('text-amber-600', qty > stok);
                } else {
                    stokEl.textContent = '-';
                    stokEl.classList.remove('text-emerald-700', 'text-amber-600');
                    stokEl.classList.add('text-slate-400');
                }
            }
        };

        const updateSummary = () => {
            const rows = Array.from(tbody.querySelectorAll('tr'));
            let qtySum = 0;
            rows.forEach((tr, idx) => {
                const numCell = tr.querySelector('.req-row-num');
                if (numCell) numCell.textContent = String(idx + 1);
                const idInput = tr.querySelector('[data-req-col="item_id"]');
                const namaInput = tr.querySelector('[data-req-col="nama"]');
                const spekInput = tr.querySelector('[data-req-col="spek"]');
                const satuanInput = tr.querySelector('[data-req-col="satuan"]');
                const qtyInput = tr.querySelector('[data-req-col="qty"]');
                const ketInput = tr.querySelector('[data-req-col="ket"]');
                if (idInput) idInput.name = `items[${idx}][item_id]`;
                if (namaInput) namaInput.name = `items[${idx}][item_name]`;
                if (spekInput) spekInput.name = `items[${idx}][spek]`;
                if (satuanInput) satuanInput.name = `items[${idx}][satuan]`;
                if (qtyInput) qtyInput.name = `items[${idx}][requested_qty]`;
                if (ketInput) ketInput.name = `items[${idx}][ket]`;
                qtySum += parseInt(qtyInput?.value || '0', 10) || 0;
                syncRow(tr, false);
            });
            if (totalRowsEl) totalRowsEl.textContent = String(rows.length);
            if (totalQtyEl) totalQtyEl.textContent = String(qtySum);
        };

        const createRow = () => {
            const clone = rowTemplate.cloneNode(true);
            clone.querySelectorAll('input').forEach((inp) => {
                const col = inp.getAttribute('data-req-col');
                inp.value = col === 'qty' ? '1' : '';
                delete inp.dataset.autoFilled;
            });
            return clone;
        };

        document.getElementById('add-request-row')?.addEventListener('click', () => {
            const newRow = createRow();
            tbody.appendChild(newRow);
            updateSummary();
        });

        document.getElementById('add-request-five-rows')?.addEventListener('click', () => {
            for (let i = 0; i < 5; i += 1) {
                const newRow = createRow();
                tbody.appendChild(newRow);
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
                const matched = findCatalogById(pkg.item_id);
                const idInput = row.querySelector('[data-req-col="item_id"]');
                const namaInput = row.querySelector('[data-req-col="nama"]');
                const spekInput = row.querySelector('[data-req-col="spek"]');
                const satuanInput = row.querySelector('[data-req-col="satuan"]');
                const qtyInput = row.querySelector('[data-req-col="qty"]');
                const ketInput = row.querySelector('[data-req-col="ket"]');
                if (idInput) idInput.value = matched ? (matched.dataset.id || '') : (pkg.item_id || '');
                if (namaInput) namaInput.value = matched ? (matched.dataset.nama || matched.value) : (pkg.nama || '');
                if (spekInput && matched) spekInput.value = matched.dataset.spek && matched.dataset.spek !== '-' ? matched.dataset.spek : '';
                if (satuanInput && matched) satuanInput.value = matched.dataset.satuan || '';
                if (qtyInput) qtyInput.value = String(Math.max(1, Number(pkg.qty) || 1));
                if (ketInput && pkg.ket) ketInput.value = pkg.ket;
                tbody.appendChild(row);
            });
            updateSummary();
            if (packageHint) {
                packageHint.textContent = `${packageRows.length} barang dari ${sourceLabel} berhasil dimuat sekaligus. Silakan sesuaikan jumlah jika perlu.`;
            }
        };

        tbody.addEventListener('input', (e) => {
            const tr = e.target.closest('tr');
            if (!tr) return;
            if (e.target.matches('[data-req-col="spek"], [data-req-col="satuan"]')) {
                delete e.target.dataset.autoFilled;
            }
            if (e.target.matches('[data-req-col="nama"]')) {
                syncRow(tr, true);
            }
            if (e.target.matches('[data-req-col="qty"]')) {
                updateSummary();
            }
        });

        tbody.addEventListener('change', (e) => {
            if (e.target.matches('[data-req-col="nama"]')) {
                const tr = e.target.closest('tr');
                if (tr) syncRow(tr, true);
            }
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
                            satuan: c[4] || '',
                            ket: c[5] || ''
                        };
                    }
                    if (c.length >= 4) {
                        return {
                            name: c[0] || '',
                            spek: c[1] || '',
                            qty: parseInt(c[2], 10) || 1,
                            satuan: c[3] || '',
                            ket: c[4] || ''
                        };
                    }
                    return {
                        name: c[0] || '',
                        spek: '',
                        qty: parseInt(c[1], 10) || 1,
                        satuan: '',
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

        const actInput = document.getElementById('request-activity-input');
        const actDatalist = document.getElementById('kegiatan-list-request');
        const findActivityOption = (val) => {
            const target = String(val || '').trim().toLowerCase();
            if (!target || !actDatalist) return null;
            return Array.from(actDatalist.options).find((o) => o.value.trim().toLowerCase() === target) || null;
        };
        const spSelect = document.getElementById('request-sp-select');
        const bagianInput = document.querySelector('input[name="bagian"]');
        actInput?.addEventListener('change', () => {
            const opt = findActivityOption(actInput.value);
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
            const opt = findActivityOption(actInput?.value || '');
            const actId = opt?.dataset.id || '';
            const actName = actInput?.value?.trim() || 'Kegiatan';
            loadPackageRows(actId ? (actPackages[actId] || []) : [], `Rencana Form 1 (${actName})`);
        });

        applyPasteBtn?.addEventListener('click', () => {
            const parsed = parseLines(pasteInput?.value || '');
            if (!parsed.length) return;
            if (replaceCheck?.checked) tbody.innerHTML = '';

            parsed.forEach((item) => {
                const row = createRow();
                const matched = findCatalogByName(item.name, item.spek);
                const idInput = row.querySelector('[data-req-col="item_id"]');
                const namaInput = row.querySelector('[data-req-col="nama"]');
                const spekInput = row.querySelector('[data-req-col="spek"]');
                const satuanInput = row.querySelector('[data-req-col="satuan"]');
                const qtyInput = row.querySelector('[data-req-col="qty"]');
                const ketInput = row.querySelector('[data-req-col="ket"]');
                if (idInput) idInput.value = matched ? (matched.dataset.id || '') : '';
                if (namaInput) namaInput.value = matched ? (matched.dataset.nama || matched.value) : item.name;
                if (spekInput) spekInput.value = item.spek || (matched?.dataset.spek && matched.dataset.spek !== '-' ? matched.dataset.spek : '');
                if (satuanInput) satuanInput.value = item.satuan || matched?.dataset.satuan || '';
                if (qtyInput) qtyInput.value = String(Math.max(1, item.qty));
                if (ketInput && item.ket) ketInput.value = item.ket;
                tbody.appendChild(row);
            });
            updateSummary();
            if (pasteInput) pasteInput.value = '';
            document.querySelector('[data-modal-close="modal-paste-request-excel"]')?.click();
        });

        updateSummary();
    })();
</script>
@endpush