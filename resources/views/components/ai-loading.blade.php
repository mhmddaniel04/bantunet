{{--
    Full-screen "AI is thinking" screen with shimmering cards (animation A6).
    Shown by motion.js when a form with data-ai-loading="#ai-loading" is sent.

    Usage: <form ... data-ai-loading="#ai-loading"> ... </form>
           <x-ai-loading />
--}}
@props(['id' => 'ai-loading'])

@php
    $messages = [
        __('Reading your answers…'),
        __('Comparing with every open initiative…'),
        __('Checking skills, cause and location…'),
        __('Ranking your best matches…'),
    ];
@endphp

<div id="{{ $id }}" class="ai-loading" hidden role="status" aria-live="polite">
    <div class="ai-loading__box">
        <p class="ai-loading__msg">
            <x-icon name="sparkles" size="20" class="icon--pulse" />
            <span data-ai-messages="{{ implode('|', $messages) }}">{{ $messages[0] }}</span>
        </p>
        @for ($i = 0; $i < 3; $i++)
            <div class="skeleton-card">
                <div class="skeleton skeleton--media"></div>
                <div class="skeleton-card__lines">
                    <div class="skeleton skeleton--line"></div>
                    <div class="skeleton skeleton--line"></div>
                    <div class="skeleton skeleton--line skeleton--short"></div>
                </div>
            </div>
        @endfor
    </div>
</div>