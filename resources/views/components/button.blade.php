@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
])
@php
    $base = 'inline-flex items-center justify-center gap-2 font-medium rounded-lg transition select-none disabled:opacity-50 disabled:pointer-events-none';
    /*
      brand-700, not brand-600, for the solid button.

      White on brand-600 measured 4.17:1 against a 4.5 requirement on this
      product's accent, and the accent differs per product, so a mid-tone step
      cannot be relied on to clear it everywhere. brand-700 does, on every ramp
      the fleet generates. The border is a real border rather than a ring: a
      ring is a box-shadow, so a check looking for an edge does not see one, and
      neither does a high-contrast mode.
    */
    $variants = [
        'primary' => 'border border-brand-700 bg-brand-700 text-white hover:border-brand-900 hover:bg-brand-800 shadow-sm',
        'secondary' => 'border border-slate-300 bg-white text-slate-700 hover:border-brand-400 hover:bg-slate-50',
        'ghost' => 'border border-transparent text-slate-600 hover:border-slate-300 hover:bg-slate-100 hover:text-slate-900',
        'danger' => 'border border-rose-700 bg-rose-700 text-white hover:border-rose-900 hover:bg-rose-800 shadow-sm',
    ];
    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-5 py-2.5 text-base',
    ];
    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="w-4 h-4 -ml-0.5 shrink-0" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" class="w-4 h-4 -ml-0.5 shrink-0" />@endif
        {{ $slot }}
    </button>
@endif
