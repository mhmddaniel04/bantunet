@php
    $organization = auth()->user();

    $navigation = [
        ['label' => 'Overview',           'route' => 'npo.dashboard',          'active' => 'npo.dashboard',        'icon' => 'layout-dashboard'],
        ['label' => 'My Initiatives',     'route' => 'npo.events.index',       'active' => 'npo.events.*',         'icon' => 'calendar'],
        ['label' => 'Applications',       'route' => 'npo.applications.index', 'active' => 'npo.applications.*',   'icon' => 'inbox'],
        ['label' => 'Reports',            'route' => 'npo.reports.index',      'active' => 'npo.reports.*',        'icon' => 'bar-chart'],
        ['label' => 'Profile & settings', 'route' => 'npo.profile.edit',       'active' => 'npo.profile.*',        'icon' => 'settings'],
    ];
@endphp

<div id="sidebar" class="sidebar">
    <div class="sidebar__brand">
        <x-logo variant="light" :href="route('npo.dashboard')" />
    </div>

    <a href="{{ route('npo.profile.edit') }}" class="sidebar__org sidebar__org-link" title="Edit profile">
        <div class="sidebar__org-row">
            <x-org-avatar :organization="$organization" />
            <div class="sidebar__org-text">
                <p class="sidebar__org-name">{{ $organization->org_name }}</p>
                <p class="sidebar__org-email">{{ $organization->org_email }}</p>
            </div>
        </div>

        @if ($organization->is_verified)
            <span class="verified"><x-icon name="badge-check" size="13" /> ROS verified</span>
        @endif
    </a>

    <nav class="sidebar__nav">
        @foreach ($navigation as $item)
            <a href="{{ route($item['route']) }}"
               @class(['nav-link', 'is-active' => request()->routeIs($item['active'])])>
                <x-icon :name="$item['icon']" />
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="sidebar__footer">
        <a href="{{ route('home') }}" class="nav-link"><x-icon name="arrow-left" /> View public site</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link nav-link--danger"><x-icon name="log-out" /> Sign out</button>
        </form>
    </div>
</div>