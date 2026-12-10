@extends('layouts.app')

@section('title', 'Catatan Aktivitas')
@section('page-title', 'Pengaturan / Catatan Aktivitas')

@section('content')
<div class="space-y-6">
    <x-page-header title="Catatan Aktivitas (Audit Trail)" description="Riwayat otomatis aktivitas penting: login, perubahan data, posting transaksi, dan unggah dokumen." />

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between" data-filter-container="audit-table-body">
            <input id="filter-audit-search" data-filter-search type="text" placeholder="Cari pengguna atau transaksi..."
                   class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:max-w-xs">

            <div class="flex flex-wrap items-center gap-2.5">
                <select id="filter-audit-modul" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Bagian</option>
                    <option value="Autentikasi">Login / Autentikasi</option>
                    <option value="Permintaan Barang">Permintaan Barang</option>
                    <option value="Pengambilan Barang">Pengambilan Barang</option>
                    <option value="Barang Masuk">Barang Masuk</option>
                    <option value="Dokumen Administrasi">Dokumen Administrasi</option>
                </select>
                <select id="filter-audit-aksi" data-filter-select class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Semua Aktivitas</option>
                    <option value="Login">Login</option>
                    <option value="Posting">Posting Transaksi</option>
                    <option value="Upload">Upload Dokumen</option>
                    <option value="Perubahan">Perubahan</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Waktu</th>
                        <th class="px-5 py-3">Pengguna</th>
                        <th class="px-5 py-3">Aktivitas</th>
                        <th class="px-5 py-3">Keterangan</th>
                        <th class="px-5 py-3 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody id="audit-table-body" class="divide-y divide-slate-100">
                    @foreach($logs as $log)
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-500">{{ optional($log->created_at)->format('d M Y H:i:s') }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900">{{ $log->user_name }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <p class="text-slate-800">{{ $log->action }}</p>
                                <p class="text-xs text-slate-400">{{ $log->module }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $log->description }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <button type="button"
                                        data-audit-before="{{ json_encode($log->before_data) }}"
                                        data-audit-after="{{ json_encode($log->after_data) }}"
                                        data-audit-desc="{{ $log->description }}"
                                        class="audit-detail-btn text-xs font-medium text-brand-600 hover:underline">Lihat Perubahan</button>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada catatan aktivitas yang cocok.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-pagination target="audit-table-body" :perPage="20" :from="1" :to="min(20, $logs->count())" :total="$logs->count()" />
    </div>
</div>

<x-modal id="modal-audit-detail" title="Perbandingan Data Lama vs Data Baru" maxWidth="max-w-xl">
    <div class="space-y-4 text-xs">
        <p id="audit-modal-desc" class="text-slate-600 font-medium"></p>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="rounded-lg border border-rose-200 bg-rose-50/50 p-3">
                <p class="font-semibold text-rose-800 mb-1.5">Data Sebelumnya</p>
                <pre id="audit-modal-before" class="overflow-x-auto font-sans text-xs text-rose-900">-</pre>
            </div>
            <div class="rounded-lg border border-emerald-200 bg-emerald-50/50 p-3">
                <p class="font-semibold text-emerald-800 mb-1.5">Data Sesudahnya</p>
                <pre id="audit-modal-after" class="overflow-x-auto font-sans text-xs text-emerald-900">-</pre>
            </div>
        </div>
        <div class="flex justify-end">
            <button type="button" data-modal-close="modal-audit-detail" class="btn btn-secondary">Tutup</button>
        </div>
    </div>
</x-modal>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.audit-detail-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('modal-audit-detail');
            const before = JSON.parse(btn.dataset.auditBefore || 'null');
            const after = JSON.parse(btn.dataset.auditAfter || 'null');
            document.getElementById('audit-modal-desc').textContent = btn.dataset.auditDesc || '';
            document.getElementById('audit-modal-before').textContent = before ? JSON.stringify(before, null, 2) : 'Tidak ada snapshot sebelum.';
            document.getElementById('audit-modal-after').textContent = after ? JSON.stringify(after, null, 2) : 'Tidak ada snapshot sesudah.';
            modal?.classList.remove('hidden');
            modal?.classList.add('flex');
        });
    });
</script>
@endpush
