@php
    $links = [
        ['label' => __('Home'),               'route' => 'home',         'active' => 'home',     'icon' => null],
        ['label' => __('Browse initiatives'), 'route' => 'events.index', 'active' => 'events.*', 'icon' => null],
        ['label' => __('Smart Match'),        'route' => 'match.index',  'active' => 'match.*',  'icon' => 'sparkles'],
        ['label' => __('Track application'),  'route' => 'track.index',  'active' => 'track.*',  'icon' => null],
    ];
@endphp

<header class="site-header">
    <div class="container">
        <div class="site-header__bar">
            <x-logo />

            <nav class="site-nav" aria-label="{{ __('Main') }}">
                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}"
                       @class(['site-nav__link', 'is-active' => request()->routeIs($link['active'])])>
                        @if ($link['icon']) <x-icon :name="$link['icon']" tone="brand" class="icon--twinkle" /> @endif
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="site-header__actions">
                <x-lang-switch />

                @auth
                    <a href="{{ route('npo.dashboard') }}" class="btn btn--secondary btn--sm">{{ __('NPO dashboard') }}</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn--ghost btn--sm">{{ __('NPO sign in') }}</a>
                    <a href="{{ route('register') }}" class="btn btn--primary btn--sm">{{ __('Register NPO') }}</a>
                @endauth
            </div>

            <button type="button" class="btn btn--ghost site-header__toggle"
                    data-toggle="#mobile-nav" aria-controls="mobile-nav" aria-expanded="false">
                <span class="menu-icon" aria-hidden="true"><span></span><span></span><span></span></span>
                {{ __('Menu') }}
            </button>
        </div>

        {{-- Mobile menu (opened by the Menu button) --}}
        <nav id="mobile-nav" class="mobile-nav" aria-label="{{ __('Mobile') }}">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   @class(['mobile-nav__link', 'is-active' => request()->routeIs($link['active'])])>
                    @if ($link['icon']) <x-icon :name="$link['icon']" tone="brand" /> @endif
                    {{ $link['label'] }}
                </a>
            @endforeach

            {{-- Language switch for phones (the header one is hidden with the other actions) --}}
            <div class="mobile-nav__lang">
                <span>{{ __('Language') }}</span>
                <x-lang-switch />
            </div>

            @auth
                <a href="{{ route('npo.dashboard') }}" class="btn btn--secondary btn--block">{{ __('NPO dashboard') }}</a>
            @else
                <a href="{{ route('login') }}" class="btn btn--secondary btn--block">{{ __('NPO sign in') }}</a>
                <a href="{{ route('register') }}" class="btn btn--primary btn--block">{{ __('Register NPO') }}</a>
            @endauth
        </nav>
    </div>
</header>