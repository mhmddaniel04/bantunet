@extends('layouts.public')

@section('title', __('Browse initiatives'))

@section('content')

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
                        <a href="{{ route('events.index') }}" class="btn btn--ghost">{{ __('Clear') }}</a>
                    @endif
                </div>
            </form>

            {{-- Results --}}
            <div class="results-bar">
                <p>
                    {!! trans_choice(':count initiative found|:count initiatives found', $events->total(), ['count' => '<strong>'.$events->total().'</strong>']) !!}
                </p>
                @if ($events->hasPages())
                    <p>{{ __('Page :current of :last', ['current' => $events->currentPage(), 'last' => $events->lastPage()]) }}</p>
                @endif
            </div>

            @if ($events->isEmpty())
                <x-empty-state :title="__('No initiatives found')"
                               :action="route('events.index')" :action-label="__('Clear all filters')">
                    {{ __('Try a different keyword, category or state.') }}
                </x-empty-state>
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