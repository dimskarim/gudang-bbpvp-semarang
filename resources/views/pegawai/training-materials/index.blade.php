@extends('layouts.app')

@section('title', 'Rencana Bahan Pelatihan')
@section('page-title', 'Rencana Bahan Pelatihan')

@php $isPanitia = in_array($activeRole ?? 'super_admin', ['pegawai', 'panitia'], true); @endphp

@section('content')
<div class="space-y-6">
    <x-page-header title="Rencana Bahan Pelatihan" description="Susun usulan kebutuhan bahan pelatihan (Form 1, opsional untuk pengadaan ATK rutin) atau laporkan sisa bahan selesai kegiatan (Form 4).">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-sisa-bahan" class="btn btn-secondary print:hidden">Lapor Sisa Bahan (Form 4)</button>
            @if(!$isPanitia)
            <a href="{{ route('receipts.create') }}" class="btn btn-secondary print:hidden">Ke Barang Masuk</a>
            @else
            <a href="{{ route('requests.create') }}" class="btn btn-secondary print:hidden">Ajukan Permintaan</a>
            @endif
            <button type="button"
                data-modal-create="{{ json_encode(['modalId' => 'modal-kebutuhan-bahan', 'formId' => 'form-rencana-bahan', 'action' => route('training-materials.store-plan')]) }}"
                class="btn btn-primary print:hidden">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Rencana</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu: Pilih Kegiatan + Cari + Info + Tabel Form 1 -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="materials-table-body">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <select id="select-pelatihan"
                    data-navigate-base="{{ route('training-materials.index') }}"
                    data-navigate-param="activity"
                    class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-800">
                    @foreach($activities as $act)
                    <option value="{{ $act->kode }}" @selected($selectedActivity && $selectedActivity->id === $act->id)>{{ $act->nama }}</option>
                    @endforeach
                </select>
                <input data-filter-search type="text" placeholder="Cari nama barang..."
                    class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:w-56">
            </div>

            @if($selectedActivity)
            <a id="link-kartu-kegiatan" href="{{ route('training-materials.card-activity', ['code' => $selectedActivity->kode]) }}"
                class="text-xs font-medium text-brand-600 hover:underline">
                Lihat Kartu Bahan Kegiatan
            </a>
            @endif
        </div>

        @if($selectedActivity)
        <div class="border-b border-slate-100 bg-slate-50/40 px-5 py-3 text-xs text-slate-500">
            <span>Bagian {{ $selectedActivity->kejuruan ?? '-' }} | Mengajukan: {{ $selectedActivity->pj ?? '-' }}@if($selectedActivity->nomor_sp) | No. SP: <strong class="text-slate-700">{{ $selectedActivity->nomor_sp }}</strong>@endif</span>
        </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Barang</th>
                        <th class="px-5 py-3">Spesifikasi</th>
                        <th class="px-5 py-3 text-right">Jumlah</th>
                        <th class="px-5 py-3">Satuan</th>
                        <th class="px-5 py-3">Sisa Kebutuhan</th>
                        <th class="px-5 py-3">Ket</th>
                        <th class="px-5 py-3 text-right print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody id="materials-table-body" class="divide-y divide-slate-100">
                    @forelse($materials as $row)
                    @php $sisa = max(0, $row->planned_qty - $row->used_qty); @endphp
                    <tr data-filter-row class="hover:bg-slate-50/60">
                        <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                        <td class="px-5 py-3.5">
                            <a href="{{ route('training-materials.card-item', ['code' => $row->item->kode]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $row->item->nama }}</a>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $row->item->spek ?? '-' }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-slate-700">{{ $row->planned_qty }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $row->item->unit?->simbol ?? '-' }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <span class="font-semibold tabular-nums {{ $sisa === 0 ? 'text-emerald-700' : 'text-amber-700' }}">
                                {{ $sisa }} {{ $row->item->unit?->simbol ?? '' }}
                            </span>
                            <span class="block text-xs text-slate-400">{{ $row->used_qty }} {{ $row->item->unit?->simbol ?? '' }} sudah diambil</span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-400">{{ $row->ket ?? '-' }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-3 print:hidden">
                            <a href="{{ route('training-materials.card-item', ['code' => $row->item->kode]) }}" class="text-xs font-medium text-slate-500 hover:text-slate-900">Pemakaian</a>
                            <button type="button"
                                data-plan-edit
                                data-modal-edit="{{ json_encode([
                                            'modalId' => 'modal-kebutuhan-bahan',
                                            'formId' => 'form-rencana-bahan',
                                            'action' => route('training-materials.store-plan'),
                                            'method' => 'POST',
                                            'fields' => [
                                                'activity_id' => $row->activity_id,
                                                'recorded_at' => optional($row->recorded_at)->toDateString() ?? date('Y-m-d'),
                                                'items[0][item_id]' => $row->item_id,
                                                'items[0][planned_qty]' => $row->planned_qty,
                                                'items[0][ket]' => $row->ket,
                                            ]
                                        ]) }}"
                                class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-sm text-slate-400">Belum ada rencana kebutuhan bahan untuk kegiatan ini. Klik "Tambah Rencana" untuk menyusun Form 1.</td>
                    </tr>
                    @endforelse
                    <tr data-filter-empty class="hidden">
                        <td colspan="8" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada barang yang cocok.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination :perPage="20" :from="$materials->count() ? 1 : 0" :to="min(20, $materials->count())" :total="$materials->count()" />
    </div>
