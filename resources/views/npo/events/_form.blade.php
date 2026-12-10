{{--
    Shared initiative form (create & edit).
    Needs: $event, $categories, $skills, $states, $statuses, $submitLabel
--}}
@php
    $hhmm = fn ($time) => $time ? substr($time, 0, 5) : null;   // "09:00:00" -> "09:00"
    $pinError = $errors->first('latitude') ?: $errors->first('longitude');
@endphp

<x-leaflet />

<div class="card form-card">

    <section class="form-section">
        <h2 class="form-section__title">Basic information</h2>
        <p class="form-section__text">What volunteers see first.</p>

        <div class="form">
            <x-form.input name="title" label="Title" :value="$event->title" maxlength="255" required
                          placeholder="e.g. Weekend tutoring for refugee children" />

            <div class="form-row form-row--2">
                <x-form.select name="category_id" label="Category" :options="$categories"
                               :value="$event->category_id" placeholder="Select category" required />

                <x-form.select name="status" label="Status" :options="$statuses"
                               :value="$event->status" required />
            </div>

            <x-form.textarea name="description" label="Description" rows="7" :value="$event->description" required
                             hint="Describe the activities, who it helps and what volunteers will do. A clear description gives better AI matches." />

            {{-- AI: suggest category & skills from the title + description --}}
            <div class="ai-suggest">
                <button type="button" class="btn btn--secondary btn--sm"
                        data-ai-suggest="{{ route('npo.events.suggest') }}"
                        data-output="#ai-suggest-result">
                    <x-icon name="sparkles" class="icon--twinkle" /> Suggest category & skills with AI
                </button>
                <p id="ai-suggest-result" class="ai-suggest__result" aria-live="polite">
                    Write the title and description, then let AI choose the category and skills for you.
                </p>
            </div>

            <x-form.textarea name="requirements" label="Requirements (optional)" rows="3" :value="$event->requirements"
                             placeholder="e.g. Wear covered shoes. Bring a water bottle." />
        </div>
    </section>

    <section class="form-section">
        <h2 class="form-section__title">When & where</h2>
        <p class="form-section__text">Applications close automatically after the deadline (or the event date).</p>

        <div class="form">
            <div class="form-row form-row--3">
                <x-form.input name="event_date" label="Event date" type="date"
                              :value="$event->event_date?->format('Y-m-d')" required />
                <x-form.input name="start_time" label="Start time" type="time"
                              :value="$hhmm($event->start_time)" required />
                <x-form.input name="end_time" label="End time (optional)" type="time"
                              :value="$hhmm($event->end_time)" />
            </div>

            <div class="form-row form-row--2">
                <x-form.input name="location" label="Venue / address" :value="$event->location" required
                              placeholder="e.g. Taman Rimba Kiara, TTDI" />
                <x-form.select name="state" label="State" :options="$states"
                               :value="$event->state" placeholder="Select state" required />
            </div>

            {{-- Map pin (public/js/map.js). Optional: without a pin, the town or state is used. --}}
            <div class="field">
                <span class="field__label">Pin on the map (optional)</span>

                <div class="pick-map" data-pick-map
                     data-lat-input="latitude" data-lng-input="longitude"
                     data-state-input="state" data-location-input="location"
                     data-states="{{ json_encode(\App\Support\MalaysiaPlaces::stateViews()) }}"
                     data-failed="The map could not load. You can still save — the pin will be placed on the town or state."
                     data-msg-placed="Pin placed. Drag it to fine-tune."
                     data-msg-cleared="Pin removed. We will place it on the town or state when you save."
                     data-msg-need-venue="Type the venue / address first."
                     data-msg-searching="Searching OpenStreetMap…"
                     data-msg-found="Found it. Drag the pin if it is not exactly right."
                     data-msg-not-found="Address not found. Click on the map to place the pin yourself.">
                    <div class="pick-map__tools">
                        <button type="button" class="btn btn--secondary btn--sm" data-pick-find><x-icon name="search" size="16" /> Find venue on map</button>
                        <button type="button" class="btn btn--ghost btn--sm" data-pick-clear><x-icon name="x" size="16" /> Remove pin</button>
                        <p class="pick-map__status" data-pick-status aria-live="polite">Click the map or drag the pin to the exact spot.</p>
                    </div>
                    <div class="pick-map__canvas" data-map-canvas role="application" aria-label="Map: click to place the initiative pin"></div>
                </div>

                <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', $event->latitude) }}">
                <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', $event->longitude) }}">

                @if ($pinError)
                    <p class="field__error">{{ $pinError }}</p>
                @else
                    <p class="field__hint">Volunteers see this pin on the map. If you skip it, BantuNet places it on the town in your address (or the state capital).</p>
                @endif
            </div>

            <div class="form-row form-row--2">
                <x-form.input name="application_deadline" label="Application deadline (optional)" type="date"
                              :value="$event->application_deadline?->format('Y-m-d')"
                              hint="Leave empty to accept applications until the event date." />
                <x-form.input name="capacity" label="Volunteers needed (optional)" type="number" min="1"
                              :value="$event->capacity"
                              hint="Leave empty for no limit." />
            </div>
        </div>
    </section>

    <section class="form-section">
        <h2 class="form-section__title">Skills needed</h2>
        <p class="form-section__text">Pick 1–6 skills. These are used for filtering and Smart AI Matching.</p>

        <div class="form">
            <x-form.checkbox-group name="skills" label="Skills" :options="$skills"
                                   :selected="$event->skills->pluck('skill_id')->all()" />
        </div>
    </section>

    <section class="form-section">
        <h2 class="form-section__title">Photo & visibility</h2>

        <div class="form">
            <x-form.image name="image" label="Cover photo (optional)" :current-url="$event->imageUrl()"
                          hint="JPG, PNG or WEBP, up to 2 MB. Landscape photos look best." />

            <x-form.checkbox name="is_featured" :checked="$event->is_featured">
                Feature this initiative on the home page
            </x-form.checkbox>
        </div>
    </section>

    <div class="form-actions">
        <a href="{{ route('npo.events.index') }}" class="btn btn--ghost">Cancel</a>
        <button type="submit" class="btn btn--primary">{{ $submitLabel }}</button>
    </div>
</div>