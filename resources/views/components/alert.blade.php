@props(['type' => 'info', 'title' => null])

@php
    $config = [
        'success' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
        'error' => 'bg-rose-50 border-rose-200 text-rose-800',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-800',
        'info' => 'bg-brand-50 border-brand-200 text-brand-800',
    ];
    $style = $config[$type] ?? $config['info'];
@endphp

<div {{ $attributes->merge(['class' => "rounded-xl border px-4 py-3 text-sm {$style}"]) }} role="alert">
    @if($title)
        <p class="font-semibold mb-0.5">{{ $title }}</p>
    @endif
    <div>{{ $slot }}</div>
</div>
