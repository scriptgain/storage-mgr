@props(['items' => []])
@php
    // Items: [label, href, icon, active]. Renders the same vertical stacked-pill
    // menu as the settings left-nav, for any top-nav group (Infrastructure, Backups).
    $items = array_values(array_filter($items));
@endphp
@if (count($items))
    {{-- Shares the rail CSS in resources/css/app.css with x-settings-tabs. Both
         components used to carry their own copy and the copies had drifted. --}}
    <nav class="st-menu" aria-label="Section menu">
        @foreach ($items as [$label, $href, $icon, $active])
            <a href="{{ $href }}" class="st-item {{ $active ? 'is-active' : '' }}" @if($active) aria-current="page" @endif>
                <x-icon :name="$icon" />
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>
@endif
