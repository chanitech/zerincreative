@props([
    'title' => 'Ready to build a brand that gets noticed?',
    'text' => 'Tell us about your business, your product and where you want to go. We will help you find your voice and express your value.',
])

<section {{ $attributes->class('relative isolate overflow-hidden bg-navy-900 text-white') }}>
    <div class="absolute inset-0 -z-10 bg-navy-radial"></div>
    <x-logo-mark class="pointer-events-none absolute -right-24 -bottom-24 -z-10 w-[38rem] opacity-[0.06]" />

    <div class="container-site py-20 sm:py-28">
        <div class="grid grid-cols-1 items-end gap-10 lg:grid-cols-[1.4fr_1fr]" data-reveal>
            <div>
                <x-brand-dots class="text-base" />
                <h2 class="heading-lg mt-6 max-w-2xl text-balance">{{ $title }}</h2>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/75">{{ $text }}</p>
            </div>
            <div class="flex flex-wrap gap-4 lg:justify-end">
                <a href="{{ route('contact') }}" class="btn btn-primary">
                    Start a project
                    <x-icon name="arrow-right" class="size-4" />
                </a>
                @if ($email = config('zarin.contact.email'))
                    <a href="mailto:{{ $email }}" class="btn btn-light">{{ $email }}</a>
                @else
                    <a href="{{ route('work.index') }}" class="btn btn-light">See our work</a>
                @endif
            </div>
        </div>
    </div>
</section>
