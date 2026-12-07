@extends('layouts.app')

@section('title', 'Rencana Bahan Pelatihan')
@section('page-title', 'Rencana Bahan Pelatihan')

@section('content')
<div class="space-y-6">
    <x-page-header title="Rencana Bahan Pelatihan" description="Catat perkiraan kebutuhan bahan tiap pelatihan. Pencatatan ini belum mengurangi stok fisik gudang.">
        <x-slot:actions>
            <button type="button" data-print-page class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 print:hidden">
                Cetak
            </button>
            <button type="button" data-modal-open="modal-kebutuhan-bahan"
                    class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-brand-700 print:hidden">
                + Tambah Bahan
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- 1 Card Terpadu: Pilih Kegiatan, Cari, Tabel -->
    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between print:hidden" data-filter-container="materials-table-body">
            <div class="flex flex-wrap items-center gap-2.5">
                <select id="select-pelatihan" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700">
                    <option value="PLT-2026-014">PLT-2026-014 — Las SMAW 3G Angkatan II</option>
                    <option value="PLT-2026-015">PLT-2026-015 — Instalasi Listrik Bangunan</option>
                    <option value="PLT-2026-011">PLT-2026-011 — Tata Busana Menjahit Dasar</option>
                </select>
                <input data-filter-search type="text" placeholder="Cari nama barang..."
                       class="w-full rounded-lg border border-slate-200 px-3.5 py-2 text-sm placeholder-slate-400 focus:border-brand-500 focus:outline-none sm:w-56">
            </div>

            <a id="link-kartu-kegiatan" href="{{ route('training-materials.card-activity', ['code' => 'PLT-2026-014']) }}"
               class="text-xs font-medium text-brand-600 hover:underline">
                Lihat Kartu Bahan Kegiatan &rarr;
            </a>
        </div>

        <div class="border-b border-slate-100 bg-slate-50/40 px-5 py-3 text-xs text-slate-500">
            <span id="info-pelatihan">Kejuruan Teknik Las &bull; Penanggung Jawab: Andi Pratama, S.T.</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/70 text-left text-xs font-medium text-slate-500">
                    <tr>
                        <th class="w-16 px-5 py-3">Nomor</th>
                        <th class="px-5 py-3">Nama Barang</th>
                        <th class="px-5 py-3">Rencana</th>
                        <th class="px-5 py-3">Sisa Kebutuhan</th>
                        <th class="px-5 py-3 text-right print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody id="materials-table-body" class="divide-y divide-slate-100">
                    @foreach([
                        ['kode' => 'BRG-LAS-001', 'nama' => 'Elektroda Las E6013 2.6mm', 'satuan' => 'kg', 'butuh' => 100, 'ambil' => 70, 'ket' => 'Praktik posisi 3G'],
                        ['kode' => 'BRG-LAS-002', 'nama' => 'Pelat Baja Mild Steel 6mm', 'satuan' => 'lembar', 'butuh' => 80, 'ambil' => 60, 'ket' => 'Material uji kompetensi'],
                        ['kode' => 'BRG-LAS-007', 'nama' => 'Batu Gerinda Potong 4 Inch', 'satuan' => 'buah', 'butuh' => 50, 'ambil' => 50, 'ket' => 'Terpenuhi seluruhnya'],
                    ] as $row)
                        @php $sisa = $row['butuh'] - $row['ambil']; @endphp
                        <tr data-filter-row class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5 font-medium tabular-nums text-slate-700">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('training-materials.card-item', ['code' => $row['kode']]) }}" class="font-medium text-slate-900 hover:text-brand-600">{{ $row['nama'] }}</a>
                                <p class="text-xs text-slate-400">{{ $row['ket'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-slate-700">{{ $row['butuh'] }} {{ $row['satuan'] }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="font-semibold tabular-nums {{ $sisa > 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                                    {{ $sisa }} {{ $row['satuan'] }}
                                </span>
                                <span class="block text-xs text-slate-400">{{ $row['ambil'] }} {{ $row['satuan'] }} sudah diambil</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-3 print:hidden">
                                <a href="{{ route('training-materials.card-item', ['code' => $row['kode']]) }}" class="text-xs font-medium text-slate-500 hover:text-slate-900">Pemakaian</a>
                                <button type="button" data-modal-open="modal-kebutuhan-bahan" class="text-xs font-medium text-brand-600 hover:underline">Ubah</button>
                            </td>
                        </tr>
                    @endforeach
                    <tr data-filter-empty class="hidden">
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada barang yang cocok.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="modal-kebutuhan-bahan" title="Tambah / Ubah Rencana Bahan">
    <form class="space-y-4">
        <div>
            <label class="block text-xs font-medium text-slate-700">Kegiatan Pelatihan *</label>
            <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option>PLT-2026-014 — Las SMAW 3G Angkatan II</option>
                <option>PLT-2026-015 — Instalasi Listrik Bangunan</option>
                <option>PLT-2026-011 — Tata Busana Menjahit Dasar</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-700">Barang *</label>
            <select class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option>BRG-LAS-001 — Elektroda Las E6013 2.6mm (kg)</option>
                <option>BRG-LAS-002 — Pelat Baja Mild Steel 6mm (lembar)</option>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-medium text-slate-700">Jumlah Dibutuhkan *</label><input type="number" min="1" value="100" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs font-medium text-slate-700">Tanggal Dicatat</label><input type="date" value="2026-12-07" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        </div>
        <div><label class="block text-xs font-medium text-slate-700">Keterangan (Opsional)</label><input type="text" placeholder="Contoh: Untuk praktik minggu 1-3" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-kebutuhan-bahan" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600">Batal</button>
            <button type="button" data-demo-action="Rencana kebutuhan bahan disimpan (stok gudang tidak berkurang)." data-close-modal="modal-kebutuhan-bahan" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white">Simpan</button>
        </div>
    </form>
</x-modal>
@endsection

@push('scripts')
<script>
    const pelatihanSelect = document.getElementById('select-pelatihan');
    const infoPelatihan = document.getElementById('info-pelatihan');
    const linkKartu = document.getElementById('link-kartu-kegiatan');
    const baseKartuUrl = @json(route('training-materials.card-activity', ['code' => '__CODE__']));

    const pelatihanMeta = {
        'PLT-2026-014': 'Kejuruan Teknik Las • Penanggung Jawab: Andi Pratama, S.T.',
        'PLT-2026-015': 'Kejuruan Teknik Listrik • Penanggung Jawab: Rudi Hartono, S.T.',
        'PLT-2026-011': 'Kejuruan Fashion Technology • Penanggung Jawab: Dewi Lestari, S.Pd',
    };

    pelatihanSelect?.addEventListener('change', () => {
        const code = pelatihanSelect.value;
        if (infoPelatihan && pelatihanMeta[code]) {
            infoPelatihan.textContent = pelatihanMeta[code];
        }
        if (linkKartu) {
            linkKartu.href = baseKartuUrl.replace('__CODE__', code);
        }
    });
</script>
@endpush
