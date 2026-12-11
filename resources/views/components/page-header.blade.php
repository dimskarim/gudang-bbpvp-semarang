@props(['title', 'description' => null, 'center' => false])

<div class="flex flex-col gap-3 {{ $center ? 'items-center text-center' : 'sm:flex-row sm:items-center sm:justify-between' }}">
    <div>
        <h2 class="text-lg font-bold tracking-tight text-slate-900 sm:text-xl">{{ $title }}</h2>
        @if($description)
            <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
        @endif
    </div>
    @if(isset($actions))
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
