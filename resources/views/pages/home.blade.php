<x-layouts.app>
    <x-slot:head>
        <script type="application/ld+json">
            {!! json_encode(array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => config('zarin.name'),
                'url' => url('/'),
                'logo' => asset('apple-touch-icon.png'),
                'description' => config('zarin.description'),
                'slogan' => config('zarin.tagline'),
                'email' => config('zarin.contact.email'),
                'telephone' => config('zarin.contact.phone'),
                'sameAs' => array_values(config('zarin.social')),
            ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
        </script>
    </x-slot:head>

    {{-- Hero ------------------------------------------------------------- --}}
    <section class="relative isolate bg-navy-900 text-white lg:grid lg:min-h-[100svh] lg:grid-cols-[minmax(0,1fr)_2rem_minmax(0,1.12fr)]">
        <div class="relative flex flex-col justify-between px-5 pt-36 pb-14 sm:px-8 sm:pt-44 lg:pr-12 lg:pb-16 lg:pl-[max(3rem,calc((100vw-80rem)/2+3rem))]">
            <div class="bg-grid-faint absolute inset-0 -z-10 [mask-image:radial-gradient(70%_60%_at_30%_40%,black,transparent)]"></div>

            <x-brand-dots class="text-[1.05rem]" data-reveal />

            <div class="my-16 lg:my-0" data-reveal style="--reveal-delay: 100ms">
                <h1 class="font-elegant text-[3.6rem] leading-[0.95] font-semibold tracking-tight sm:text-8xl xl:text-[7.25rem]">
                    Zarin Creative
                </h1>
                <p class="mt-6 max-w-xl font-display text-[1.65rem] leading-tight font-bold text-brand-blue sm:text-4xl xl:text-[2.75rem]">
                    Great products deserve great brands.
                </p>
                <span class="mt-6 block h-1 w-5 bg-brand-blue"></span>
                <p class="mt-5 text-lg text-white/90 sm:text-xl">{{ config('zarin.tagline') }}</p>

                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="{{ route('work.index') }}" class="btn btn-primary">
                        View selected work <x-icon name="arrow-right" class="size-4" />
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-light">Start a project</a>
                </div>
            </div>

            <p class="text-sm text-white/85 sm:text-base" data-reveal style="--reveal-delay: 200ms">
                In collaboration with {{ config('zarin.partner.name') }}.
            </p>
        </div>

        {{-- Blue divider bar (vertical on desktop, horizontal on mobile) --}}
        <div class="h-3 bg-brand-blue lg:h-auto" aria-hidden="true"></div>

        <div class="relative min-h-[26rem] overflow-hidden sm:min-h-[34rem] lg:min-h-0">
            <img src="{{ asset('images/hero/zarin-office.webp') }}" alt="The Zarin Creative logo on the studio reception wall"
                width="1034" height="1110" fetchpriority="high"
                class="absolute inset-0 h-full w-full object-cover object-[50%_35%]">
            <div class="absolute inset-0 bg-gradient-to-t from-navy-950/40 via-transparent to-transparent lg:bg-gradient-to-r lg:from-navy-950/30"></div>
        </div>
    </section>

    {{-- Statement -------------------------------------------------------- --}}
    <x-site.statement />

    {{-- About & services --------------------------------------------------- --}}
    <section class="relative isolate overflow-hidden bg-navy-radial text-white">
        <img src="{{ asset('images/about/studio-desk.webp') }}" alt="" aria-hidden="true" loading="lazy"
            class="pointer-events-none absolute bottom-0 left-0 -z-10 hidden w-[55%] max-w-[60rem] opacity-90 [mask-image:radial-gradient(120%_110%_at_20%_100%,black_45%,transparent_72%)] lg:block">

        <div class="container-site grid grid-cols-1 gap-16 py-24 sm:py-32 lg:grid-cols-2 lg:gap-0">
            <div class="lg:pr-16 lg:pb-64" data-reveal>
                <x-logo layout="stacked" />
                <h2 class="mt-14 font-serif text-5xl font-bold tracking-tight text-brand-blue sm:text-6xl">About Our Work</h2>
                <p class="mt-8 text-lg leading-relaxed text-white/90 sm:text-xl">
                    At <strong class="font-bold text-white">ZARIN Creative</strong>, we bring strategy, design, storytelling, and digital technology
                    together to transform ideas into memorable brand experiences. We help businesses find their voice, express their value,
                    earn trust, and create meaningful connections with their audiences.
                </p>
                <a href="{{ route('about') }}" class="link-arrow mt-8 text-base">More about us <x-icon name="arrow-right" class="size-4" /></a>
            </div>

            <div class="lg:border-l lg:border-brand-blue/40 lg:pl-16">
                <ul class="divide-y divide-brand-blue/30">
                    @foreach ($services as $service)
                        <li data-reveal style="--reveal-delay: {{ $loop->index * 90 }}ms">
                            <a href="{{ route('services') }}#{{ $service->slug }}" class="group flex items-center gap-6 py-8 sm:gap-8">
                                <x-service-icon :service="$service" class="transition duration-300 group-hover:-translate-y-1 group-hover:border-brand-blue" />
                                <span class="h-16 w-px shrink-0 bg-brand-blue/40"></span>
                                <span class="min-w-0">
                                    <span class="flex items-center gap-3 font-display text-3xl font-bold tracking-tight sm:text-[2.6rem]">
                                        {{ $service->name }}
                                        <x-icon name="arrow-right" class="size-6 -translate-x-2 text-brand-blue opacity-0 transition duration-300 group-hover:translate-x-0 group-hover:opacity-100" />
                                    </span>
                                    <span class="mt-2 block text-base text-white/85 sm:text-lg">{{ $service->tagline }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Selected work ------------------------------------------------------- --}}
    @foreach ($categories as $category)
        <x-work.category-showcase :category="$category" :number="$loop->iteration" />
    @endforeach

    @if ($projectCount > 0)
        <div class="bg-white py-14 text-center">
            <a href="{{ route('work.index') }}" class="btn btn-dark">
                Browse all {{ $projectCount }} projects <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>
    @endif

    <x-site.cta />
</x-layouts.app>
