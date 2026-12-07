@extends('layouts.app')

@section('title', 'Manajemen Stok')
@section('page-title', 'Manajemen Stok')

@section('content')
<div class="space-y-6">
    <x-page-header title="Pemantauan Stok Gudang" description="Stok akhir = Stok awal + Total masuk (diposting) &minus; Total keluar (diposting) + Penyesuaian sah.">
        <x-slot:actions>
            <button type="button" data-modal-open="modal-saldo-awal"
                    class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                Input Saldo Awal
            </button>
            <button type="button" data-modal-open="modal-penyesuaian-stok"
                    class="rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                + Penyesuaian Stok
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- Filter -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <input type="text" placeholder="Cari kode atau nama barang..." class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
            <select class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700">
                <option value="">Semua Kategori</option>
                <option>Bahan Las &amp; Fabrikasi</option>
                <option>Komponen Listrik</option>
                <option>Tekstil &amp; Busana</option>
            </select>
            <select class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm text-slate-700">
                <option value="">Semua Lokasi Gudang</option>
                <option>Gudang Utama BBPVP</option>
                <option>Ruang Penyimpanan Bahan Las</option>
                <option>Rak Komponen Listrik &amp; Otomasi</option>
            </select>
        </div>
    </div>

    <!-- Tabel Stok -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Kode &amp; Nama Barang</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Lokasi Gudang</th>
                        <th class="px-5 py-3 text-right">Total Masuk</th>
                        <th class="px-5 py-3 text-right">Total Keluar</th>
                        <th class="px-5 py-3 text-right">Saldo Stok</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach([
                        ['kode' => 'BRG-LAS-001', 'nama' => 'Elektroda Las E6013 2.6mm', 'satuan' => 'kg', 'kat' => 'Bahan Las & Fabrikasi', 'lok' => 'Ruang Bahan Las', 'masuk' => 280, 'keluar' => 145, 'saldo' => 135],
                        ['kode' => 'BRG-LAS-002', 'nama' => 'Pelat Baja Mild Steel 6mm', 'satuan' => 'lembar', 'kat' => 'Bahan Las & Fabrikasi', 'lok' => 'Ruang Bahan Las', 'masuk' => 160, 'keluar' => 95, 'saldo' => 65],
                        ['kode' => 'BRG-ELK-014', 'nama' => 'Kabel NYM 3x2.5mm', 'satuan' => 'meter', 'kat' => 'Komponen Listrik', 'lok' => 'Rak Komponen Listrik', 'masuk' => 500, 'keluar' => 120, 'saldo' => 380],
                        ['kode' => 'BRG-ELK-021', 'nama' => 'MCB 1 Phase 10A', 'satuan' => 'buah', 'kat' => 'Komponen Listrik', 'lok' => 'Rak Komponen Listrik', 'masuk' => 90, 'keluar' => 82, 'saldo' => 8],
                    ] as $s)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-3.5">
                                <span class="block font-mono text-xs font-semibold text-brand-700">{{ $s['kode'] }}</span>
                                <span class="font-semibold text-slate-900">{{ $s['nama'] }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $s['kat'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-600">{{ $s['lok'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right text-emerald-700 font-medium">+{{ $s['masuk'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right text-rose-600 font-medium">-{{ $s['keluar'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <span class="rounded-lg px-2.5 py-1 text-xs font-bold {{ $s['saldo'] <= 10 ? 'bg-amber-50 text-amber-800' : 'bg-slate-100 text-slate-900' }}">
                                    {{ $s['saldo'] }} {{ $s['satuan'] }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <a href="{{ route('stocks.card', ['code' => $s['kode']]) }}"
                                   class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700">
                                    Kartu Stok
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :from="1" :to="4" :total="148" />
    </div>
</div>

<!-- Modal Saldo Awal -->
<x-modal id="modal-saldo-awal" title="Input Saldo Awal Barang">
    <form class="space-y-4">
        <x-alert type="info">Digunakan untuk mencatat saldo awal stok yang sah saat sistem mulai digunakan.</x-alert>
        <div><label class="block text-xs font-semibold text-slate-700">Barang *</label><select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"><option>BRG-LAS-001 — Elektroda Las E6013 2.6mm</option></select></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-700">Lokasi Gudang</label><select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"><option>Ruang Bahan Las</option></select></div>
            <div><label class="block text-xs font-semibold text-slate-700">Jumlah Saldo Awal *</label><input type="number" min="0" value="25" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-saldo-awal" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
            <button type="button" data-demo-action="Saldo awal berhasil dicatat ke Kartu Stok (simulasi UI)." data-close-modal="modal-saldo-awal" class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white">Simpan Saldo Awal</button>
        </div>
    </form>
</x-modal>

<!-- Modal Penyesuaian Stok -->
<x-modal id="modal-penyesuaian-stok" title="Penyesuaian Stok (Stock Opname / Koreksi)">
    <form class="space-y-4">
        <div><label class="block text-xs font-semibold text-slate-700">Barang *</label><select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"><option>BRG-LAS-001 — Elektroda Las E6013 2.6mm</option></select></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-700">Jenis Penyesuaian *</label><select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"><option>Penambahan (+)</option><option>Pengurangan (-)</option></select></div>
            <div><label class="block text-xs font-semibold text-slate-700">Jumlah *</label><input type="number" min="1" value="5" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-semibold text-slate-700">Alasan / Referensi Opname *</label><textarea rows="2" placeholder="Hasil stock opname berkala atau barang rusak" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea></div>
        <div class="flex justify-end gap-2">
            <button type="button" data-modal-close="modal-penyesuaian-stok" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
            <button type="button" data-demo-action="Penyesuaian stok berhasil diposting (validasi stok tidak negatif)." data-close-modal="modal-penyesuaian-stok" class="rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white">Posting Penyesuaian</button>
        </div>
    </form>
</x-modal>
@endsection
