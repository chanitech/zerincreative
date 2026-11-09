<x-layouts.app :title="$project->title" :description="$project->summary" :image="$project->cover_url" type="article">
    @php
        $images = $project->galleryImages();
        $paragraphs = collect(preg_split('/\R{2,}/', trim((string) $project->body)))->filter();
    @endphp

    {{-- Header --------------------------------------------------------------- --}}
    <section class="relative isolate overflow-hidden bg-navy-radial pt-32 pb-16 text-white sm:pt-40 sm:pb-20">
        <div class="bg-grid-faint absolute inset-0 -z-10 [mask-image:linear-gradient(to_bottom,black,transparent)]"></div>
        <x-site.bezier class="pointer-events-none absolute top-24 right-0 -z-10 hidden w-[28rem] opacity-70 md:block" />

        <div class="container-site">
            <nav class="flex flex-wrap items-center gap-2 text-sm text-white/60" aria-label="Breadcrumb">
                <a href="{{ route('work.index') }}" class="transition hover:text-white">Work</a>
                <x-icon name="chevron-right" class="size-3.5" />
                <a href="{{ route('work.index', ['category' => $project->category->slug]) }}" class="transition hover:text-white">{{ $project->category->short_title }}</a>
                <x-icon name="chevron-right" class="size-3.5" />
                <span class="text-white/90" aria-current="page">{{ $project->title }}</span>
            </nav>

            <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-[1.5fr_1fr] lg:items-end lg:gap-16" data-reveal>
                <div>
                    <p class="eyebrow">{{ $project->category->title }}</p>
                    <h1 class="heading-xl mt-5 text-balance">{{ $project->title }}<span class="dot">.</span></h1>
                    <p class="mt-4 text-xl font-semibold text-brand-blue sm:text-2xl">{{ $project->discipline }}</p>
                </div>
                <dl class="grid grid-cols-2 gap-6 border-t border-white/15 pt-6 text-sm lg:border-t-0 lg:border-l lg:pt-0 lg:pl-10">
                    @if ($project->client)
                        <div class="col-span-2">
                            <dt class="font-display text-[0.65rem] font-semibold tracking-[0.3em] text-white/50 uppercase">Client</dt>
                            <dd class="mt-1.5 text-base font-medium">{{ $project->client }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="font-display text-[0.65rem] font-semibold tracking-[0.3em] text-white/50 uppercase">Category</dt>
                        <dd class="mt-1.5 text-base font-medium">{{ $project->category->short_title }}</dd>
                    </div>
                    @if ($project->year)
                        <div>
                            <dt class="font-display text-[0.65rem] font-semibold tracking-[0.3em] text-white/50 uppercase">Year</dt>
                            <dd class="mt-1.5 text-base font-medium">{{ $project->year }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </section>

    {{-- Gallery -------------------------------------------------------------- --}}
    <section class="bg-ice">
        <div class="container-site py-14 sm:py-20">
            {{-- Row height is capped so images never stretch far beyond their native size. --}}
            <div class="mx-auto" style="max-width: {{ round($images->sum('ratio') * 440) }}px" data-reveal>
                <x-work.gallery-row :project="$project" :images="$images" lightbox="project" item-class="h-56" />
            </div>

            <p class="mt-6 text-center text-sm text-navy-900/55">Select an image to view it larger.</p>
        </div>
    </section>

    {{-- Story ---------------------------------------------------------------- --}}
    <section class="bg-white">
        <div class="container-site grid grid-cols-1 gap-14 py-20 sm:py-28 lg:grid-cols-[1.6fr_1fr] lg:gap-24">
            <div data-reveal>
                <p class="eyebrow">The project</p>
                <p class="lead-italic mt-6 text-ink">{{ $project->summary }}</p>
                @if ($paragraphs->isNotEmpty())
                    <div class="mt-8 space-y-5 text-lg leading-relaxed text-navy-900/80">
                        @foreach ($paragraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($project->deliverables)
                <aside data-reveal style="--reveal-delay: 120ms">
                    <div class="rounded-3xl bg-navy-900 p-8 text-white sm:p-10">
                        <x-brand-dots class="text-sm" />
                        <h2 class="mt-5 font-display text-xs font-bold tracking-[0.3em] text-brand-blue uppercase">What we delivered</h2>
                        <ul class="mt-6 space-y-4">
                            @foreach ($project->deliverables as $deliverable)
                                <li class="flex items-start gap-3 text-base">
                                    <x-icon name="check" class="mt-0.5 size-5 shrink-0 text-brand-blue" />
                                    {{ $deliverable }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('contact') }}" class="btn btn-primary mt-9 w-full">Start a similar project</a>
                    </div>
                </aside>
            @endif
        </div>
    </section>

    {{-- Previous / next ------------------------------------------------------ --}}
    @if ($previous && $next)
        <nav class="border-y border-ice-300 bg-white" aria-label="More projects">
            <div class="container-site grid grid-cols-1 sm:grid-cols-2">
                <a href="{{ route('work.show', $previous) }}" class="group flex items-center gap-5 py-8 sm:border-r sm:border-ice-300 sm:pr-8">
                    <span class="grid size-12 shrink-0 place-items-center rounded-full border border-navy-900/15 transition group-hover:border-brand-blue group-hover:bg-brand-blue group-hover:text-white">
                        <x-icon name="arrow-left" class="size-5" />
                    </span>
                    <span>
                        <span class="block font-display text-[0.65rem] font-semibold tracking-[0.3em] text-navy-900/50 uppercase">Previous project</span>
                        <span class="mt-1 block text-lg font-bold tracking-tight transition group-hover:text-brand-blue">{{ $previous->title }}</span>
                    </span>
                </a>
                <a href="{{ route('work.show', $next) }}" class="group flex items-center justify-end gap-5 border-t border-ice-300 py-8 text-right sm:border-t-0 sm:pl-8">
                    <span>
                        <span class="block font-display text-[0.65rem] font-semibold tracking-[0.3em] text-navy-900/50 uppercase">Next project</span>
                        <span class="mt-1 block text-lg font-bold tracking-tight transition group-hover:text-brand-blue">{{ $next->title }}</span>
                    </span>
                    <span class="grid size-12 shrink-0 place-items-center rounded-full border border-navy-900/15 transition group-hover:border-brand-blue group-hover:bg-brand-blue group-hover:text-white">
                        <x-icon name="arrow-right" class="size-5" />
                    </span>
                </a>
            </div>
        </nav>
    @endif

    {{-- Related -------------------------------------------------------------- --}}
    @if ($related->isNotEmpty())
        <section class="bg-ice">
            <div class="container-site py-20 sm:py-28">
                <div class="flex flex-wrap items-end justify-between gap-6" data-reveal>
                    <div>
                        <p class="eyebrow">More {{ strtolower($project->category->short_title) }} work</p>
                        <h2 class="heading-lg mt-5">Related projects<span class="dot">.</span></h2>
                    </div>
                    <a href="{{ route('work.index') }}" class="btn btn-dark">All projects <x-icon name="arrow-right" class="size-4" /></a>
                </div>
                <div class="mt-14 grid grid-cols-1 gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-work.project-card :project="$item->setRelation('category', $project->category)" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-site.cta />
</x-layouts.app>
