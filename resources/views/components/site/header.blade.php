@php
    $links = [
        ['label' => 'Work', 'route' => 'work.index', 'active' => 'work.*'],
        ['label' => 'Services', 'route' => 'services', 'active' => 'services'],
        ['label' => 'About', 'route' => 'about', 'active' => 'about'],
        ['label' => 'Contact', 'route' => 'contact', 'active' => 'contact'],
    ];
@endphp

<header class="site-header fixed inset-x-0 top-0 z-50 transition-[background-color,box-shadow] duration-300" data-site-header data-scrolled="false">
    <div class="container-site flex h-20 items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="rounded-md" aria-label="{{ config('zarin.name') }} – home">
            <x-logo class="origin-left scale-90 sm:scale-100" />
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
            @foreach ($links as $link)
                @php $isActive = request()->routeIs($link['active']); @endphp
                <a href="{{ route($link['route']) }}"
                    @class([
                        'relative rounded-full px-4 py-2 font-display text-[0.8rem] font-semibold tracking-[0.2em] uppercase transition',
                        'text-white' => $isActive,
                        'text-white/70 hover:text-white' => ! $isActive,
                    ])
                    @if ($isActive) aria-current="page" @endif>
                    {{ $link['label'] }}
                    @if ($isActive)
                        <span class="absolute inset-x-4 -bottom-0.5 h-0.5 bg-brand-blue"></span>
                    @endif
                </a>
            @endforeach
            <a href="{{ route('contact') }}" class="btn btn-primary ml-4 px-5 py-2.5">
                Start a project
            </a>
        </nav>

        <button type="button" class="group -mr-2 grid size-11 place-items-center rounded-full text-white transition hover:bg-white/10 lg:hidden"
            data-nav-toggle aria-expanded="false" aria-controls="mobile-nav">
            <span class="sr-only">Toggle menu</span>
            <x-icon name="menu" class="size-6 group-aria-expanded:hidden" />
            <x-icon name="close" class="hidden size-6 group-aria-expanded:block" />
        </button>
    </div>

    {{-- Mobile navigation --}}
    <div id="mobile-nav" class="fixed inset-x-0 top-20 bottom-0 overflow-y-auto bg-navy-900 lg:hidden" data-nav-panel hidden>
        <div class="container-site flex min-h-full flex-col justify-between gap-12 py-10">
            <nav aria-label="Mobile">
                <ul class="space-y-2">
                    @foreach ($links as $link)
                        <li>
                            <a href="{{ route($link['route']) }}" class="group flex items-center justify-between border-b border-white/10 py-5 font-serif text-4xl font-bold text-white">
                                {{ $link['label'] }}<span class="dot">.</span>
                                <x-icon name="arrow-up-right" class="ml-auto size-6 text-brand-blue transition group-hover:translate-x-1" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
            <div>
                <x-brand-dots class="text-sm" />
                <p class="mt-4 font-display text-xs font-semibold tracking-[0.3em] text-white/60 uppercase">{{ config('zarin.tagline') }}</p>
                <a href="{{ route('contact') }}" class="btn btn-primary mt-6 w-full">Start a project</a>
            </div>
        </div>
    </div>
</header>
