@props(['src', 'alt' => '', 'lazy' => true])

{{--
    An image from public/assets/images. If the file has not been supplied yet,
    the slot is shown instead, so adding the file is all it takes to use it.
--}}
@if (is_file(public_path("assets/images/{$src}")))
    <img {{ $attributes }} src="{{ asset("assets/images/{$src}") }}" alt="{{ $alt }}" @if ($lazy) loading="lazy" @endif>
@else
    {{ $slot }}
@endif
