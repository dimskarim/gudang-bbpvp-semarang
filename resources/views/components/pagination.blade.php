@props(['from' => 1, 'to' => 10, 'total' => 24])

<div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-3.5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
    <p>Menampilkan <span class="font-semibold text-slate-700">{{ $from }}&ndash;{{ $to }}</span> dari <span class="font-semibold text-slate-700">{{ $total }}</span> data</p>
    <div class="inline-flex items-center gap-1">
        <button type="button" disabled class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-slate-400">Sebelumnya</button>
        <button type="button" class="rounded-lg border border-brand-600 bg-brand-600 px-2.5 py-1 font-semibold text-white">1</button>
        <button type="button" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 font-medium text-slate-700 hover:bg-slate-50">2</button>
        <button type="button" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 font-medium text-slate-700 hover:bg-slate-50">3</button>
        <button type="button" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 font-medium text-slate-700 hover:bg-slate-50">Berikutnya</button>
    </div>
</div>
