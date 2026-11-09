<x-layouts.app title="About" description="Zarin Creative brings strategy, design, storytelling and digital technology together to help businesses find their voice, express their value and earn trust.">
    <x-site.page-hero
        eyebrow="About us"
        title="About Our Work"
        intro="We bring strategy, design, storytelling, and digital technology together to transform ideas into memorable brand experiences." />

    {{-- Story ---------------------------------------------------------------- --}}
    <section class="bg-white">
        <div class="container-site grid grid-cols-1 items-center gap-14 py-24 sm:py-32 lg:grid-cols-[1.05fr_1fr] lg:gap-20">
            <div data-reveal>
                <p class="eyebrow">Who we are</p>
                <h2 class="heading-lg mt-5 text-balance">We help businesses find their voice<span class="dot">.</span></h2>
                <div class="mt-8 space-y-6 text-lg leading-relaxed text-navy-900/80">
                    <p>
                        At <strong class="font-bold text-navy-900">ZARIN Creative</strong>, we believe a great product can still go unnoticed when
                        its brand does not clearly communicate its value. That is the gap we close.
                    </p>
                    <p>
                        We help businesses find their voice, express their value, earn trust, and create meaningful connections with their
                        audiences, combining clear strategy with distinctive design, compelling content and dependable digital technology.
                    </p>
                </div>
            </div>
            <div class="relative" data-reveal style="--reveal-delay: 120ms">
                <div class="tile aspect-[4/5] sm:aspect-[5/4] lg:aspect-[4/5]">
                    <img src="{{ asset('images/hero/zarin-office.webp') }}" alt="The Zarin Creative studio reception" width="1034" height="1110" loading="lazy" class="object-[50%_35%]">
                </div>
                <div class="absolute -bottom-8 -left-4 hidden max-w-xs rounded-2xl bg-navy-900 p-7 text-white shadow-2xl sm:block lg:-left-10">
                    <x-brand-dots class="text-sm" />
                    <p class="mt-4 font-elegant text-2xl leading-snug font-semibold italic">&ldquo;A great product deserves a great brand&rdquo;.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Pillars -------------------------------------------------------------- --}}
    <section class="relative isolate overflow-hidden bg-navy-radial text-white">
        <img src="{{ asset('images/about/studio-desk.webp') }}" alt="" aria-hidden="true" loading="lazy"
            class="pointer-events-none absolute right-0 bottom-0 -z-10 w-full max-w-[60rem] opacity-30 [mask-image:linear-gradient(to_top,black_40%,transparent)]">

        <div class="container-site py-24 sm:py-32">
            <div class="max-w-3xl" data-reveal>
                <p class="eyebrow">What we do</p>
                <h2 class="heading-lg mt-5">{{ config('zarin.tagline') }}</h2>
            </div>

            <div class="mt-16 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($services as $service)
                    <a href="{{ route('services') }}#{{ $service->slug }}"
                        class="group rounded-3xl border border-white/10 bg-white/[0.04] p-7 backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:border-brand-blue/60 hover:bg-white/[0.07]"
                        data-reveal style="--reveal-delay: {{ $loop->index * 90 }}ms">
                        <x-service-icon :service="$service" size="sm" />
                        <h3 class="mt-8 font-display text-2xl font-bold">{{ $service->name }}</h3>
                        <p class="mt-2 text-white/75">{{ $service->tagline }}</p>
                        <span class="link-arrow mt-6">Learn more <x-icon name="arrow-right" class="size-4" /></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Process -------------------------------------------------------------- --}}
    <section class="bg-ice">
        <div class="container-site py-24 sm:py-32">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-[1fr_1.6fr] lg:gap-20">
                <div data-reveal>
                    <p class="eyebrow">How we work</p>
                    <h2 class="heading-lg mt-5 text-balance">From idea to a brand people remember<span class="dot">.</span></h2>
                    <p class="mt-6 text-lg leading-relaxed text-navy-900/75">
                        Every project follows a clear path, so you always know where we are, what comes next and why.
                    </p>
                </div>

                @php
                    $steps = [
                        ['Discover', 'We listen first: your business, your audience, your competitors and what success looks like for you.'],
                        ['Define', 'We turn insight into strategy, clarifying your positioning, your message and the plan to deliver it.'],
                        ['Create', 'We design, write, shoot and build, crafting every touchpoint to express your value consistently.'],
                        ['Launch & grow', 'We roll it out, manage it and measure it, refining as we learn what connects with your audience.'],
                    ];
                @endphp
                <ol class="grid grid-cols-1 gap-x-10 gap-y-12 sm:grid-cols-2">
                    @foreach ($steps as [$name, $text])
                        <li class="relative border-t-2 border-navy-900/10 pt-8" data-reveal style="--reveal-delay: {{ $loop->index * 90 }}ms">
                            <span class="absolute -top-[2px] left-0 h-0.5 w-14 bg-brand-blue"></span>
                            <span class="font-serif text-5xl font-semibold text-brand-blue">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-4 text-2xl font-bold tracking-tight">{{ $name }}</h3>
                            <p class="mt-3 leading-relaxed text-navy-900/75">{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Partnership ---------------------------------------------------------- --}}
    <section class="bg-white">
        <div class="container-site py-24 sm:py-28">
            <div class="grid grid-cols-1 items-center gap-10 rounded-[2rem] border border-ice-300 bg-gradient-to-br from-white to-ice p-8 sm:p-12 lg:grid-cols-[auto_1fr] lg:gap-16 lg:p-16" data-reveal>
                <div class="grid size-24 place-items-center rounded-3xl bg-navy-900 text-brand-red shadow-xl sm:size-28">
                    <x-icon name="code" class="size-12 sm:size-14" />
                </div>
                <div>
                    <p class="eyebrow">Partnership</p>
                    <h2 class="heading-md mt-4">In collaboration with {{ config('zarin.partner.name') }}<span class="dot">.</span></h2>
                    <p class="mt-5 max-w-3xl text-lg leading-relaxed text-navy-900/75">
                        Our digital work, from websites to products and interactive systems, is delivered in collaboration with
                        {{ config('zarin.partner.name') }}, pairing creative thinking with solid engineering so your brand works as well
                        as it looks.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <x-site.statement />
    <x-site.cta />
</x-layouts.app>
