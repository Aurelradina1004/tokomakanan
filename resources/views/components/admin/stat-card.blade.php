@props([
    'title',
    'value' => 0,
    'subtitle' => null,
    'icon' => null,
])

<div class="rounded-3xl border border-rose-100/60 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-400 dark:text-slate-500">{{ $title }}</p>
            <p class="mt-2 text-3xl font-bold text-slate-800 dark:text-white">{{ $value }}</p>
            @if ($subtitle)
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-300">{{ $subtitle }}</p>
            @endif
        </div>
        @if ($icon)
            <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-rose-100 text-rose-500 dark:bg-slate-800 text-lg font-semibold">
                {{ $icon }}
            </div>
        @endif
    </div>
</div>
