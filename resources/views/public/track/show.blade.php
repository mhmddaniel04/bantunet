@extends('layouts.public')

@section('title', __('Application :code', ['code' => $submission->tracking_code]))

@section('content')
@php
    use App\Models\Submission;

    $event = $submission->event;
    $organization = $event->organization;
    $status = $submission->review_status;
    $isPending = $status === Submission::STATUS_PENDING;

    [$decisionTitle, $decisionText] = match ($status) {
        Submission::STATUS_APPROVED  => [__('Approved — see you there!'), __('The organisation will contact you with any final details.')],
        Submission::STATUS_REJECTED  => [__('Not selected this time'), __('Thank you for applying. Other initiatives may suit you.')],
        Submission::STATUS_WITHDRAWN => [__('Withdrawn'), __('You withdrew this application.')],
        default                      => [__('Decision'), __('You will receive an email when a decision is made.')],
    };

    $steps = [
        [
            'title' => __('Application submitted'),
            'text'  => $submission->created_at->translatedFormat('j M Y, g:i A'),
            'state' => 'done',
            'icon'  => 'check',
        ],
        [
            'title' => __('Review by :org', ['org' => $organization->org_name]),
            'text'  => $submission->reviewed_at
                ? __('Reviewed on :date', ['date' => $submission->reviewed_at->translatedFormat('j M Y')])
                : ($isPending ? __('The organisation is reviewing applications.') : __('Not reviewed.')),
            'state' => $isPending ? 'current' : 'done',
            'icon'  => $isPending ? null : 'check',
        ],
        [
            'title' => $decisionTitle,
            'text'  => $decisionText,
            'state' => $isPending ? 'upcoming' : strtolower($status),
            'icon'  => match ($status) {
                Submission::STATUS_APPROVED  => 'check',
                Submission::STATUS_REJECTED  => 'x',
                Submission::STATUS_WITHDRAWN => 'minus',
                default                      => null,
            },
        ],
    ];
@endphp

    <section class="section-block section-block--tight">
        <div class="container">

            @if (session('just_applied'))
                <div class="success-banner">
                    <span class="success-banner__icon"><x-icon name="check" size="22" class="icon--draw" /></span>
                    <div>
                        <h2 class="success-banner__title">{{ __('Application sent!') }}</h2>
                        <p>
                            {!! __('Your tracking code is :code. We have emailed it to :email — keep it to check your status later.', [
                                'code'  => '<span class="tracking-code">'.e($submission->tracking_code).'</span>',
                                'email' => '<strong>'.e($submission->volunteer_email).'</strong>',
                            ]) !!}
                        </p>
                    </div>
                </div>
            @endif

            <x-page-header :eyebrow="__('Tracking code :code', ['code' => $submission->tracking_code])"
                           :title="__('Hi, :name', ['name' => Str::before($submission->volunteer_name, ' ')])">
                <span class="{{ $submission->statusBadgeClass() }}">{{ __($status) }}</span>
            </x-page-header>

            <div class="track-grid">

                {{-- Progress --}}
                <section class="card">
                    <h2 class="card__title">{{ __('Progress') }}</h2>

                    <ol class="timeline">
                        @foreach ($steps as $step)
                            <li class="timeline__item is-{{ $step['state'] }}">
                                <span class="timeline__dot">@if ($step['icon']) <x-icon :name="$step['icon']" size="13" /> @endif</span>
                                <div>
                                    <p class="timeline__title">{{ $step['title'] }}</p>
                                    <p class="timeline__text">{{ $step['text'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>

                    @if ($submission->reviewer_note && ! $isPending)
                        <div class="track-section">
                            <h3>{{ __('Note from :org', ['org' => $organization->org_name]) }}</h3>
                            <div class="note-box">{{ $submission->reviewer_note }}</div>
                        </div>
                    @endif

                    @if ($submission->hasCertificate())
                        {{-- Attended: thank-you + certificate download --}}
                        <div class="track-section cert-ready">
                            <span class="cert-ready__icon"><x-icon name="award" size="22" /></span>
                            <div>
                                <h3 class="cert-ready__title">{{ __('Your certificate is ready') }}</h3>
                                <p>
                                    {{ __('Thank you for volunteering with :org!', ['org' => $organization->org_name]) }}
                                    @if ($submission->hoursLabel())
                                        {{ __('You gave :hours hours of your time.', ['hours' => $submission->hoursLabel()]) }}
                                    @endif
                                </p>
                                <p class="cert-ready__code">{{ __('Certificate no. :code', ['code' => $submission->certificate_code]) }}</p>

                                <div class="cert-ready__actions">
                                    <a href="{{ route('track.certificate', $submission) }}" class="btn btn--primary btn--sm">
                                        <x-icon name="download" /> {{ __('Download certificate (PDF)') }}
                                    </a>
                                    <a href="{{ route('certificates.verify', $submission->certificate_code) }}" class="link" target="_blank">
                                        {{ __('Verification page') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @elseif ($status === Submission::STATUS_APPROVED)
                        <div class="track-section alert alert--success">
                            <strong>{{ __('What’s next?') }}</strong>
                            {{ __('Arrive 15 minutes early on :date.', ['date' => $event->event_date->translatedFormat('j F')]) }}
                            @if ($event->requirements)
                                {{ __('Remember: :requirements', ['requirements' => $event->requirements]) }}
                            @endif
                        </div>

                        {{-- Put it in their calendar, with the tracking code in the description --}}
                        <x-share-actions :event="$event" :share="false"
                                         :note="__('Your BantuNet tracking code: :code', ['code' => $submission->tracking_code])"
                                         class="track-section" />
                    @endif

                    @if ($canWithdraw)
                        <form method="POST" action="{{ route('track.withdraw', $submission) }}" class="withdraw-form"
                              data-confirm="{{ __('Withdraw your application? The organisation will no longer expect you.') }}">
                            @csrf
                            <p class="text-muted" style="margin-bottom: 12px;">{{ __('Can’t make it anymore? Let the organisation know by withdrawing.') }}</p>
                            <button type="submit" class="btn btn--danger btn--sm">{{ __('Withdraw application') }}</button>
                            @error('withdraw') <p class="field__error">{{ $message }}</p> @enderror
                        </form>
                    @endif
                </section>

                {{-- Initiative summary --}}
                <aside class="card summary-card">
                    <span class="chip">{{ __($event->category->name) }}</span>
                    <h2 class="summary-card__title">{{ $event->title }}</h2>
                    <p class="text-muted">{{ __('by :org', ['org' => $organization->org_name]) }}</p>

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
                            <dt>{{ __('Organisation contact') }}</dt>
                            <dd><a href="mailto:{{ $organization->org_email }}" class="link">{{ $organization->org_email }}</a></dd>
                        </div>
                    </dl>

                    <a href="{{ route('events.show', $event) }}" class="btn btn--secondary btn--block" style="margin-top: 24px;">{{ __('View initiative') }}</a>
                </aside>
            </div>
        </div>
    </section>
@endsection