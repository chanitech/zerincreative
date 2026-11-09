@props(['project', 'number', 'dark' => false])

{{-- One project, laid out like the deck: image mosaic on the left, numbered story on the right. --}}
<article {{ $attributes->class('grid grid-cols-1 items-center gap-7 lg:grid-cols-[minmax(0,1.45fr)_minmax(0,1fr)] lg:gap-14') }} data-reveal>
    @php $images = $project->galleryImages()->take(3); @endphp
    {{-- Cap the row height (~300px) so short rows don't blow images up. --}}
    <div class="w-full" style="max-width: {{ round($images->sum('ratio') * 300) }}px">
        <x-work.gallery-row :project="$project" :images="$images" />
    </div>

    <div class="flex gap-5 sm:gap-8">
        <span class="w-14 shrink-0 font-serif text-5xl leading-none font-semibold text-brand-blue sm:w-20 sm:text-[4rem]">{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>

        <div class="relative min-w-0 border-l border-brand-blue/60 pl-6 sm:pl-8">
            <span class="absolute top-1.5 -left-[6px] size-[11px] rounded-full bg-brand-blue"></span>
            <h3 class="text-2xl leading-tight font-bold tracking-tight sm:text-[1.75rem]">
                <a href="{{ route('work.show', $project) }}" class="transition hover:text-brand-blue">{{ $project->title }}</a>
            </h3>
            <p class="mt-1.5 text-lg font-semibold text-brand-blue">{{ $project->discipline }}</p>
            <div @class(['mt-4 h-px w-full max-w-md', 'bg-white/40' => $dark, 'bg-navy-900/40' => ! $dark])></div>
            <p @class(['mt-4 max-w-lg leading-relaxed text-pretty', 'text-white/80' => $dark, 'text-navy-900/80' => ! $dark])>{{ $project->summary }}</p>
            <a href="{{ route('work.show', $project) }}" class="link-arrow mt-5">
                View project <x-icon name="arrow-right" class="size-4" />
                <span class="sr-only">: {{ $project->title }}</span>
            </a>
        </div>
    </div>
</article>
