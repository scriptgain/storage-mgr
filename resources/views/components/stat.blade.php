@props(['label', 'value', 'icon' => null, 'trend' => null, 'trendColor' => 'success'])
@php
    $trendClasses = [
        'success' => 'text-emerald-600',
        'danger' => 'text-rose-600',
        'neutral' => 'text-slate-500',
    ][$trendColor] ?? 'text-slate-500';
@endphp
<div {{ $attributes->merge(['class' => 'ui-surface bg-white rounded-xl shadow-sm p-5']) }}>
    <div class="flex items-center gap-3">
        @if ($icon)
            {{-- A real border, not a ring. A ring is a box-shadow: it looks the
                 same but nothing checking for an edge can see one, and it
                 disappears entirely in forced-colors mode. --}}
            <span class="medallion medallion-sm">
                <x-icon :name="$icon" class="w-4 h-4" />
            </span>
        @endif
        <p class="text-sm font-medium text-[color:var(--color-muted)]">{{ $label }}</p>
    </div>
    <div class="mt-3 flex items-baseline gap-2">
        <span class="text-2xl font-semibold text-slate-900 tabular">{{ $value }}</span>
        @if ($trend)<span class="text-xs font-medium {{ $trendClasses }}">{{ $trend }}</span>@endif
    </div>
</div>
