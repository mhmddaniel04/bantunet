{{--
    EN | BM language switch (pill with a sliding highlight).
    Usage: <x-lang-switch />
--}}
@props([])

@php
    use App\Http\Middleware\SetLocale;

    $current = app()->getLocale();
@endphp

<nav {{ $attributes->class('lang-switch') }} aria-label="{{ __('Language') }}"
     style="--active: {{ (int) array_search($current, array_keys(SetLocale::LOCALES)) }}">
    <x-icon name="languages" size="15" class="lang-switch__icon" />
    <span class="lang-switch__options">
        @foreach (SetLocale::LOCALES as $code => [$short, $name])
            <a href="{{ route('locale.switch', $code) }}" lang="{{ $code }}" title="{{ $name }}"
               @class(['lang-switch__option', 'is-active' => $current === $code])
               @if ($current === $code) aria-current="true" @endif>{{ $short }}</a>
        @endforeach
    </span>
</nav>