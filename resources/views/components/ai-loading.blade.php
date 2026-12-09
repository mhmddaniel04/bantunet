{{--
    Full-screen "AI is thinking" screen with shimmering cards (animation A6).
    Shown by motion.js when a form with data-ai-loading="#ai-loading" is sent.

    Usage: <form ... data-ai-loading="#ai-loading"> ... </form>
           <x-ai-loading />
--}}
@props(['id' => 'ai-loading'])

<div id="{{ $id }}" class="ai-loading" hidden role="status" aria-live="polite">
    <div class="ai-loading__box">
        <p class="ai-loading__msg">
            <x-icon name="sparkles" size="20" class="icon--pulse" />
            <span data-ai-messages="Reading your answers…|Comparing with every open initiative…|Checking skills, cause and location…|Ranking your best matches…">Reading your answers…</span>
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