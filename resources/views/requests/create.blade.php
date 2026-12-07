@extends('layouts.app')

@section('title', 'Buat Permintaan Barang')
@section('page-title', 'Permintaan Barang / Buat Baru')

@section('content')
<div class="space-y-6">
    <x-page-header title="Formulir Permintaan Barang" description="Pilih jenis permintaan (Kegiatan Pelatihan atau Umum) dan cek ketersediaan stok gudang secara langsung.">
        <x-slot:actions>
            <a href="{{ route('requests.index') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700">&larr; Kembali</a>
        </x-slot:actions>
    </x-page-header>

    <form class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-4 text-sm font-bold text-slate-900">Data Permintaan</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Nomor Permintaan</label>
                    <input type="text" value="REQ-2026-0039" readonly class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Tanggal Permintaan *</label>
                    <input type="date" value="2026-12-07" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Jenis Permintaan *</label>
                    <select id="jenis-permintaan" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="pelatihan">Untuk Kegiatan Pelatihan</option>
                        <option value="umum">Permintaan Umum (Non-Pelatihan)</option>
                    </select>
                </div>
                <div id="kegiatan-wrapper">
                    <label class="block text-xs font-semibold text-slate-700">Kegiatan Pelatihan Terkait *</label>
                    <select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option>PLT-2026-014 — Las SMAW 3G Angkatan II</option>
                        <option>PLT-2026-015 — Instalasi Listrik Bangunan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Pemohon *</label>
                    <input type="text" value="Andi Pratama, S.T." class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Bagian / Kejuruan *</label>
                    <input type="text" value="Kejuruan Teknik Las" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700">Keperluan &amp; Keterangan *</label>
                    <input type="text" placeholder="Contoh: Pengambilan bahan praktik minggu ke-2" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <!-- Daftar Barang Diminta -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Barang yang Diminta</h3>
                    <p class="text-xs text-slate-500">Jika stok gudang kurang dari permintaan, sistem tetap mengizinkan pemenuhan sebagian saat pengambilan.</p>
                </div>
                <button type="button" id="add-request-row" class="rounded-xl border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700">+ Tambah Barang</button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-3 py-2.5">Barang</th>
                            <th class="px-3 py-2.5">Stok Gudang Tersedia</th>
                            <th class="px-3 py-2.5 w-32">Jumlah Diminta</th>
                            <th class="px-3 py-2.5">Keterangan</th>
                            <th class="px-3 py-2.5 w-16 text-right">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="request-items-body" class="divide-y divide-slate-100">
                        <tr>
                            <td class="p-2.5">
                                <select class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                                    <option>BRG-LAS-001 — Elektroda Las E6013 2.6mm (kg)</option>
                                    <option>BRG-LAS-002 — Pelat Baja Mild Steel 6mm (lembar)</option>
                                    <option>BRG-ELK-014 — Kabel NYM 3x2.5mm (meter)</option>
                                </select>
                            </td>
                            <td class="p-2.5"><span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">135 kg tersedia</span></td>
                            <td class="p-2.5"><input type="number" min="1" value="30" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs"></td>
                            <td class="p-2.5"><input type="text" placeholder="Catatan item" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs"></td>
                            <td class="p-2.5 text-right"><button type="button" class="remove-req-row text-xs font-semibold text-rose-600 hover:underline">Hapus</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('requests.index') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-xs font-semibold text-slate-700">Batal</a>
            <button type="button" data-demo-action="Permintaan disimpan sebagai Draft." class="rounded-xl border border-brand-200 bg-brand-50 px-5 py-2.5 text-xs font-semibold text-brand-700">Simpan Draft</button>
            <button type="button" data-demo-action="Permintaan barang berhasil diajukan ke gudang (status: Diajukan)." class="rounded-xl bg-brand-600 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">Ajukan Permintaan</button>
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
        tbody.appendChild(clone);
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
