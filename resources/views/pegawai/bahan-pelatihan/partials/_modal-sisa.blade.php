<x-modal id="modal-sisa-bahan" title="Laporan Sisa Bahan Pelatihan (Form 4)" maxWidth="max-w-3xl">
    <form method="POST" action="{{ route('training-materials.store-remaining') }}" class="space-y-4">
        @csrf
        <p class="text-xs text-slate-500">Catat sisa fisik bahan setelah pelatihan berakhir beserta kondisi barangnya sekaligus untuk laporan Operator BMN.</p>
        <input type="hidden" name="activity_id" value="{{ $defaultActivity?->id ?? $activities->first()?->id }}">
        @if($materials->isNotEmpty())
        <div class="max-h-[45vh] overflow-auto rounded-lg border border-slate-200">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="sticky top-0 z-10 bg-slate-50 text-left text-xs font-semibold text-slate-500">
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
            <div>
                <label class="block text-xs font-medium text-slate-700">Kajur / Instruktur</label>
                <select name="kajur_name" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option>Nur Tri Anggraini, S.Pd.</option>
                    @foreach($kajurs as $k)<option>{{ $k->nama }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700">Operator BMN</label>
                <select name="bmn_operator_name" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option>Debi Hartanti, S.Pd.</option>
                    @foreach($bmnOperators as $b)<option>{{ $b->nama }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" data-modal-close="modal-sisa-bahan" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Sisa Bahan</button>
        </div>
    </form>
</x-modal>
