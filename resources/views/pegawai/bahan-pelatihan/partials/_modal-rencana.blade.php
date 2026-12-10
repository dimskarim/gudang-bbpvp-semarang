<x-modal id="modal-kebutuhan-bahan" title="Tambah / Ubah Rencana Bahan (Form 1)" maxWidth="max-w-4xl">
    <form id="form-rencana-bahan" method="POST" action="{{ route('training-materials.store-plan') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-700">Kegiatan Pelatihan *</label>
                <input name="kegiatan_nama" type="text" list="kegiatan-list-plan" required
                    value="{{ $defaultActivity?->nama ?? '' }}"
                    placeholder="Ketik nama kegiatan pelatihan, misal: Pelatihan Las SMAW"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <datalist id="kegiatan-list-plan">
                    @foreach($activities as $act)
                    <option value="{{ $act->nama }}"></option>
                    @endforeach
                </datalist>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700">Tanggal Dicatat</label>
                <input name="recorded_at" type="date" value="{{ date('Y-m-d') }}" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-600">Daftar Barang Usulan (bisa input banyak baris sekaligus atau tempel dari Excel)</span>
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" id="tm-toggle-paste" class="btn btn-secondary btn-sm">Tempel Excel</button>
                    <button type="button" id="tm-add-five" class="btn btn-secondary btn-sm">+5 Baris</button>
                    <button type="button" id="tm-add-one" class="btn btn-soft btn-sm">+1 Baris</button>
                </div>
            </div>

            <div id="tm-paste-box" class="hidden rounded-lg border border-slate-200 bg-slate-50/70 p-3 space-y-2">
                <textarea id="tm-paste-input" rows="3" placeholder="Tempel baris Excel: No | Nama Barang | Spesifikasi | Jumlah | Satuan" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs"></textarea>
                <div class="flex items-center justify-between">
                    <span id="tm-paste-status" class="text-xs text-slate-500">Format: No | Nama Barang | Spesifikasi | Jumlah | Satuan</span>
                    <button type="button" id="tm-apply-paste" class="btn btn-primary btn-sm">Masukkan ke Tabel</button>
                </div>
            </div>

            <div class="excel-grid max-h-[45vh] overflow-auto rounded-lg border border-slate-300">
                <table class="min-w-full border-collapse text-sm">
                    <thead class="sticky top-0 z-10 border-b border-slate-300 bg-slate-100 text-left text-xs font-semibold text-slate-700">
                        <tr>
                            <th class="w-10 border-r border-slate-300 px-2 py-2 text-center">No</th>
                            <th class="min-w-[230px] border-r border-slate-300 px-3 py-2">Barang</th>
                            <th class="w-28 border-r border-slate-300 px-3 py-2 text-right">Jumlah *</th>
                            <th class="min-w-[140px] border-r border-slate-300 px-3 py-2">Ket</th>
                            <th class="w-12 px-2 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tm-plan-body" class="divide-y divide-slate-200 bg-white">
                        <tr>
                            <td class="tm-row-num border-r border-slate-200 bg-slate-50/70 px-2 py-2 text-center text-xs tabular-nums text-slate-500">1</td>
                            <td class="border-r border-slate-200 p-1">
                                <select data-tm-col="item" name="items[0][item_id]" class="w-full rounded-md border border-slate-200 px-2.5 py-1.5 text-sm">
                                    @foreach($allItems as $it)
                                    <option value="{{ $it->id }}" data-nama="{{ $it->nama }}" data-spek="{{ $it->spek }}">{{ $it->nama }} ({{ $it->spek }}, {{ $it->unit?->simbol }})</option>
                                    @endforeach
                                    <option value="__new__">+ Barang Baru (Otomatis ke Master)</option>
                                </select>
                                <div data-tm-new-box class="mt-1.5 hidden grid-cols-3 gap-1.5">
                                    <input data-tm-col="new_nama" name="items[0][new_nama]" type="text" placeholder="Nama barang *" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                    <input data-tm-col="new_spek" name="items[0][new_spek]" type="text" placeholder="Spesifikasi" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                    <input data-tm-col="new_satuan" name="items[0][new_satuan]" type="text" placeholder="Satuan" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                </div>
                            </td>
                            <td class="border-r border-slate-200 p-1">
                                <input data-tm-col="qty" name="items[0][planned_qty]" type="number" min="1" value="1" required class="w-full rounded-md border border-slate-200 px-2.5 py-1.5 text-right text-sm tabular-nums">
                            </td>
                            <td class="border-r border-slate-200 p-1">
                                <input data-tm-col="ket" name="items[0][ket]" type="text" placeholder="Opsional" class="w-full rounded-md border border-slate-200 px-2.5 py-1.5 text-xs">
                            </td>
                            <td class="p-1 text-center">
                                <button type="button" class="tm-remove-row text-xs font-medium text-rose-600 hover:underline">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-kebutuhan-bahan" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Rencana Bahan</button>
        </div>
    </form>
</x-modal>

