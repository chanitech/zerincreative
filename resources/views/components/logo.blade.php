@props([
    // "light" for dark backgrounds, "dark" for light backgrounds.
    'variant' => 'light',
    // "inline" (mark beside wordmark) or "stacked" (mark above wordmark).
    'layout' => 'inline',
])

@php
    $text = $variant === 'light' ? 'text-white' : 'text-navy-900';
@endphp

<span {{ $attributes->class(['inline-flex select-none', $text, 'items-center gap-2.5' => $layout === 'inline', 'flex-col items-center gap-3' => $layout === 'stacked']) }}>
    <x-logo-mark :variant="$variant" @class(['shrink-0', 'h-10 w-auto' => $layout === 'inline', 'h-24 w-auto sm:h-28' => $layout === 'stacked']) />
    <span @class(['flex flex-col leading-none', 'items-end' => $layout === 'inline', 'items-center' => $layout === 'stacked'])>
        <span @class([
            'flex items-center font-display font-medium tracking-[0.16em]',
            'text-[1.35rem]' => $layout === 'inline',
            'text-4xl sm:text-[2.6rem]' => $layout === 'stacked',
        ])>
            ZAR<x-film-i class="mx-[0.08em] h-[0.72em] w-auto" />N
        </span>
        <span @class([
            'font-display font-medium tracking-[0.32em]',
            'mt-0.5 -mr-[0.32em] text-[0.5rem]' => $layout === 'inline',
            'mt-2 -mr-[0.32em] text-sm' => $layout === 'stacked',
        ])>Creative</span>
    </span>
    <span class="sr-only">{{ config('zarin.name') }}</span>
</span>
