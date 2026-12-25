@extends('layouts.public')

@section('title', __('Verify a certificate'))

@section('content')
@php
    $event = $submission?->event;
@endphp

    <section class="section-block">
        <div class="container container--narrow">
            <p class="eyebrow">{{ __('Certificates') }}</p>
            <h1 class="page-title">{{ __('Verify a certificate') }}</h1>
            <p class="lead">{{ __('Enter the certificate number printed at the top of a BantuNet volunteer certificate.') }}</p>

            <form method="GET" action="{{ route('certificates.verify') }}" class="card form">
                <x-form.input name="code" :label="__('Certificate number')" :value="$code"
                              class="input--upper" placeholder="BNC-XXXXXXXX" maxlength="20"
                              autocomplete="off" required :autofocus="$code === ''" />

                <button type="submit" class="btn btn--primary btn--block">{{ __('Check certificate') }}</button>
            </form>

            @if ($searched)
                @if ($valid)
                    <section class="card verify-result verify-result--valid" aria-live="polite">
                        <div class="verify-result__head">
                            <span class="verify-result__icon"><x-icon name="badge-check" size="22" /></span>
                            <div>
                                <h2 class="verify-result__title">{{ __('Valid certificate') }}</h2>
                                <p class="verify-result__text">{{ __('This certificate was issued by BantuNet and matches our records.') }}</p>
                            </div>
                        </div>

                        <dl class="detail-list">
                            <div>
                                <dt>{{ __('Certificate no.') }}</dt>
                                <dd>{{ $submission->certificate_code }}</dd>
                            </div>
                            <div>
                                <dt>{{ __('Volunteer') }}</dt>
                                <dd>{{ $submission->volunteer_name }}</dd>
                            </div>
                            <div>
                                <dt>{{ __('Initiative') }}</dt>
                                <dd>{{ $event->title }}</dd>
                            </div>
                            <div>
                                <dt>{{ __('Organised by') }}</dt>
                                <dd>{{ $event->organization->org_name }}</dd>
                            </div>
                            <div>
                                <dt>{{ __('Date') }}</dt>
                                <dd>{{ $event->event_date->translatedFormat('j F Y') }}</dd>
                            </div>
                            @if ($submission->hoursLabel())
                                <div>
                                    <dt>{{ __('Volunteer hours') }}</dt>
                                    <dd>{{ $submission->hoursLabel() }}</dd>
                                </div>
                            @endif
                            <div>
                                <dt>{{ __('Issued on') }}</dt>
                                <dd>{{ $submission->certificate_issued_at->translatedFormat('j F Y') }}</dd>
                            </div>
                        </dl>
                    </section>
                @elseif ($submission)
                    <section class="card verify-result verify-result--invalid" aria-live="polite">
                        <div class="verify-result__head">
                            <span class="verify-result__icon"><x-icon name="circle-x" size="22" /></span>
                            <div>
                                <h2 class="verify-result__title">{{ __('No longer valid') }}</h2>
                                <p class="verify-result__text">{{ __('This certificate number exists, but the organisation has since changed the attendance record, so the certificate is no longer valid.') }}</p>
                            </div>
                        </div>
                    </section>
                @else
                    <section class="card verify-result verify-result--missing" aria-live="polite">
                        <div class="verify-result__head">
                            <span class="verify-result__icon"><x-icon name="search" size="22" /></span>
                            <div>
                                <h2 class="verify-result__title">{{ __('No certificate found') }}</h2>
                                <p class="verify-result__text">{{ __('Check the number and try again. It starts with BNC- and has 8 letters and numbers after it.') }}</p>
                            </div>
                        </div>
                    </section>
                @endif
            @endif
        </div>
    </section>
@endsection