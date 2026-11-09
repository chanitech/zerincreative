@props(['project', 'images', 'link' => null, 'lightbox' => null, 'itemClass' => 'h-44'])

{{--
    A row of images with equal heights and widths proportional to each image's
    aspect ratio (the mosaic used on the deck slides). On phones it becomes a
    horizontally scrollable strip.
--}}
<div {{ $attributes->class('-mx-5 flex scroll-px-5 snap-x snap-mandatory gap-3 overflow-x-auto px-5 pb-2 [scrollbar-width:none] sm:mx-0 sm:scroll-px-0 sm:overflow-visible sm:px-0 sm:pb-0') }}>
    @foreach ($images as $image)
        <a href="{{ $lightbox ? $image['src'] : ($link ?? route('work.show', $project)) }}"
            class="tile {{ $itemClass }} shrink-0 snap-start sm:h-auto sm:shrink sm:[flex:var(--ratio)_1_0%]"
            style="--ratio: {{ $image['ratio'] }}; aspect-ratio: {{ $image['width'] }} / {{ $image['height'] }};"
            @if ($lightbox) data-lightbox="{{ $lightbox }}" data-caption="{{ $image['alt'] }}" @endif>
            <img src="{{ $image['src'] }}" alt="{{ $image['alt'] }}" width="{{ $image['width'] }}" height="{{ $image['height'] }}"
                loading="lazy" decoding="async" @class(['object-top' => $image['ratio'] < 0.8])>
            @if ($lightbox)
                <span class="absolute right-3 bottom-3 grid size-9 place-items-center rounded-full bg-navy-900/70 text-white opacity-0 backdrop-blur transition [.tile:hover>&]:opacity-100 [.tile:focus-visible>&]:opacity-100">
                    <x-icon name="expand" class="size-4" />
                </span>
            @endif
        </a>
    @endforeach
</div>
