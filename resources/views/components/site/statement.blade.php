{{-- "A great product deserves a great brand." --}}
<section {{ $attributes->class('relative isolate overflow-hidden bg-white') }}>
    <x-logo-mark variant="dark" class="pointer-events-none absolute top-1/2 left-1/2 -z-10 w-[min(62rem,140%)] -translate-x-1/2 -translate-y-1/2 opacity-[0.045]" />

    <div class="container-site py-24 sm:py-32 lg:py-40">
        <div class="mx-auto max-w-5xl text-center">
            <p class="flex flex-col items-center gap-5 text-lg leading-relaxed text-navy-900 sm:flex-row sm:text-left sm:text-xl lg:text-2xl" data-reveal>
                <x-brand-dots class="shrink-0 text-xl" />
                <span class="text-pretty">A great product can still go unnoticed when its brand does not clearly communicate its value.</span>
            </p>
            <blockquote class="mt-16 sm:mt-24" data-reveal style="--reveal-delay: 120ms">
                <p class="font-elegant text-4xl leading-tight font-semibold tracking-wide text-navy-900 italic sm:text-5xl lg:text-6xl">
                    &ldquo;A great product deserves a great brand&rdquo;.
                </p>
            </blockquote>
        </div>
    </div>
    <div class="h-2.5 bg-brand-blue"></div>
</section>
