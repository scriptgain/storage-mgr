@props(['title' => null, 'maxWidth' => 'max-w-7xl'])
@php
    $u = auth()->user();
    $initials = \Illuminate\Support\Str::of($u?->name ?? 'Admin')
        ->explode(' ')->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
@endphp
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title . ' — ' . config('brand.name') : config('brand.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ route('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ route('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ route('favicon.apple') }}">
    <x-tailwind-cdn />
    <x-accent-style />
</head>
<body class="h-full min-h-full bg-slate-50">
<x-demo-banner />
<div class="min-h-full flex flex-col">


<header x-data="{ mobileOpen: false }" class="sticky top-0 z-30">
        {{-- Dark top utility bar (house style) --}}
    <div class="utility-strip bg-chrome text-slate-300 text-sm" data-chrome="utility" style="border-top:2px solid var(--color-brand-500)">
        <div class="{{ $maxWidth }} mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-10 items-center justify-between gap-4">
                <div class="flex items-center gap-1">
                    <a href="{{ route('dashboard') }}" class="strip-link" data-tip="Back to the dashboard">
                        <x-icon name="home" class="w-3.5 h-3.5" />Home
                    </a>
                    @if (\Illuminate\Support\Facades\Route::has('docs'))
                        <a href="{{ route('docs') }}" class="strip-link" data-tip="Product documentation">
                            <x-icon name="book" class="w-3.5 h-3.5" />Docs
                        </a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('settings.audit.index') && $u && $u->isAdmin())
                        <a href="{{ route('settings.audit.index') }}" class="strip-link hidden sm:inline-flex" data-tip="Every action taken in this panel">
                            <x-icon name="book" class="w-3.5 h-3.5" />Audit
                        </a>
                    @endif
                </div>
                <div class="flex items-center gap-2 sm:gap-3">
                    <span class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-emerald-400/10 px-2.5 py-1 text-xs font-medium text-emerald-300 border border-emerald-400/20">
                        <span class="relative flex h-1.5 w-1.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        </span>
                        Operational
                    </span>
                    <span class="hidden sm:inline-flex items-center gap-1 rounded-full bg-white/10 px-2.5 py-1 text-xs font-medium text-white border border-white/10">
                        <x-icon name="cloud" class="w-3.5 h-3.5" /> Production
                    </span>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('docs') ? route('docs') : '#' }}" target="_blank" rel="noopener" title="Documentation" class="hidden md:inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition">
                        <x-icon name="book" class="w-4 h-4" />
                    </a>
                    <span class="hidden sm:inline-block h-5 w-px bg-white/10"></span>
                    <x-dropdown align="right">
                        <x-slot:trigger>
                            <button class="inline-flex items-center gap-2 rounded-full border border-white/15 py-1 pl-1 pr-2 transition hover:border-white/50 hover:bg-white/10" data-tip="Account menu">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-brand-500/20 text-brand-200 text-xs font-semibold border border-brand-400/40">{{ $initials }}</span>
                                <span class="hidden sm:block text-xs font-medium text-slate-200 max-w-[8rem] truncate">{{ \Illuminate\Support\Str::of($u?->name ?? 'Admin')->explode(' ')->first() }}</span>
                                <x-icon name="chevron-down" class="w-4 h-4 text-slate-400" />
                            </button>
                        </x-slot:trigger>
                        @if ($u)
                            <div class="px-3 py-2.5 border-b border-slate-100">
                                <p class="text-sm font-medium text-slate-900 truncate">{{ $u->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $u->email }}</p>
                                @if ($u->isAdmin())<span class="mt-1.5 inline-flex items-center rounded-full bg-brand-50 px-2 py-0.5 text-[11px] font-medium text-brand-700 border border-brand-200">Admin</span>@endif
                            </div>
                        @endif
                        <x-dropdown-item icon="settings" href="{{ route('settings.index') }}">Settings</x-dropdown-item>
                        @if ($u && $u->isAdmin())
                            <x-dropdown-item icon="users" href="{{ route('settings.users.index') }}">Users & Admins</x-dropdown-item>
                            <x-dropdown-item icon="book" href="{{ route('settings.audit.index') }}">Audit Log</x-dropdown-item>
                        @endif
                        <div class="my-1 border-t border-slate-100"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 px-3 py-2 text-sm text-left text-rose-600 hover:bg-rose-50">
                                <x-icon name="x-circle" class="w-4 h-4 shrink-0" /> Sign Out
                            </button>
                        </form>
                    </x-dropdown>
                </div>
            </div>
        </div>
    </div>

    {{-- Main navbar (light, sticky, mobile-friendly). Grouped into a few
         top-level items; related sections collapse under dropdowns. --}}
    @php
        $nav = [
            ['type' => 'link', 'label' => 'Dashboard', 'href' => route('dashboard'), 'icon' => 'dashboard',
                'active' => request()->routeIs('dashboard')],
            ['type' => 'link', 'label' => 'Buckets', 'href' => route('buckets.index'), 'icon' => 'archive',
                'active' => request()->routeIs('buckets.*')],
            ['type' => 'link', 'label' => 'Access Keys', 'href' => route('access-keys.index'), 'icon' => 'key',
                'active' => request()->routeIs('access-keys.*')],
            ['type' => 'link', 'label' => 'Policies', 'href' => route('policies.index'), 'icon' => 'shield',
                'active' => request()->routeIs('policies.*')],
        ];
        // If the current route is inside a top-nav group, expose that group's items
        // so the layout can render a left menu for it (same pattern as settings).
        $activeGroupItems = null;
        foreach ($nav as $navItem) {
            if (($navItem['type'] ?? '') === 'group' && ($navItem['active'] ?? false)) {
                $activeGroupItems = $navItem['items'];
                break;
            }
        }
    @endphp
    <div class="bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/80 border-b border-slate-200 sticky top-0 z-30">
        <div class="{{ $maxWidth }} mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid h-14 items-center gap-3" style="grid-template-columns:1fr auto 1fr">
                <div class="flex items-center gap-1 min-w-0">
                    <button type="button" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()" aria-label="Toggle menu"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-slate-600 hover:bg-slate-100 transition shrink-0">
                        <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" /></svg>
                        <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                    {{-- The wordmark. No hover state: it is the identity, not a control. --}}
                    <a href="{{ route('dashboard') }}" class="brand min-w-0 shrink" aria-label="{{ config('brand.name') }} home">
                        <x-brand />
                    </a>
                    </div>
                    <nav class="hidden lg:flex items-center gap-1 justify-self-center">
                        @foreach ($nav as $item)
                            @if ($item['type'] === 'link')
                                <x-nav-link :href="$item['href']" :icon="$item['icon']" :active="$item['active']">{{ $item['label'] }}</x-nav-link>
                            @else
                                @php $gActive = $item['active']; @endphp
                                <div x-data="{ open: false }" class="relative" @click.outside="open = false" @keydown.escape="open = false">
                                    <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                        @class([
                                            'inline-flex items-center gap-2 px-3 py-2 rounded-lg border text-sm font-medium transition',
                                            'text-brand-700 bg-brand-50 border-brand-200 hover:border-brand-500' => $gActive,
                                            'text-slate-600 border-slate-200 hover:text-slate-900 hover:bg-slate-100 hover:border-brand-400' => ! $gActive,
                                        ])>
                                        <x-icon :name="$item['icon']" class="w-4 h-4 shrink-0" />
                                        {{ $item['label'] }}
                                        <x-icon name="chevron-down" class="w-4 h-4 -mr-0.5 text-slate-400 transition-transform" ::class="open && 'rotate-180'" />
                                    </button>
                                    <div x-show="open" x-cloak x-transition
                                         class="absolute left-0 z-40 mt-2 w-56 origin-top-left rounded-lg bg-white shadow-lg border border-slate-200 py-1"
                                         @click="open = false">
                                        @foreach ($item['items'] as [$label, $href, $icon, $active])
                                            <a href="{{ $href }}" @class([
                                                'flex items-center gap-2.5 px-3 py-2 text-sm transition',
                                                'text-brand-700 bg-brand-50 font-medium' => $active,
                                                'text-slate-700 hover:bg-slate-100' => ! $active,
                                            ])>
                                                <x-icon :name="$icon" class="w-4 h-4 shrink-0 {{ $active ? 'text-brand-600' : 'text-slate-400' }}" /> {{ $label }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </nav>
                <div class="flex items-center gap-2 justify-self-end shrink-0">
                    <x-button href="{{ route('buckets.create') }}" icon="plus" size="sm"><span class="hidden sm:inline">New Bucket</span><span class="sm:hidden">New</span></x-button>
                </div>
            </div>
        </div>
        {{-- Mobile slide-down menu --}}
        <div x-show="mobileOpen" x-cloak
             x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
             class="lg:hidden border-t border-slate-100 bg-white shadow-sm">
            <nav class="{{ $maxWidth }} mx-auto px-4 sm:px-6 py-3 space-y-3">
                @foreach ($nav as $item)
                    @if ($item['type'] === 'link')
                        <a href="{{ $item['href'] }}" @class([
                            'flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition',
                            'bg-brand-50 text-brand-700 border border-brand-200' => $item['active'],
                            'text-slate-600 hover:bg-slate-100' => ! $item['active'],
                        ])>
                            <x-icon :name="$item['icon']" class="w-4 h-4 shrink-0" /> {{ $item['label'] }}
                        </a>
                    @else
                        <div>
                            <p class="px-3 pb-1.5 text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $item['label'] }}</p>
                            <div class="grid grid-cols-2 gap-1.5">
                                @foreach ($item['items'] as [$label, $href, $icon, $active])
                                    <a href="{{ $href }}" @class([
                                        'flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-medium transition',
                                        'bg-brand-50 text-brand-700 border border-brand-200' => $active,
                                        'text-slate-600 hover:bg-slate-100' => ! $active,
                                    ])>
                                        <x-icon :name="$icon" class="w-4 h-4 shrink-0" /> {{ $label }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </nav>
        </div>
    </div>
    </header>

    {{-- Breadcrumbs (auto-derived from the current route + page title) --}}
    @php
        $rn = request()->route()?->getName() ?? '';
        $section = strtok($rn, '.');
        $sectionMap = [
            'buckets' => ['Buckets', 'buckets.index'],
            'access-keys' => ['Access Keys', 'access-keys.index'],
            'policies' => ['Policies', 'policies.index'],
            'settings' => ['Settings', 'settings.index'],
        ];
        $crumbs = [];
        if (isset($sectionMap[$section])) {
            [$secLabel, $secIndex] = $sectionMap[$section];
            $isIndex = $rn === $secIndex;
            $crumbs[] = ['label' => $secLabel, 'href' => $isIndex ? null : route($secIndex)];
            if (! $isIndex && $title && $title !== $secLabel) {
                $crumbs[] = ['label' => $title, 'href' => null];
            }
        }
    @endphp
    @if ($rn !== 'dashboard' && count($crumbs))
        <div class="bg-white border-b border-slate-200">
            <div class="{{ $maxWidth }} mx-auto px-4 sm:px-6 lg:px-8">
                <nav class="flex items-center gap-2 h-10 text-sm" aria-label="Breadcrumb">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-slate-500 hover:text-brand-700 transition">
                        <x-icon name="home" class="w-4 h-4" /> Dashboard
                    </a>
                    @foreach ($crumbs as $c)
                        <x-icon name="chevron-right" class="w-4 h-4 text-slate-300 shrink-0" />
                        @if ($c['href'])
                            <a href="{{ $c['href'] }}" class="text-slate-500 hover:text-brand-700 transition">{{ $c['label'] }}</a>
                        @else
                            <span class="font-medium text-slate-900 truncate max-w-[18rem]">{{ $c['label'] }}</span>
                        @endif
                    @endforeach
                </nav>
            </div>
        </div>
    @endif

    {{-- Page content --}}
    <main class="flex-1 py-8">
        <div class="{{ $maxWidth }} mx-auto px-4 sm:px-6 lg:px-8">
            <x-license-banner class="mb-6" />
            <x-update-banner />
            @if (session('status'))
                <div class="mb-6"><x-alert type="success">{{ session('status') }}</x-alert></div>
            @endif
            @if (session('warning'))
                <div class="mb-6"><x-alert type="warn">{{ session('warning') }}</x-alert></div>
            @endif
            @if (request()->routeIs('settings.*'))
                <div class="settings-shell">
                    <aside class="settings-aside"><x-settings-tabs /></aside>
                    <div>{{ $slot }}</div>
                </div>
            @elseif ($activeGroupItems)
                <div class="mb-5 flex">
                    <nav class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-100 p-1" aria-label="Section">
                        @foreach ($activeGroupItems as [$label, $href, $icon, $active])
                            <a href="{{ $href }}" @if ($active) aria-current="page" @endif
                               @class([
                                   'inline-flex items-center gap-2 whitespace-nowrap rounded-lg border px-3 py-1.5 text-sm transition',
                                   'border-slate-200 bg-white font-medium text-brand-700 shadow-sm' => $active,
                                   'border-transparent text-slate-600 hover:border-slate-300 hover:bg-white/70 hover:text-slate-900' => ! $active,
                               ])>
                                <x-icon :name="$icon" class="w-4 h-4 shrink-0" />{{ $label }}
                            </a>
                        @endforeach
                    </nav>
                </div>
                {{ $slot }}
            @else
                {{ $slot }}
            @endif
        </div>
    </main>

    <x-site-footer :nav="$nav" :max-width="$maxWidth" />

</div>

{{-- Global tooltip: a single fixed-position element on <body> that reads
     [data-tip]. Fixed positioning means no ancestor's overflow can ever clip
     it (unlike a CSS ::after tip). Supports multi-line tips (newlines in the
     attribute render as line breaks). --}}
<style>
    .vx-tip{position:fixed;z-index:9999;max-width:22rem;padding:.5rem .625rem;border-radius:.5rem;background:#0f172a;color:#f8fafc;font-size:.75rem;line-height:1.2rem;white-space:pre-line;box-shadow:0 8px 24px rgba(2,6,23,.22);pointer-events:none;opacity:0;transition:opacity .12s ease;display:none}
    .vx-tip strong{color:#fff}
    /* Dialog bodies and file panes must NEVER scroll sideways. Long paths, ids
       and shell one-liners wrap; anything genuinely un-wrappable scrolls inside
       its own .vx-x-scroll box. Setting overflow-y alone would silently make
       overflow-x scroll too. */
    .vx-wrap{overflow-wrap:anywhere}
    .vx-wrap pre,.vx-wrap code{white-space:pre-wrap;overflow-wrap:anywhere}
    .vx-wrap table{width:100%;table-layout:fixed}
    .vx-wrap .vx-x-scroll{overflow-x:auto;max-width:100%}
    /* Inputs carry a ~20ch intrinsic width, which is what pushes two-column
       forms wider than the dialog on narrow viewports. */
    .vx-wrap input,.vx-wrap select,.vx-wrap textarea{min-width:0;max-width:100%}
    .vx-wrap .grid{min-width:0}
</style>
<script>
    (function () {
        var tip;
        function ensure() {
            if (!tip) { tip = document.createElement('div'); tip.className = 'vx-tip'; document.body.appendChild(tip); }
            return tip;
        }
        function show(el) {
            var t = el.getAttribute('data-tip');
            // Read title too, and TAKE IT OFF, or the browser's own tooltip appears
            // underneath the styled one and you get both.
            if (!t && el.getAttribute('title')) {
                t = el.getAttribute('title');
                el.setAttribute('data-tip', t);
                el.removeAttribute('title');
            }
            if (!t) return;
            var n = ensure();
            n.textContent = t;
            n.style.display = 'block';
            n.style.opacity = '0';
            var r = el.getBoundingClientRect(), tr = n.getBoundingClientRect();
            var left = Math.max(8, Math.min(r.left + r.width / 2 - tr.width / 2, window.innerWidth - tr.width - 8));
            var top = r.top - tr.height - 8;
            if (top < 8) top = r.bottom + 8; // flip below when there's no room above
            n.style.left = left + 'px';
            n.style.top = top + 'px';
            n.style.opacity = '1';
        }
        function hide() { if (tip) { tip.style.opacity = '0'; tip.style.display = 'none'; } }
        var SEL = '[data-tip],[title]';
        document.addEventListener('mouseover', function (e) { var el = e.target.closest(SEL); if (el) show(el); });
        document.addEventListener('mouseout', function (e) { var el = e.target.closest(SEL); if (el) hide(); });
        // A touchscreen fires mouseenter and never mouseleave, so without the click
        // and Escape handlers a tapped tooltip stays on screen for good.
        document.addEventListener('focusin', function (e) { var el = e.target.closest(SEL); if (el) show(el); });
        document.addEventListener('focusout', hide);
        document.addEventListener('click', hide, true);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') hide(); });
        document.addEventListener('scroll', hide, true);
        window.addEventListener('resize', hide);
    })();
</script>
</body>
</html>
