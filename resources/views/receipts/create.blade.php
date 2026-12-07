@extends('layouts.app')

@section('title', 'Buat Penerimaan Barang')
@section('page-title', 'Penerimaan Barang / Buat Baru')

@section('content')
<div class="space-y-6">
    <x-page-header title="Formulir Penerimaan Barang" description="Transaksi berstatus Draft belum menambah stok hingga Anda menekan tombol Simpan &amp; Posting.">
        <x-slot:actions>
            <a href="{{ route('receipts.index') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">&larr; Kembali</a>
        </x-slot:actions>
    </x-page-header>

    <form class="space-y-6">
        <!-- Informasi Transaksi -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-4 text-sm font-bold text-slate-900">Informasi Transaksi Penerimaan</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Nomor Penerimaan *</label>
                    <input type="text" value="RCV-2026-0025" readonly class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-sm text-slate-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Tanggal Penerimaan *</label>
                    <input type="date" value="2026-12-07" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Penyedia *</label>
                    <select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option>CV Sumber Teknik Jaya</option>
                        <option>PT Baja Pratama Mandiri</option>
                        <option>PT Kabel Nusantara</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">No. Surat Pesanan / Referensi</label>
                    <input type="text" placeholder="SP-089/BBPVP/XII/2026" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Petugas Penerima *</label>
                    <select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option>Siti Rahmawati, A.Md</option>
                        <option>Budi Santoso, S.Kom</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Lokasi Gudang *</label>
                    <select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option>Gudang Utama BBPVP</option>
                        <option>Ruang Penyimpanan Bahan Las</option>
                        <option>Rak Komponen Listrik &amp; Otomasi</option>
                    </select>
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-semibold text-slate-700">Keterangan</label>
                    <input type="text" placeholder="Catatan pengiriman atau kondisi umum barang" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <!-- Daftar Barang Diterima -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Barang yang Diterima</h3>
                    <p class="text-xs text-slate-500">Barang harus terdaftar pada Master Data dan jumlah diterima &gt; 0.</p>
                </div>
                <button type="button" id="add-receipt-row"
                        class="rounded-xl border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 hover:bg-brand-100">
                    + Tambah Baris Barang
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-3 py-2.5">Barang</th>
                            <th class="px-3 py-2.5">Satuan</th>
                            <th class="px-3 py-2.5 w-28">Jumlah</th>
                            <th class="px-3 py-2.5 w-40">Harga Satuan (Opsional)</th>
                            <th class="px-3 py-2.5">Kondisi Barang</th>
                            <th class="px-3 py-2.5 w-16 text-right">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="receipt-items-body" class="divide-y divide-slate-100">
                        <tr>
                            <td class="p-2.5">
                                <select class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs">
                                    <option>BRG-LAS-001 — Elektroda Las E6013 2.6mm</option>
                                    <option>BRG-LAS-002 — Pelat Baja Mild Steel 6mm</option>
                                    <option>BRG-ELK-014 — Kabel NYM 3x2.5mm</option>
                                </select>
                            </td>
                            <td class="p-2.5 text-xs text-slate-600">kg</td>
                            <td class="p-2.5"><input type="number" min="1" value="50" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs"></td>
                            <td class="p-2.5"><input type="number" min="0" placeholder="Rp 0" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs"></td>
                            <td class="p-2.5"><input type="text" value="Baik, kemasan tersegel" class="w-full rounded-xl border border-slate-300 px-2.5 py-2 text-xs"></td>
                            <td class="p-2.5 text-right"><button type="button" class="remove-row text-xs font-semibold text-rose-600 hover:underline">Hapus</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Upload Dokumen Pendukung Awal -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-3 text-sm font-bold text-slate-900">Dokumen Pendukung Penerimaan (Opsional saat Draft)</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach(['Surat Pesanan', 'Faktur Pengiriman', 'Dokumentasi Pengiriman', 'BAHP Gudang'] as $docLabel)
                    <div class="rounded-xl border border-dashed border-slate-300 p-3.5">
                        <p class="text-xs font-semibold text-slate-700">{{ $docLabel }}</p>
                        <input type="file" accept=".pdf,.jpg,.jpeg,.png,.xlsx" class="mt-2 block w-full text-[11px] text-slate-500 file:mr-2 file:rounded-lg file:border-0 file:bg-slate-100 file:px-2.5 file:py-1 file:text-[11px] file:font-semibold">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('receipts.index') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-xs font-semibold text-slate-700">Batal</a>
            <button type="button" data-demo-action="Transaksi penerimaan disimpan sebagai Draft (stok belum bertambah)."
                    class="rounded-xl border border-brand-200 bg-brand-50 px-5 py-2.5 text-xs font-semibold text-brand-700 hover:bg-brand-100">
                Simpan sebagai Draft
            </button>
            <button type="button" data-demo-action="Transaksi penerimaan berhasil diposting! Stok gudang bertambah sesuai jumlah aktual."
                    class="rounded-xl bg-brand-600 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                Simpan &amp; Posting Stok
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('add-receipt-row')?.addEventListener('click', () => {
        const tbody = document.getElementById('receipt-items-body');
        if (!tbody || !tbody.firstElementChild) return;
        const clone = tbody.firstElementChild.cloneNode(true);
        clone.querySelectorAll('input').forEach((input) => {
            input.value = input.type === 'number' && input.min === '1' ? '1' : '';
        });
        tbody.appendChild(clone);
    });

    document.getElementById('receipt-items-body')?.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-row')) {
            const tbody = document.getElementById('receipt-items-body');
            if (tbody && tbody.children.length > 1) {
                e.target.closest('tr')?.remove();
            }
        }
    });
</script>
@endpush
