{{-- Shows session('success') / session('error') as a toast that slides up, with a 5-second countdown bar --}}
@foreach (['success' => 'circle-check', 'error' => 'circle-x'] as $type => $icon)
    @if (session($type))
        <div class="toast toast--{{ $type }}" role="status" data-toast>
            <x-icon :name="$icon" size="20" class="toast__icon" />
            <span>{{ session($type) }}</span>
            <button type="button" class="toast__close" data-toast-close aria-label="Close">
                <x-icon name="x" size="16" />
            </button>
            <span class="toast__progress" aria-hidden="true"></span>
        </div>
    @endif
@endforeach