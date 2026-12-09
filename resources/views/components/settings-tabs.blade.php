@php
    use Illuminate\Support\Facades\Route as RouteFacade;
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    // Logically grouped + ordered. Storage (BackupMGR) and Email (-MGR panels) both
    // listed; each renders only where its route exists, so one component fits the
    // whole fleet. [label, icon, route, active-pattern].
    $groups = [
        ['Preferences', [
            ['General', 'settings', 'settings.general.edit', 'settings.general.*'],
            ['Branding', 'edit', 'settings.branding.edit', 'settings.branding.*'],
            ['Notifications', 'bell', 'settings.notifications.edit', 'settings.notifications.*'],
            ['Integrations', 'bolt', 'settings.integrations.edit', 'settings.integrations.*'],
            ['Storage', 'cloud', 'settings.storage.index', 'settings.storage.*'],
            ['Email', 'envelope', 'settings.email.edit', 'settings.email.*'],
        ]],
        ['Security', [
            ['Password', 'lock', 'settings.password.edit', 'settings.password.*'],
            ['Two-Factor', 'shield', 'settings.2fa.show', 'settings.2fa.*'],
            ['API Tokens', 'key', 'settings.tokens.index', 'settings.tokens.*'],
        ]],
        ['System', [
            ['License', 'shield', 'settings.license.edit', 'settings.license.*'],
            ['Updates', 'download', 'settings.updates.show', 'settings.updates.*'],
            ['Backup & Restore', 'archive', 'settings.backup.index', 'settings.backup.*'],
            ['Maintenance', 'refresh', 'settings.maintenance.edit', 'settings.maintenance.*'],
        ]],
    ];
    if ($isAdmin) {
        $groups[] = ['Administration', [
            ['Host & SSL', 'globe', 'settings.host.edit', 'settings.host.*'],
            ['Firewall', 'shield', 'settings.firewall.index', 'settings.firewall.*'],
            ['Users', 'users', 'settings.users.index', 'settings.users.*'],
            ['Audit', 'book', 'settings.audit.index', 'settings.audit.*'],
        ]];
    }
    // Host & SSL is hidden on the public demo: it publishes the server's real
    // public IP, its hostname and the certificate paths.
    $hidden = \App\Http\Middleware\DemoMode::active() ? ['settings.host.edit'] : [];
    $groups = array_values(array_filter(array_map(function ($g) use ($hidden) {
        [$title, $items] = $g;
        $items = array_values(array_filter($items, fn ($t) => RouteFacade::has($t[2]) && ! in_array($t[2], $hidden, true)));
        return $items ? [$title, $items] : null;
    }, $groups)));
@endphp
@if (count($groups))
    {{-- The rail's CSS lives in resources/css/app.css, as plain CSS, so this
         component and x-side-menu cannot drift apart again. --}}
    <nav class="st-menu" aria-label="Settings sections">
        @foreach ($groups as [$groupTitle, $items])
            <p class="st-group">{{ $groupTitle }}</p>
            @foreach ($items as [$label, $icon, $routeName, $pattern])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($routeName) }}" class="st-item {{ $active ? 'is-active' : '' }}" @if ($active) aria-current="page" @endif>
                    <x-icon :name="$icon" />
                    <span>{{ $label }}</span>
                    @if ($routeName === 'settings.updates.show' && class_exists(\App\Services\UpdateService::class) && \App\Services\UpdateService::available())
                        <span class="st-badge">New</span>
                    @endif
                </a>
            @endforeach
        @endforeach
    </nav>
@endif
