@extends('layouts.public')

@section('title', __('Apply: :title', ['title' => $event->title]))

@section('content')
    <section class="section-block section-block--tight">
        <div class="container">
            <nav class="breadcrumb" aria-label="{{ __('Breadcrumb') }}">
                <a href="{{ route('events.show', $event) }}"><x-icon name="arrow-left" /> {{ __('Back to initiative') }}</a>
            </nav>

            <div class="apply-layout">

                {{-- Form --}}
                <div>
                    <p class="eyebrow" style="margin-top: 16px;">{{ __('Volunteer application') }}</p>
                    <h1 class="page-title">{{ __('Apply to :title', ['title' => $event->title]) }}</h1>
                    <p class="lead">{{ __('No account needed. You will receive a tracking code to follow your application.') }}</p>

                    @error('event')
                        <p class="alert alert--error">{{ $message }}</p>
                    @enderror

                    @if ($source === \App\Models\Submission::SOURCE_SMART_MATCH)
                        <p class="alert alert--success"><x-icon name="sparkles" class="icon--twinkle" /> {{ __('Recommended for you by Smart AI Match (:percent% match)', ['percent' => number_format($matchScore)]) }}</p>
                    @endif

                    <form method="POST" action="{{ route('events.apply.store', $event) }}"
                          enctype="multipart/form-data" class="card form-card">
                        @csrf
                        <input type="hidden" name="source" value="{{ old('source', $source) }}">
                        <input type="hidden" name="match_score" value="{{ old('match_score', $matchScore) }}">

                        <section class="form-section">
                            <h2 class="form-section__title">{{ __('About you') }}</h2>
                            <div class="form">
                                <x-form.input name="volunteer_name" :label="__('Full name')" autocomplete="name" required autofocus />

                                <div class="form-row form-row--2">
                                    <x-form.input name="volunteer_email" :label="__('Email')" type="email" autocomplete="email"
                                                  :hint="__('Your tracking code will be sent here.')" required />
                                    <x-form.input name="volunteer_phone" :label="__('Phone')" type="tel" autocomplete="tel"
                                                  placeholder="012-345 6789" required />
                                </div>

                                <div class="form-row form-row--2">
                                    <x-form.input name="age" :label="__('Age')" type="number" min="13" max="100" required />
                                    <x-form.select name="gender" :label="__('Gender')" :options="$genders"
                                                   :placeholder="__('Select')" required />
                                </div>
                            </div>
                        </section>

                        <section class="form-section">
                            <h2 class="form-section__title">{{ __('Availability & logistics') }}</h2>
                            <div class="form">
                                <div class="form-row form-row--2">
                                    <x-form.select name="availability" :label="__('When are you usually free?')" :options="$availability"
                                                   :placeholder="__('Select')" required />
                                    <x-form.select name="tshirt_size" :label="__('T-shirt size')" :options="$tshirtSizes"
                                                   :placeholder="__('Select size')" required />
                                </div>
                            </div>
                        </section>

                        <section class="form-section">
                            <h2 class="form-section__title">{{ __('Emergency contact') }}</h2>
                            <p class="form-section__text">{{ __('Only used if something happens during the activity.') }}</p>
                            <div class="form">
                                <div class="form-row form-row--2">
                                    <x-form.input name="emergency_name" :label="__('Name & relationship')"
                                                  :placeholder="__('e.g. Aminah binti Ali (Mother)')" required />
                                    <x-form.input name="emergency_phone" :label="__('Phone')" type="tel"
                                                  placeholder="013-456 7890" required />
                                </div>
                            </div>
                        </section>

                        <section class="form-section">
                            <h2 class="form-section__title">{{ __('Experience') }}</h2>
                            <div class="form">
                                <x-form.textarea name="skills_summary" :label="__('Relevant skills or experience (optional)')" rows="4"
                                                 :placeholder="__('e.g. I tutor primary school students and have basic first aid training.')" />

                                <x-form.file name="resume" :label="__('Résumé (optional)')" accept=".pdf,.doc,.docx"
                                             :hint="__('PDF or Word, up to 2 MB. Only this organisation can see it.')" />
                            </div>
                        </section>

                        <section class="form-section">
                            <x-form.checkbox name="consent" boxed>
                                {{ __('I agree that :org may use my details to process this application and contact me about this initiative, in line with the Personal Data Protection Act 2010.', ['org' => $event->organization->org_name]) }}
                            </x-form.checkbox>
                        </section>

                        <div class="form-actions">
                            <a href="{{ route('events.show', $event) }}" class="btn btn--ghost">{{ __('Cancel') }}</a>
                            <button type="submit" class="btn btn--primary">{{ __('Submit application') }}</button>
                        </div>
                    </form>
                </div>

                {{-- Summary of the initiative --}}
                <aside class="apply-layout__aside">
                    <div class="card summary-card">
                        <span class="chip">{{ __($event->category->name) }}</span>
                        <h2 class="summary-card__title">{{ $event->title }}</h2>
                        <p class="text-muted">{{ __('by :org', ['org' => $event->organization->org_name]) }}</p>

                        <dl class="detail-list">
                            <div>
                                <dt>{{ __('Date') }}</dt>
                                <dd>{{ $event->event_date->translatedFormat('l, j F Y') }}</dd>
                            </div>
                            <div>
                                <dt>{{ __('Time') }}</dt>
                                <dd>{{ $event->timeRange() }}</dd>
                            </div>
                            <div>
                                <dt>{{ __('Location') }}</dt>
                                <dd>{{ $event->location }}, {{ $event->state }}</dd>
                            </div>
                            <div>
                                <dt>{{ __('Apply by') }}</dt>
                                <dd>{{ $event->closingDate()->translatedFormat('j F Y') }}</dd>
                            </div>
                            <div>
                                <dt>{{ __('Volunteers') }}</dt>
                                <dd><x-spots-meter :event="$event" /></dd>
                            </div>
                        </dl>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection