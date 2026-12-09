<footer class="site-footer">
    <div class="container">
        <div class="site-footer__grid">
            <div>
                <x-logo variant="light" tagline />
                <p class="site-footer__about">
                    {{ __('BantuNet connects Malaysian volunteers with registered non-profit organisations, using AI to match skills with the initiatives that need them.') }}
                </p>
            </div>

            <div>
                <h4 class="site-footer__title">{{ __('Volunteers') }}</h4>
                <ul class="site-footer__links">
                    <li><a href="{{ route('events.index') }}">{{ __('Browse initiatives') }}</a></li>
                    <li><a href="{{ route('match.index') }}">{{ __('Smart Match') }}</a></li>
                    <li><a href="{{ route('track.index') }}">{{ __('Track application') }}</a></li>
                </ul>
            </div>

            <div>
                <h4 class="site-footer__title">{{ __('Organisations') }}</h4>
                <ul class="site-footer__links">
                    <li><a href="{{ route('register') }}">{{ __('Register your NPO') }}</a></li>
                    <li><a href="{{ route('login') }}">{{ __('NPO sign in') }}</a></li>
                </ul>
            </div>

            <div>
                <h4 class="site-footer__title">{{ __('Language') }}</h4>
                <x-lang-switch class="lang-switch--dark" />
            </div>
        </div>

        <p class="site-footer__bottom">
            &copy; {{ now()->year }} BantuNet · {{ __('Intelligence Volunteer Matching in Event Management System') }} · {{ __('UiTM Final Year Project') }}
        </p>
    </div>
</footer>