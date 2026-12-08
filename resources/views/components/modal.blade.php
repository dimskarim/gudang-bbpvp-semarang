@props(['id', 'title', 'maxWidth' => 'max-w-lg'])

<div id="{{ $id }}"
     class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-slate-900/50 p-4 backdrop-blur-sm"
     role="dialog"
     aria-modal="true"
     aria-labelledby="{{ $id }}-title">
    <div class="w-full {{ $maxWidth }} overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl" data-modal-panel>
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h3 id="{{ $id }}-title" class="text-base font-semibold text-slate-900">{{ $title }}</h3>
            <button type="button"
                    data-modal-close="{{ $id }}"
                    class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600"
                    aria-label="Tutup modal">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-6">
            {{ $slot }}
        </div>
    </div>
</div>
