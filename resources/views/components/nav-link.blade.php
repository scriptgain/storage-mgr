@props(['href' => '#', 'icon' => null, 'active' => false])
@php
    $classes = $active
        ? 'text-brand-700 bg-brand-50 border border-brand-200 hover:border-brand-500'
        : 'text-slate-600 border border-transparent hover:text-slate-900 hover:bg-slate-100 hover:border-slate-200';
@endphp
<a href="{{ $href }}"
   @if ($active) aria-current="page" @endif
   {{ $attributes->merge(['class' => "inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition $classes"]) }}>
    @if ($icon)<x-icon :name="$icon" class="w-4 h-4 shrink-0" />@endif
    {{ $slot }}
</a>
