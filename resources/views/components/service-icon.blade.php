@props(['service', 'size' => 'md'])

@php
    $accent = [
        'green' => 'text-brand-green',
        'yellow' => 'text-brand-yellow',
        'blue' => 'text-brand-blue',
        'red' => 'text-brand-red',
    ][$service->accent] ?? 'text-brand-blue';

    [$box, $icon] = match ($size) {
        'sm' => ['size-14 rounded-xl', 'size-7'],
        'lg' => ['size-24 sm:size-28', 'size-12 sm:size-14'],
        default => ['size-20 sm:size-[5.5rem]', 'size-10 sm:size-11'],
    };
@endphp

<span {{ $attributes->class(['icon-box', $box, $accent]) }}>
    <x-icon :name="$service->icon" :class="$icon" />
</span>
