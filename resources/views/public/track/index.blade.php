@extends('layouts.public')

@section('title', __('Track your application'))

@section('content')
    <section class="section-block">
        <div class="container container--narrow">
            <p class="eyebrow">{{ __('Track') }}</p>
            <h1 class="page-title">{{ __('Track your application') }}</h1>
            <p class="lead">
                {!! __('Enter the tracking code from your confirmation email (for example :code) and the email address you applied with.', ['code' => '<strong>BN-7K2QX9</strong>']) !!}
            </p>

            <form method="POST" action="{{ route('track.lookup') }}" class="card form">
                @csrf

                <x-form.input name="tracking_code" :label="__('Tracking code')" :value="$code"
                              class="input--upper" placeholder="BN-XXXXXX" maxlength="12"
                              autocomplete="off" required :autofocus="$code === ''" />

                <x-form.input name="volunteer_email" :label="__('Email')" type="email"
                              autocomplete="email" required :autofocus="$code !== ''" />

                <button type="submit" class="btn btn--primary btn--block">{{ __('Check status') }}</button>
            </form>

            <p class="help-text">
                {{ __('Lost your code? Search your inbox (and spam folder) for “Application received”.') }}
            </p>
        </div>
    </section>
@endsection