</div>

<x-modal id="modal-kebutuhan-bahan" title="Tambah / Ubah Rencana Bahan (Form 1)" maxWidth="max-w-4xl">
    <form id="form-rencana-bahan" method="POST" action="{{ route('training-materials.store-plan') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-700">Kegiatan Pelatihan *</label>
                <select name="activity_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach($activities as $act)
                    <option value="{{ $act->id }}" @selected($selectedActivity && $selectedActivity->id === $act->id)>{{ $act->nama }}</option>
                    @endforeach
                </select>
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

<x-modal id="modal-sisa-bahan" title="Laporan Sisa Bahan Pelatihan (Form 4)" maxWidth="max-w-3xl">
    <form method="POST" action="{{ route('training-materials.store-remaining') }}" class="space-y-4">
        @csrf
        <p class="text-xs text-slate-500">Catat sisa fisik bahan setelah pelatihan berakhir beserta kondisi barangnya sekaligus untuk laporan Operator BMN.</p>
        <input type="hidden" name="activity_id" value="{{ $selectedActivity?->id ?? $activities->first()?->id }}">
        @if($materials->isNotEmpty())
        <div class="max-h-[45vh] overflow-auto rounded-lg border border-slate-200">
            <table class="min-w-full divide-y divide-slate-100 text-xs">
                <thead class="sticky top-0 z-10 bg-slate-50 text-left font-semibold text-slate-600">
                    <tr>
                        <th class="px-3 py-2">Nomor</th>
                        <th class="px-3 py-2">Barang</th>
                        <th class="w-24 px-3 py-2 text-right">Baik</th>
                        <th class="w-24 px-3 py-2 text-right">Rusak</th>
                        <th class="w-24 px-3 py-2 text-right">Usang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach($materials as $idx => $mat)
                    <tr>
                        <td class="px-3 py-2 tabular-nums text-slate-500">{{ $loop->iteration }}</td>
                        <td class="px-3 py-2">
                            <span class="font-medium text-slate-900">{{ $mat->item->nama }}</span>
                            <span class="block text-xs text-slate-400">{{ $mat->item->spek }} ({{ $mat->item->unit?->simbol }})</span>
                            <input type="hidden" name="items[{{ $idx }}][item_id]" value="{{ $mat->item_id }}">
                        </td>
                        <td class="px-2 py-1.5"><input name="items[{{ $idx }}][sisa_baik]" type="number" min="0" value="{{ $mat->sisa_baik }}" class="w-full rounded border border-slate-300 px-2 py-1 text-right tabular-nums"></td>
                        <td class="px-2 py-1.5"><input name="items[{{ $idx }}][sisa_rusak]" type="number" min="0" value="{{ $mat->sisa_rusak }}" class="w-full rounded border border-slate-300 px-2 py-1 text-right tabular-nums"></td>
                        <td class="px-2 py-1.5"><input name="items[{{ $idx }}][sisa_usang]" type="number" min="0" value="{{ $mat->sisa_usang }}" class="w-full rounded border border-slate-300 px-2 py-1 text-right tabular-nums"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div>
            <label class="block text-xs font-medium text-slate-700">Barang *</label>
            <select name="item_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach($allItems as $it)
                <option value="{{ $it->id }}">{{ $it->nama }} ({{ $it->spek }}, {{ $it->unit?->simbol }})</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Kondisi Baik</label><input name="sisa_baik" type="number" min="0" value="0" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm tabular-nums"></div>
            <div><label class="block text-xs font-medium text-slate-700">Kondisi Rusak</label><input name="sisa_rusak" type="number" min="0" value="0" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm tabular-nums"></div>
            <div><label class="block text-xs font-medium text-slate-700">Kondisi Usang</label><input name="sisa_usang" type="number" min="0" value="0" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm tabular-nums"></div>
        </div>
        @endif
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Kajur / Instruktur</label><select name="kajur_name" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option>Nur Tri Anggraini, S.Pd.</option>@foreach($kajurs as $k)<option>{{ $k->nama }}</option>@endforeach
                </select></div>
            <div><label class="block text-xs font-medium text-slate-700">Operator BMN</label><select name="bmn_operator_name" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option>Debi Hartanti, S.Pd.</option>@foreach($bmnOperators as $b)<option>{{ $b->nama }}</option>@endforeach
                </select></div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-sisa-bahan" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Sisa Bahan</button>
        </div>
    </form>
</x-modal>
@endsection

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
                        return {
                            nama: cols[1] || '',
                            spek: cols[2] || '',
                            qty: parseInt(cols[3], 10) || 1,
                            satuan: cols[4] || ''
                        };
                    }
                    if (cols.length >= 3 && /^\d+$/.test(cols[2] || '')) {
                        return {
                            nama: cols[0] || '',
                            spek: cols[1] || '',
                            qty: parseInt(cols[2], 10) || 1,
                            satuan: cols[3] || ''
                        };
                    }
                    return {
                        nama: cols[0] || '',
                        spek: '',
                        qty: parseInt(cols[1], 10) || 1,
                        satuan: cols[2] || ''
                    };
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