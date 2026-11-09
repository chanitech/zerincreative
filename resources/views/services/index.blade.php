<x-layouts.app title="Services" description="Strategy, design, content and digital: business consulting and marketing management, editorial and visual communication, photography, film and social storytelling, websites and interactive systems.">
    <x-site.page-hero
        eyebrow="Our services"
        title="Strategy. Design. Content. Digital"
        intro="Four disciplines working as one team, so your brand is clear in its thinking, distinctive in its look and consistent everywhere your audience meets it.">
        <nav class="mt-10 flex flex-wrap gap-3" aria-label="Services">
            @foreach ($services as $service)
                <a href="#{{ $service->slug }}" class="inline-flex items-center gap-2 rounded-full border border-white/20 px-4 py-2 font-display text-xs font-semibold tracking-[0.2em] text-white/85 uppercase transition hover:border-brand-blue hover:bg-brand-blue hover:text-white">
                    {{ $service->name }}
                </a>
            @endforeach
        </nav>
    </x-site.page-hero>

    @php
        // Map each service to the matching option on the contact form.
        $topics = ['strategy' => 'strategy', 'design' => 'brand-identity', 'content' => 'social-media', 'digital' => 'digital'];
    @endphp

    @foreach ($services as $service)
        @php $dark = $loop->even; @endphp
        <section id="{{ $service->slug }}" @class(['relative isolate overflow-hidden', 'bg-navy-900 text-white' => $dark, 'bg-white' => $loop->index % 4 === 0, 'bg-ice' => $loop->index % 4 === 2])>
            <div class="container-site grid grid-cols-1 gap-12 py-24 sm:py-28 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)] lg:gap-20">
                <div data-reveal>
                    <div class="flex items-center gap-6">
                        <x-service-icon :service="$service" size="lg" />
                        <span class="font-serif text-6xl font-semibold text-brand-blue sm:text-7xl">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h2 class="heading-xl mt-10">{{ $service->name }}<span class="dot">.</span></h2>
                    <p class="mt-4 text-xl font-semibold text-brand-blue sm:text-2xl">{{ $service->tagline }}</p>
                </div>

                <div class="lg:pt-6" data-reveal style="--reveal-delay: 120ms">
                    <p @class(['text-xl leading-relaxed sm:text-2xl', 'text-white/85' => $dark, 'text-navy-900/80' => ! $dark])>{{ $service->summary }}</p>

                    @if ($service->offerings)
                        <ul @class(['mt-10 divide-y border-y', 'divide-white/10 border-white/10' => $dark, 'divide-navy-900/10 border-navy-900/10' => ! $dark])>
                            @foreach ($service->offerings as $offering)
                                <li class="flex items-center gap-4 py-4 text-lg font-medium">
                                    <span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand-blue/15 text-brand-blue">
                                        <x-icon name="check" class="size-4" />
                                    </span>
                                    {{ $offering }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <a href="{{ route('contact', ['topic' => $topics[$service->slug] ?? null]) }}" class="btn btn-primary mt-10">
                        Discuss a {{ strtolower($service->name) }} project <x-icon name="arrow-right" class="size-4" />
                    </a>
                </div>
            </div>
        </section>
    @endforeach

    @if ($recentProjects->isNotEmpty())
        <section class="bg-white">
            <div class="container-site py-24 sm:py-28">
                <div class="flex flex-wrap items-end justify-between gap-6" data-reveal>
                    <div>
                        <p class="eyebrow">Our work</p>
                        <h2 class="heading-lg mt-5">See it in action<span class="dot">.</span></h2>
                    </div>
                    <a href="{{ route('work.index') }}" class="btn btn-dark">All projects <x-icon name="arrow-right" class="size-4" /></a>
                </div>
                <div class="mt-14 grid grid-cols-1 gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($recentProjects as $project)
                        <x-work.project-card :project="$project" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-site.cta />
</x-layouts.app>
