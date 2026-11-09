@props(['category', 'number' => 1, 'limit' => 3])

@php
    $dark = $category->isDark();
    $projects = $category->projects->take($limit);
@endphp

{{-- A full "Our Work" slide: title, italic intro, numbered projects and the portfolio strip. --}}
<section {{ $attributes->class([
    'relative isolate overflow-hidden',
    'bg-navy-900 text-white' => $dark,
    'bg-ice text-ink' => ! $dark,
]) }} id="{{ $category->slug }}">
    {{-- Decorations --}}
    @if ($dark)
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(60%_50%_at_20%_30%,rgba(21,146,254,0.16),transparent),radial-gradient(50%_40%_at_90%_80%,rgba(15,53,102,0.9),transparent)]"></div>
        <x-site.bezier class="pointer-events-none absolute -top-4 right-[6%] -z-10 hidden w-[26rem] md:block" />
    @else
        <div class="pointer-events-none absolute -top-40 -right-40 -z-10 size-[30rem] rounded-full border-2 border-brand-blue/70 sm:-top-48 sm:-right-48 sm:size-[36rem]"></div>
        <div class="pointer-events-none absolute -top-32 -right-32 -z-10 size-[22rem] rounded-full bg-ice-200/80 blur-2xl"></div>
    @endif

    <div class="mx-auto w-full max-w-[88rem] px-5 pt-24 pb-14 sm:px-8 sm:pt-28 lg:px-12">
        <div class="max-w-5xl" data-reveal>
            <p class="eyebrow">Our Work</p>
            <h2 class="heading-xl mt-5 text-balance">{{ $category->title }}<span class="dot">.</span></h2>
            <p @class(['lead-italic mt-6 max-w-4xl text-pretty', 'text-white/85' => $dark, 'text-ink/85' => ! $dark])>{{ $category->intro }}</p>
        </div>

        <div class="mt-14 space-y-14 sm:mt-16 lg:space-y-10">
            @foreach ($projects as $project)
                <x-work.showcase-row :project="$project" :number="$loop->iteration" :dark="$dark" />
            @endforeach
        </div>

        @if ($category->projects->count() > $limit)
            <div class="mt-12">
                <a href="{{ route('work.index', ['category' => $category->slug]) }}" @class(['btn', 'btn-light' => $dark, 'btn-dark' => ! $dark])>
                    More {{ strtolower($category->short_title) }} work <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>
        @endif
    </div>

    {{-- Portfolio strip --}}
    <div class="relative">
        <div class="mx-auto flex min-h-24 w-full max-w-[88rem] items-center gap-10 px-5 pb-10 sm:px-8 lg:px-12">
            <span class="hidden sm:block"><x-logo :variant="$dark ? 'light' : 'dark'" class="origin-left scale-90" /></span>
            <p @class(['hidden items-center gap-6 font-display text-xs font-semibold tracking-[0.3em] uppercase xl:flex', 'text-white/80' => $dark, 'text-navy-900/80' => ! $dark])>
                <span>Strategy</span><span class="h-4 w-px bg-current opacity-40"></span>
                <span>Design</span><span class="h-4 w-px bg-current opacity-40"></span>
                <span>Content</span><span class="h-4 w-px bg-current opacity-40"></span>
                <span>Digital</span>
            </p>
        </div>
        <p @class([
            'absolute right-0 bottom-10 flex items-center gap-5 rounded-l-xl py-4 pr-6 pl-6 font-display text-xs font-bold tracking-[0.3em] uppercase sm:pr-10 sm:pl-8',
            'bg-white text-navy-900' => $dark,
            'bg-navy-900 text-white' => ! $dark,
        ])>
            Portfolio
            <span class="h-6 w-px bg-current opacity-40"></span>
            <span class="text-xl tracking-normal">{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
        </p>
    </div>
</section>
