@props([
    'eyebrow' => null,
    'title',
    'intro' => null,
    // Finish the heading with the blue full stop used throughout the deck.
    'dot' => true,
])

{{-- Navy page header used at the top of inner pages. --}}
<section {{ $attributes->class('relative isolate overflow-hidden bg-navy-radial pt-36 pb-20 text-white sm:pt-44 sm:pb-28') }}>
    <div class="bg-grid-faint absolute inset-0 -z-10 [mask-image:linear-gradient(to_bottom,black,transparent)]"></div>
    <x-site.bezier class="pointer-events-none absolute top-24 right-0 -z-10 hidden w-[30rem] opacity-80 md:block" />

    <div class="container-site">
        <div class="max-w-4xl" data-reveal>
            @if ($eyebrow)
                <p class="eyebrow flex items-center gap-4">
                    <x-brand-dots class="text-[0.9rem]" />
                    {{ $eyebrow }}
                </p>
            @endif
            <h1 class="heading-xl mt-6 text-balance">{{ $title }}@if ($dot)<span class="dot">.</span>@endif</h1>
            @if ($intro)
                <p class="lead-italic mt-7 max-w-3xl text-pretty text-white/80">{{ $intro }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
</section>
