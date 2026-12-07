@extends('layouts.app')

@section('title', 'Ajukan Permintaan Barang')
@section('page-title', 'Permintaan Barang / Ajukan Baru')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <x-page-header title="Ajukan Permintaan Barang" description="Isi daftar barang yang dibutuhkan dan cek langsung stok yang tersedia di gudang.">
        <x-slot:actions>
            <a href="{{ route('requests.index') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">&larr; Kembali</a>
        </x-slot:actions>
    </x-page-header>

    <form class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <!-- Bagian 1: Informasi Pemohon -->
        <div class="p-6 space-y-4">
            <h3 class="text-sm font-semibold text-slate-900">Informasi Pemohon &amp; Keperluan</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600">Nomor Permintaan</label>
                    <input type="text" value="REQ-2026-0039" readonly class="mt-1.5 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm tabular-nums text-slate-600">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Tanggal Permintaan *</label>
                    <input type="date" value="2026-12-07" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Keperluan Untuk *</label>
                    <select id="jenis-permintaan" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="pelatihan">Kegiatan Pelatihan</option>
                        <option value="umum">Keperluan Umum (Non-Pelatihan)</option>
                    </select>
                </div>
                <div id="kegiatan-wrapper">
                    <label class="block text-xs font-medium text-slate-600">Kegiatan Pelatihan *</label>
                    <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option>PLT-2026-014 — Las SMAW 3G Angkatan II</option>
                        <option>PLT-2026-015 — Instalasi Listrik Bangunan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Nama Pemohon *</label>
                    <input type="text" value="Andi Pratama, S.T." class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600">Bagian / Kejuruan *</label>
                    <input type="text" value="Kejuruan Teknik Las" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-medium text-slate-600">Catatan Keperluan *</label>
                    <input type="text" placeholder="Contoh: Pengambilan bahan praktik minggu ke-2" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Bagian 2: Barang Diminta -->
        <div class="border-t border-slate-100 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Barang yang Diminta</h3>
                    <p class="text-xs text-slate-400">Jika stok gudang kurang, pengambilan tetap bisa dilakukan bertahap.</p>
                </div>
                <button type="button" id="add-request-row" class="text-xs font-medium text-brand-600 hover:underline">+ Tambah Baris</button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                        <tr>
                            <th class="px-3 py-2.5">Barang</th>
                            <th class="px-3 py-2.5">Stok Gudang</th>
                            <th class="px-3 py-2.5 w-28">Jumlah</th>
                            <th class="px-3 py-2.5">Catatan</th>
                            <th class="px-3 py-2.5 w-14"></th>
                        </tr>
                    </thead>
                    <tbody id="request-items-body" class="divide-y divide-slate-100">
                        <tr>
                            <td class="py-2.5 pr-3">
                                <select class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    <option>BRG-LAS-001 — Elektroda Las E6013 2.6mm (kg)</option>
                                    <option>BRG-LAS-002 — Pelat Baja Mild Steel 6mm (lembar)</option>
                                    <option>BRG-ELK-014 — Kabel NYM 3x2.5mm (meter)</option>
                                </select>
                            </td>
                            <td class="py-2.5 pr-3 whitespace-nowrap tabular-nums font-medium text-emerald-700">135 kg</td>
                            <td class="py-2.5 pr-3"><input type="number" min="1" value="30" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none"></td>
                            <td class="py-2.5 pr-3"><input type="text" placeholder="Opsional" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none"></td>
                            <td class="py-2.5 text-right"><button type="button" class="remove-req-row text-xs font-medium text-rose-600 hover:underline">Hapus</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Aksi -->
        <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-slate-100 bg-slate-50/60 px-6 py-4">
            <a href="{{ route('requests.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="button" data-demo-action="Permintaan disimpan sebagai Draft (belum dikirim ke gudang)." class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Simpan Draft</button>
            <button type="button" data-demo-action="Permintaan barang berhasil diajukan ke petugas gudang." class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Kirim Permintaan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const jenisSelect = document.getElementById('jenis-permintaan');
    const kegiatanWrap = document.getElementById('kegiatan-wrapper');
    jenisSelect?.addEventListener('change', () => {
        kegiatanWrap?.classList.toggle('hidden', jenisSelect.value === 'umum');
    });

    document.getElementById('add-request-row')?.addEventListener('click', () => {
        const tbody = document.getElementById('request-items-body');
        if (!tbody || !tbody.firstElementChild) return;
        const clone = tbody.firstElementChild.cloneNode(true);
        clone.querySelectorAll('.custom-select-wrapper').forEach((wrap) => {
            const select = wrap.querySelector('select');
            if (select) {
                select.classList.remove('hidden');
                delete select.dataset.customSelect;
                select.selectedIndex = 0;
                wrap.replaceWith(select);
            }
        });
        tbody.appendChild(clone);
        window.enhanceSelects?.(clone);
    });

    document.getElementById('request-items-body')?.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-req-row')) {
            const tbody = document.getElementById('request-items-body');
            if (tbody && tbody.children.length > 1) {
                e.target.closest('tr')?.remove();
            }
        }
    });
</script>
@endpush
