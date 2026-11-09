@props(['project', 'dark' => false])

@php
    [$w, $h] = \App\Models\Project::imageSize($project->cover_image);
@endphp

<article {{ $attributes->class('group') }} data-reveal>
    <a href="{{ route('work.show', $project) }}" class="block rounded-2xl">
        <div class="tile aspect-[4/3]">
            <img src="{{ $project->cover_url }}" alt="{{ $project->title }} – {{ $project->discipline }}" width="{{ $w }}" height="{{ $h }}"
                loading="lazy" decoding="async" @class(['object-top' => $w / max($h, 1) < 0.8])>
            <div class="absolute inset-0 bg-gradient-to-t from-navy-950/50 via-transparent to-transparent opacity-0 transition duration-500 group-hover:opacity-100"></div>
        </div>
        <div class="mt-5 flex items-start justify-between gap-4">
            <div>
                @if ($project->relationLoaded('category') && $project->category)
                    <p class="eyebrow text-[0.65rem]">{{ $project->category->short_title }}</p>
                @endif
                <h3 class="mt-2 text-xl leading-snug font-bold tracking-tight sm:text-2xl">{{ $project->title }}</h3>
                <p class="mt-1 font-semibold text-brand-blue">{{ $project->discipline }}</p>
            </div>
            <span @class([
                'mt-1 grid size-11 shrink-0 place-items-center rounded-full border transition duration-300 group-hover:border-brand-blue group-hover:bg-brand-blue group-hover:text-white',
                'border-white/20 text-white' => $dark,
                'border-navy-900/15 text-navy-900' => ! $dark,
            ])>
                <x-icon name="arrow-up-right" class="size-5" />
            </span>
        </div>
        <p @class(['mt-3 line-clamp-2 text-[0.95rem] leading-relaxed', 'text-white/70' => $dark, 'text-navy-900/70' => ! $dark])>{{ $project->summary }}</p>
    </a>
</article>
