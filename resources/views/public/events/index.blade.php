@extends('layouts.public')

@section('title', __('Browse initiatives'))

@section('content')
@php
    // Links for the List | Map switch keep the current filters (and drop the page number).
    $listUrl = route('events.index', request()->except(['view', 'page']));
    $mapUrl  = route('events.index', [...request()->except(['view', 'page']), 'view' => 'map']);
    $clearUrl = route('events.index', $mode === 'map' ? ['view' => 'map'] : []);
@endphp

    @if ($mode === 'map')
        <x-leaflet cluster />
    @endif

    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">{{ __('Browse') }}</p>
            <h1 class="page-title">{{ __('Volunteer initiatives') }}</h1>
            <p class="lead">{{ __('Search open opportunities from registered non-profits across Malaysia.') }}</p>
        </div>
    </section>

    <section class="section-block section-block--tight">
        <div class="container">

            {{-- Filters (GET form, so results can be bookmarked or shared) --}}
            <form method="GET" action="{{ route('events.index') }}" class="card filters">
                @if ($mode === 'map')
                    <input type="hidden" name="view" value="map">
                @endif

                <div class="filters__search">
                    <label for="q" class="field__label">{{ __('Search') }}</label>
                    <input id="q" name="q" type="search" class="input"
                           value="{{ $filters['q'] ?? '' }}"
                           placeholder="{{ __('Title, organisation or place, e.g. tutoring, Penang') }}">
                </div>

                <x-form.select name="category" :label="__('Category')" :options="$options['categories']"
                               :value="$filters['category'] ?? null" :placeholder="__('All categories')" />

                <x-form.select name="state" :label="__('State')" :options="$options['states']"
                               :value="$filters['state'] ?? null" :placeholder="__('All states')" />

                <x-form.select name="skill" :label="__('Skill')" :options="$options['skills']"
                               :value="$filters['skill'] ?? null" :placeholder="__('Any skill')" />

                <x-form.select name="when" :label="__('When')" :options="$options['dates']"
                               :value="$filters['when'] ?? null" :placeholder="__('Any date')" />

                <x-form.select name="sort" :label="__('Sort by')" :options="$options['sort']"
                               :value="$filters['sort'] ?? 'soonest'" />

                <div class="filters__actions">
                    <button type="submit" class="btn btn--primary">{{ __('Search') }}</button>
                    @if ($filters)
                        <a href="{{ $clearUrl }}" class="btn btn--ghost">{{ __('Clear') }}</a>
                    @endif
                </div>
            </form>

            {{-- Results --}}
            <div class="results-bar">
                <p>
                    {!! trans_choice(':count initiative found|:count initiatives found', $events->total(), ['count' => '<strong>'.$events->total().'</strong>']) !!}
                </p>
                <div class="results-bar__end">
                    @if ($mode === 'list' && $events->hasPages())
                        <p>{{ __('Page :current of :last', ['current' => $events->currentPage(), 'last' => $events->lastPage()]) }}</p>
                    @endif

                    <nav class="view-switch" aria-label="{{ __('Show results as') }}">
                        <a href="{{ $listUrl }}" @if ($mode === 'list') aria-current="page" @endif><x-icon name="list" size="16" /> {{ __('List') }}</a>
                        <a href="{{ $mapUrl }}" @if ($mode === 'map') aria-current="page" @endif><x-icon name="map" size="16" /> {{ __('Map') }}</a>
                    </nav>
                </div>
            </div>

            @if ($events->isEmpty())
                <x-empty-state :title="__('No initiatives found')"
                               :action="$clearUrl" :action-label="__('Clear all filters')">
                    {{ __('Try a different keyword, category or state.') }}
                </x-empty-state>
            @elseif ($mode === 'map')
                {{-- Leaflet map (public/js/map.js). Pins are the same filtered initiatives, up to 300. --}}
                <div class="card event-map"
                     data-event-map
                     data-pins="{{ json_encode($pins) }}"
                     data-cta="{{ __('View details') }}"
                     data-failed="{{ __('The map could not load. Check your internet connection, or switch to the list.') }}"
                     data-locate-failed="{{ __('Could not get your location') }}">
                    <div class="event-map__canvas" data-map-canvas role="region" aria-label="{{ __('Map of initiatives') }}"></div>

                    <div class="event-map__tools">
                        <button type="button" class="btn btn--secondary btn--sm" data-map-locate hidden>
                            <x-icon name="locate" size="16" /> <span data-map-locate-text>{{ __('Near me') }}</span>
                        </button>
                    </div>
                </div>

                <p class="event-map__note">
                    {{ __('Tap a pin to see the initiative. Numbered circles group initiatives that are close together.') }}
                    @if ($events->total() > count($pins))
                        {{ __('Showing :shown of :total on the map — add a filter to narrow it down.', ['shown' => count($pins), 'total' => $events->total()]) }}
                    @endif
                </p>
            @else
                <div class="event-grid">
                    @foreach ($events as $event)
                        <x-event-card :event="$event" />
                    @endforeach
                </div>

                {{ $events->links() }}
            @endif
        </div>
    </section>

@endsection