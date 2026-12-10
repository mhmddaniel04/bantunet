{{--
    HTML fragment returned by /saved/cards and inserted by app.js.
    data-found-ids tells app.js which saved ids still exist (others are forgotten).
--}}
<div data-found-ids="{{ implode(',', $found) }}">

    @if ($open->isNotEmpty())
        <section class="saved__group" data-saved-group>
            <h2 class="saved__heading">{{ __('Still open') }}</h2>
            <div class="event-grid">
                @foreach ($open as $event)
                    <x-event-card :event="$event" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($closed->isNotEmpty())
        <section class="saved__group saved__group--closed" data-saved-group>
            <h2 class="saved__heading">{{ __('Closed or already happened') }}</h2>
            <div class="event-grid">
                @foreach ($closed as $event)
                    <x-event-card :event="$event" />
                @endforeach
            </div>
        </section>
    @endif
</div>