{{--
    Red icon inside a soft pink rounded square (style "Option 4").
    Used for stats, steps and feature lists.

    Usage: <x-icon-chip name="users" />   or   <x-icon-chip name="users" size="sm" />
--}}
@props([
    'name',
    'size' => 'md',   // 'sm' (36px) or 'md' (44px)
])

<span {{ $attributes->class(['icon-chip', 'icon-chip--sm' => $size === 'sm']) }} aria-hidden="true">
    <x-icon :name="$name" :size="$size === 'sm' ? 18 : 21" />
</span>