{{--
    Usage: <x-stat-card label="Applications" :value="12" hint="All time" icon="inbox" />
    Whole numbers count up from 0 when the card scrolls into view (motion.js).
--}}
@props([
    'label',
    'value',
    'hint' => null,
    'alert' => false,
    'icon' => null,
])

@php
    // Only whole numbers count up (e.g. 12). Text like "12.5" or "—" is shown as it is.
    $isWholeNumber = is_numeric($value) && (string) (int) $value === (string) $value;
@endphp

<div {{ $attributes->class(['card', 'stat']) }}>
    <div class="stat__head">
        <p class="stat__label">{{ $label }}</p>
        @if ($icon)
            <x-icon-chip :name="$icon" size="sm" />
        @endif
    </div>
    <p @class(['stat__value', 'stat__value--alert' => $alert])
       @if ($isWholeNumber) data-count="{{ $value }}" @endif>{{ $isWholeNumber ? number_format($value) : $value }}</p>
    @if ($hint)
        <p class="stat__hint">{{ $hint }}</p>
    @endif
</div>