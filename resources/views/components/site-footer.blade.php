@props(['nav' => [], 'maxWidth' => 'max-w-7xl'])
@php
    use Illuminate\Support\Facades\Route as RouteFacade;

    /*
      One footer for every -MGR panel. It is driven by the layout's own $nav
      array plus whichever settings routes the product actually registers, so a
      product that has no Audit Log simply does not render that link rather than
      500ing on a missing route.

      Shape is fixed by the house rules and each part is load-bearing:
        - a CTA band across the top
        - four columns, never two
        - an icon on every link, in every column
        - Home first in the main column, AND again in the bottom legal row, so
          there is a way back from the very last line of the page
        - the wordmark is an ANCHOR to /, not a bold span. That is invisible in
          review - a bold span and a bold anchor look identical - and it has
          shipped dead before.
    */
    $has = fn (string $n) => RouteFacade::has($n);
    $home = $has('dashboard') ? route('dashboard') : url('/');

    // Column 1: Home, then the product's own top-level sections, flattened out
    // of the layout's nav so this never drifts from what the navbar shows.
    $navigate = [['Home', $home, 'home']];
    foreach ($nav as $item) {
        if (($item['type'] ?? '') === 'link') {
            if (($item['label'] ?? '') !== 'Dashboard') {
                $navigate[] = [$item['label'], $item['href'], $item['icon'] ?? 'chevron-right'];
            }
        } else {
            foreach (($item['items'] ?? []) as [$label, $href, $icon]) {
                $navigate[] = [$label, $href, $icon];
            }
        }
    }
    $navigate = array_slice($navigate, 0, 5);

    $manage = array_values(array_filter([
        $has('settings.index') ? ['Settings', route('settings.index'), 'settings'] : null,
        $has('settings.users.index') ? ['Users & Admins', route('settings.users.index'), 'users'] : null,
        $has('settings.tokens.index') ? ['API Tokens', route('settings.tokens.index'), 'key'] : null,
        $has('settings.audit.index') ? ['Audit Log', route('settings.audit.index'), 'book'] : null,
    ]));

    $resources = array_values(array_filter([
        $has('docs') ? ['Documentation', route('docs'), 'book'] : null,
        $has('settings.updates.show') ? ['Updates', route('settings.updates.show'), 'download'] : null,
        $has('settings.license.edit') ? ['License', route('settings.license.edit'), 'shield'] : null,
        $has('settings.backup.index') ? ['Backup & Restore', route('settings.backup.index'), 'archive'] : null,
    ]));

    $system = array_values(array_filter([
        $has('settings.general.edit') ? ['General', route('settings.general.edit'), 'settings'] : null,
        $has('settings.notifications.edit') ? ['Notifications', route('settings.notifications.edit'), 'bell'] : null,
        $has('settings.integrations.edit') ? ['Integrations', route('settings.integrations.edit'), 'bolt'] : null,
        $has('settings.maintenance.edit') ? ['Maintenance', route('settings.maintenance.edit'), 'refresh'] : null,
    ]));

    $columns = array_values(array_filter([
        ['Navigate', $navigate],
        $manage ? ['Manage', $manage] : null,
        $resources ? ['Resources', $resources] : null,
        $system ? ['Configure', $system] : null,
    ]));

    $version = class_exists(\App\Services\UpdateService::class)
        ? \App\Services\UpdateService::currentVersion()
        : null;
@endphp

<footer class="mt-auto border-t border-slate-200 bg-white">

    {{-- CTA band. Tinted, full width, one action. --}}
    <div class="border-b border-slate-200 bg-slate-50">
        <div class="{{ $maxWidth }} mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="medallion-row items-center justify-between gap-6 sm:flex">
                <div class="medallion-row">
                    <span class="medallion"><x-icon name="book" class="w-5 h-5" /></span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-900">Need A Hand With {{ config('brand.name') }}?</p>
                        <p class="mt-0.5 text-sm text-[color:var(--color-muted-soft)]">Every screen, setting and API route is documented.</p>
                    </div>
                </div>
                <div class="mt-4 shrink-0 sm:mt-0">
                    @if ($has('docs'))
                        <x-button href="{{ route('docs') }}" icon="book" size="sm">Read The Docs</x-button>
                    @else
                        <x-button href="{{ $home }}" icon="home" size="sm">Back To Dashboard</x-button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Link columns. Four of them, an icon on every single link. --}}
    <div class="{{ $maxWidth }} mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-2 gap-x-8 gap-y-5 lg:grid-cols-5">

            <div class="col-span-2 lg:col-span-1">
                <a href="{{ $home }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-900 transition hover:text-brand-700">
                    <x-brand />
                </a>
                <p class="mt-3 text-sm text-[color:var(--color-muted-soft)]">{{ config('brand.tagline') }}</p>
                @if ($version)
                    <p class="tabular mt-3 text-xs text-[color:var(--color-muted)]">Version {{ $version }}</p>
                @endif
            </div>

            @foreach ($columns as [$heading, $links])
                <div>
                    <p class="st-group" style="padding-left:0">{{ $heading }}</p>
                    <ul class="mt-1.5 space-y-1">
                        @foreach ($links as [$label, $href, $icon])
                            <li>
                                <a href="{{ $href }}" class="inline-flex items-center gap-2 whitespace-nowrap text-sm text-[color:var(--color-muted-soft)] transition hover:text-brand-700">
                                    <x-icon :name="$icon" class="w-4 h-4 shrink-0 text-slate-400" />{{ $label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

        </div>
    </div>

    {{-- Legal row. Home appears here a second time on purpose. --}}
    <div class="border-t border-slate-200">
        <div class="{{ $maxWidth }} mx-auto flex flex-wrap items-center justify-between gap-3 px-4 py-4 text-xs text-[color:var(--color-muted)] sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} {{ config('brand.name') }}. All rights reserved.</p>
            <nav class="flex flex-wrap items-center gap-4" aria-label="Footer">
                <a href="{{ $home }}" class="inline-flex items-center gap-1.5 whitespace-nowrap transition hover:text-brand-700">
                    <x-icon name="home" class="w-3.5 h-3.5" />Home
                </a>
                @if ($has('settings.index'))
                    <a href="{{ route('settings.index') }}" class="inline-flex items-center gap-1.5 whitespace-nowrap transition hover:text-brand-700">
                        <x-icon name="settings" class="w-3.5 h-3.5" />Settings
                    </a>
                @endif
                @if ($has('docs'))
                    <a href="{{ route('docs') }}" class="inline-flex items-center gap-1.5 whitespace-nowrap transition hover:text-brand-700">
                        <x-icon name="book" class="w-3.5 h-3.5" />Documentation
                    </a>
                @endif
            </nav>
        </div>
    </div>

</footer>