@push('scripts')
<script>
    (() => {
        const tbody = document.getElementById('tm-plan-body');
        if (!tbody || !tbody.firstElementChild) return;

        const rowTemplate = tbody.firstElementChild.cloneNode(true);

        const renumber = () => {
            tbody.querySelectorAll('tr').forEach((tr, idx) => {
                const num = tr.querySelector('.tm-row-num');
                if (num) num.textContent = String(idx + 1);
                const sel = tr.querySelector('[data-tm-col="item"]');
                const newN = tr.querySelector('[data-tm-col="new_nama"]');
                const newS = tr.querySelector('[data-tm-col="new_spek"]');
                const newU = tr.querySelector('[data-tm-col="new_satuan"]');
                const qty = tr.querySelector('[data-tm-col="qty"]');
                const ket = tr.querySelector('[data-tm-col="ket"]');
                if (sel) sel.name = `items[${idx}][item_id]`;
                if (newN) newN.name = `items[${idx}][new_nama]`;
                if (newS) newS.name = `items[${idx}][new_spek]`;
                if (newU) newU.name = `items[${idx}][new_satuan]`;
                if (qty) qty.name = `items[${idx}][planned_qty]`;
                if (ket) ket.name = `items[${idx}][ket]`;
            });
        };

        const toggleNewBox = (tr) => {
            const sel = tr.querySelector('[data-tm-col="item"]');
            const box = tr.querySelector('[data-tm-new-box]');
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
            clone.querySelectorAll('input').forEach((inp) => {
                inp.value = inp.getAttribute('data-tm-col') === 'qty' ? '1' : '';
            });
            const box = clone.querySelector('[data-tm-new-box]');
            if (box) {
                box.classList.add('hidden');
                box.classList.remove('grid');
            }
            return clone;
        };

        const resetToSingleRow = () => {
            while (tbody.children.length > 1) {
                tbody.lastElementChild.remove();
            }
            if (tbody.firstElementChild) toggleNewBox(tbody.firstElementChild);
            renumber();
        };

        document.addEventListener('click', (e) => {
            if (e.target.closest('[data-plan-edit]') || e.target.closest('[data-modal-create*="modal-kebutuhan-bahan"]')) {
                resetToSingleRow();
            }
        }, true);

        document.getElementById('tm-add-one')?.addEventListener('click', () => {
            const tr = createRow();
            tbody.appendChild(tr);
            window.enhanceSelects?.(tr);
            renumber();
        });

        document.getElementById('tm-add-five')?.addEventListener('click', () => {
            for (let i = 0; i < 5; i += 1) {
                const tr = createRow();
                tbody.appendChild(tr);
                window.enhanceSelects?.(tr);
            }
            renumber();
        });

        tbody.addEventListener('change', (e) => {
            if (e.target.matches('[data-tm-col="item"]')) {
                const tr = e.target.closest('tr');
                if (tr) toggleNewBox(tr);
            }
        });

        tbody.addEventListener('click', (e) => {
            if (e.target.classList.contains('tm-remove-row') && tbody.children.length > 1) {
                e.target.closest('tr')?.remove();
                renumber();
            }
        });

        const pasteBox = document.getElementById('tm-paste-box');
        const pasteInput = document.getElementById('tm-paste-input');
        const pasteStatus = document.getElementById('tm-paste-status');
        document.getElementById('tm-toggle-paste')?.addEventListener('click', () => {
            pasteBox?.classList.toggle('hidden');
        });

        document.getElementById('tm-apply-paste')?.addEventListener('click', () => {
            const lines = String(pasteInput?.value || '')
                .split(/\r?\n/)
                .map((l) => l.trim())
                .filter(Boolean)
                .map((line) => {
                    const cols = (line.includes('\t') ? line.split('\t') : line.split(';')).map((v) => v.trim());
                    if (/^(no|nomor)$/i.test(cols[0] || '') || /^nama\s*barang$/i.test(cols[1] || '')) return null;
                    if (/^\d+$/.test(cols[0] || '') && cols.length >= 4) {
                        return { nama: cols[1] || '', spek: cols[2] || '', qty: parseInt(cols[3], 10) || 1, satuan: cols[4] || '' };
                    }
                    if (cols.length >= 3 && /^\d+$/.test(cols[2] || '')) {
                        return { nama: cols[0] || '', spek: cols[1] || '', qty: parseInt(cols[2], 10) || 1, satuan: cols[3] || '' };
                    }
                    return { nama: cols[0] || '', spek: '', qty: parseInt(cols[1], 10) || 1, satuan: cols[2] || '' };
                })
                .filter((x) => x && x.nama);

            if (!lines.length) {
                if (pasteStatus) pasteStatus.textContent = 'Belum ada baris valid terdeteksi.';
                return;
            }

            tbody.innerHTML = '';
            lines.forEach((row) => {
                const tr = createRow();
                const sel = tr.querySelector('[data-tm-col="item"]');
                const qty = tr.querySelector('[data-tm-col="qty"]');
                const needle = row.nama.toLowerCase();
                if (sel) {
                    const matchIdx = Array.from(sel.options).findIndex((o) => (o.dataset.nama || '').toLowerCase().includes(needle) || needle.includes((o.dataset.nama || '').toLowerCase()));
                    if (matchIdx >= 0) {
                        sel.selectedIndex = matchIdx;
                    } else {
                        const newIdx = Array.from(sel.options).findIndex((o) => o.value === '__new__');
                        if (newIdx >= 0) sel.selectedIndex = newIdx;
                        const newN = tr.querySelector('[data-tm-col="new_nama"]');
                        const newS = tr.querySelector('[data-tm-col="new_spek"]');
                        const newU = tr.querySelector('[data-tm-col="new_satuan"]');
                        if (newN) newN.value = row.nama;
                        if (newS) newS.value = row.spek || '-';
                        if (newU) newU.value = row.satuan || 'pcs';
                        toggleNewBox(tr);
                    }
                }
                if (qty) qty.value = String(Math.max(1, row.qty));
                tbody.appendChild(tr);
                window.enhanceSelects?.(tr);
            });
            renumber();
            if (pasteInput) pasteInput.value = '';
            pasteBox?.classList.add('hidden');
        });
    })();
</script>
@endpush
