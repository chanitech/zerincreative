<x-layouts.app
    :title="$active ? $active->title.' – Work' : 'Selected Work'"
    :description="$active ? $active->intro : 'Selected work by Zarin Creative: brand identities, graphic design, social media and campaigns for businesses that deserve to be noticed.'">

    <x-site.page-hero
        eyebrow="Our work"
        :title="$active ? $active->title : 'Selected Work'"
        :intro="$active ? $active->intro : 'Brand identities, graphic design, social media and campaigns that help great products get the attention they deserve.'">
        @if ($categories->count() > 1)
            <nav class="mt-10 flex flex-wrap gap-3" aria-label="Filter projects">
                @php $total = $categories->sum(fn ($category) => $category->projects->count()); @endphp
                <a href="{{ route('work.index') }}" @class([
                    'inline-flex items-center gap-2.5 rounded-full border px-5 py-2.5 font-display text-xs font-semibold tracking-[0.2em] uppercase transition',
                    'border-brand-blue bg-brand-blue text-white' => ! $active,
                    'border-white/20 text-white/80 hover:border-white hover:text-white' => $active,
                ]) @if (! $active) aria-current="page" @endif>
                    All <span class="opacity-60">{{ $total }}</span>
                </a>
                @foreach ($categories as $category)
                    @php $isActive = $active?->is($category); @endphp
                    <a href="{{ route('work.index', ['category' => $category->slug]) }}" @class([
                        'inline-flex items-center gap-2.5 rounded-full border px-5 py-2.5 font-display text-xs font-semibold tracking-[0.2em] uppercase transition',
                        'border-brand-blue bg-brand-blue text-white' => $isActive,
                        'border-white/20 text-white/80 hover:border-white hover:text-white' => ! $isActive,
                    ]) @if ($isActive) aria-current="page" @endif>
                        {{ $category->short_title }} <span class="opacity-60">{{ $category->projects->count() }}</span>
                    </a>
                @endforeach
            </nav>
        @endif
    </x-site.page-hero>

    @forelse ($visible as $category)
        <section @class(['relative isolate overflow-hidden', 'bg-white' => $loop->odd, 'bg-ice' => $loop->even])>
            <div class="container-site py-20 sm:py-28">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_1.2fr] lg:items-end lg:gap-16" data-reveal>
                    <div>
                        <p class="eyebrow">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} &mdash; {{ $category->short_title }}</p>
                        <h2 class="heading-lg mt-5 text-balance">{{ $category->title }}<span class="dot">.</span></h2>
                    </div>
                    @unless ($active)
                        <p class="text-lg leading-relaxed text-navy-900/75 lg:pb-2">{{ $category->intro }}</p>
                    @endunless
                </div>

                <div class="mt-14 grid grid-cols-1 gap-x-8 gap-y-16 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($category->projects as $project)
                        <x-work.project-card :project="$project->setRelation('category', $category)" />
                    @endforeach
                </div>
            </div>
        </section>
    @empty
        <section class="bg-white">
            <div class="container-site py-28 text-center">
                <p class="text-lg text-navy-900/70">New projects are on their way. Check back soon.</p>
            </div>
        </section>
    @endforelse

    <x-site.cta title="Have a product that deserves a great brand?" />
</x-layouts.app>
