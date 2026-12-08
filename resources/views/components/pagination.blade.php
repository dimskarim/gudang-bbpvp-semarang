@props(['perPage' => 20, 'target' => null, 'from' => 1, 'to' => 20, 'total' => 0])

<div data-pagination
     data-per-page="{{ $perPage }}"
     @if($target) data-pagination-target="{{ $target }}" @endif
     class="flex flex-col gap-3 border-t border-slate-100 px-5 py-3 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between print:hidden">
    <p data-pagination-info>
        Menampilkan <span class="font-medium text-slate-700">{{ $from }}-{{ $to }}</span> dari <span class="font-medium text-slate-700">{{ $total }}</span> data
    </p>
    <div data-pagination-buttons class="inline-flex flex-wrap items-center gap-1.5">
        <button type="button" disabled class="inline-flex h-8 items-center gap-1 rounded-lg border border-slate-200 bg-slate-50/70 px-2.5 text-xs font-medium text-slate-300 cursor-not-allowed">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
            <span>Sebelumnya</span>
        </button>
        <button type="button" class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg bg-gradient-to-b from-brand-500 to-brand-600 px-2.5 text-xs font-semibold tabular-nums text-white shadow-sm shadow-brand-600/25">1</button>
        <button type="button" disabled class="inline-flex h-8 items-center gap-1 rounded-lg border border-slate-200 bg-slate-50/70 px-2.5 text-xs font-medium text-slate-300 cursor-not-allowed">
            <span>Berikutnya</span>
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
        </button>
    </div>
</div>
