@extends('layouts.app')

@section('title', 'Catat Pengambilan Barang')
@section('page-title', 'Pengambilan Barang / Buat Baru')

@section('content')
<div class="space-y-6">
    <x-page-header title="Formulir Pengambilan Barang" description="Setiap pengambilan harus terhubung dengan permintaan asal. Jumlah diambil tidak boleh melebihi sisa permintaan maupun stok tersedia.">
        <x-slot:actions>
            <a href="{{ route('issues.index') }}" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700">&larr; Kembali</a>
        </x-slot:actions>
    </x-page-header>

    <form class="space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-4 text-sm font-bold text-slate-900">Informasi Pengambilan</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Nomor Pengambilan</label>
                    <input type="text" value="ISS-2026-0032" readonly class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Tanggal Pengambilan *</label>
                    <input type="date" value="2026-12-07" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Pilih Permintaan Asal *</label>
                    <select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-semibold">
                        <option selected>{{ $requestCode ?? 'REQ-2026-0038' }} — Las SMAW 3G (Sisa: 30 kg)</option>
                        <option>REQ-2026-0037 — Instalasi Listrik Bangunan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Pemohon</label>
                    <input type="text" value="Andi Pratama, S.T. (Teknik Las)" readonly class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Petugas Gudang *</label>
                    <select class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option>Siti Rahmawati, A.Md</option>
                        <option>Budi Santoso, S.Kom</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Penerima Barang *</label>
                    <input type="text" value="Andi Pratama, S.T." class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <!-- Detail Validasi Stok & Sisa Permintaan -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-3 text-sm font-bold text-slate-900">Barang yang Dikeluarkan</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Barang</th>
                            <th class="px-4 py-3">Diminta</th>
                            <th class="px-4 py-3">Sudah Diambil</th>
                            <th class="px-4 py-3">Sisa Permintaan</th>
                            <th class="px-4 py-3">Stok Tersedia</th>
                            <th class="px-4 py-3 w-36">Ambil Saat Ini *</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="px-4 py-3.5 font-semibold">Elektroda Las E6013 2.6mm (kg)</td>
                            <td class="px-4 py-3.5">100</td>
                            <td class="px-4 py-3.5 text-slate-500">70</td>
                            <td class="px-4 py-3.5 font-bold text-amber-700">30</td>
                            <td class="px-4 py-3.5 font-semibold text-emerald-700">135</td>
                            <td class="px-4 py-3.5">
                                <input type="number" min="0" max="30" value="30" class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-sm font-bold text-slate-900 focus:border-brand-500 focus:outline-none">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Unggah Dokumentasi Pengambilan (Foto / PDF)</label>
                    <input type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1.5 block w-full rounded-xl border border-slate-200 p-2 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-brand-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Keterangan Pengambilan</label>
                    <input type="text" placeholder="Pelunasan sisa permintaan REQ-2026-0038" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('issues.index') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-xs font-semibold text-slate-700">Batal</a>
            <button type="button" data-demo-action="Transaksi pengambilan diposting! Stok berkurang 30 kg & status permintaan menjadi Selesai."
                    class="rounded-xl bg-brand-600 px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-brand-700">
                Simpan &amp; Posting Pengambilan
            </button>
        </div>
    </form>
</div>
@endsection
