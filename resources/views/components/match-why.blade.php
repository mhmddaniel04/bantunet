{{--
    "Why this match?" for one Smart Match result.
    Always shows chips for the parts that matched; opens to show how every answer
    added to the final %, so the AI's decision is explainable.

    Usage: <x-match-why :result="$result" />
--}}
@props(['result'])

@php
    $factors = $result->factors;
    $highlights = $result->highlights();
    $points = fn (float $value) => rtrim(rtrim(number_format($value, 1), '0'), '.');
    $icons = ['match' => 'check', 'partial' => 'minus', 'miss' => 'x'];
@endphp

@if ($factors)
    <details {{ $attributes->class('why') }}>
        <summary class="why__summary">
            @if ($highlights)
                <span class="why__chips">
                    @foreach ($highlights as $highlight)
                        <span class="why__chip"><x-icon name="check" size="13" /> {{ $highlight }}</span>
                    @endforeach
                </span>
            @endif

            <span class="why__toggle">
                <x-icon name="sparkles" size="14" tone="brand" /> {{ __('Why this match?') }}
                <x-icon name="arrow-right" size="14" class="why__caret" />
            </span>
        </summary>

        <div class="why__body">
            <p class="why__lead">{!! __('How your :percent was built from your answers:', ['percent' => '<strong>'.$result->percent().'%</strong>']) !!}</p>

            {{-- Each coloured piece is one answer; together they make the final % --}}
            <div class="why__stack" role="img" aria-label="{{ __('Score made of:') }} {{ collect($factors)->map(fn ($f) => __(':label :points points', ['label' => $f['label'], 'points' => $points($f['points'])]))->implode(', ') }}">
                @foreach ($factors as $factor)
                    @if ($factor['points'] > 0)
                        <span class="why__seg why__seg--{{ $factor['key'] }}" style="width: {{ $factor['points'] }}%"></span>
                    @endif
                @endforeach
            </div>

            <ul class="why__list">
                @foreach ($factors as $factor)
                    <li class="why__row is-{{ $factor['state'] }}">
                        <span class="why__icon why__seg--{{ $factor['key'] }}">
                            <x-icon :name="$icons[$factor['state']]" size="13" />
                        </span>
                        <div class="why__text">
                            <p class="why__label">{{ $factor['label'] }}</p>
                            <p class="why__detail">{{ $factor['detail'] }}</p>
                        </div>
                        <p class="why__points">
                            +{{ $points($factor['points']) }}
                            <small>/ {{ $points($factor['max']) }}</small>
                        </p>
                    </li>
                @endforeach
            </ul>

            @if (count($factors) < 5)
                <p class="why__note">{{ __('Questions you left as “no preference” are not counted, so the other parts weigh more.') }}</p>
            @endif
        </div>
    </details>
@endif