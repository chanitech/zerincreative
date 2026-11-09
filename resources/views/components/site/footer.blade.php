@php
    $contact = config('zarin.contact');
    $social = config('zarin.social');
    $partner = config('zarin.partner');
@endphp

<footer class="relative isolate overflow-hidden bg-navy-950 text-white">
    <div class="h-1.5 bg-brand-blue"></div>

    <div class="container-site grid grid-cols-1 gap-14 py-16 sm:py-20 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr]">
        <div>
            <a href="{{ route('home') }}" class="inline-block" aria-label="{{ config('zarin.name') }} – home">
                <x-logo />
            </a>
            <p class="mt-6 max-w-xs text-sm leading-relaxed text-white/60">
                We bring strategy, design, storytelling and digital technology together to transform ideas into memorable brand experiences.
            </p>
            <p class="mt-6 text-sm text-white/80">
                In collaboration with
                @if ($partner['url'])
                    <a href="{{ $partner['url'] }}" class="font-semibold text-white underline decoration-brand-blue decoration-2 underline-offset-4 hover:text-brand-blue-300" target="_blank" rel="noopener">{{ $partner['name'] }}</a>.
                @else
                    <span class="font-semibold text-white">{{ $partner['name'] }}</span>.
                @endif
            </p>
        </div>

        <nav aria-label="Footer">
            <h2 class="eyebrow text-[0.7rem]">Explore</h2>
            <ul class="mt-5 space-y-3 text-sm">
                <li><a href="{{ route('work.index') }}" class="text-white/70 transition hover:text-white">Our work</a></li>
                <li><a href="{{ route('services') }}" class="text-white/70 transition hover:text-white">Services</a></li>
                <li><a href="{{ route('about') }}" class="text-white/70 transition hover:text-white">About us</a></li>
                <li><a href="{{ route('contact') }}" class="text-white/70 transition hover:text-white">Contact</a></li>
            </ul>
        </nav>

        <div>
            <h2 class="eyebrow text-[0.7rem]">What we do</h2>
            <ul class="mt-5 space-y-3 text-sm">
                @foreach ($footerServices as $service)
                    <li><a href="{{ route('services') }}#{{ $service->slug }}" class="text-white/70 transition hover:text-white">{{ $service->name }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="eyebrow text-[0.7rem]">Get in touch</h2>
            <ul class="mt-5 space-y-3.5 text-sm">
                @if ($contact['email'])
                    <li>
                        <a href="mailto:{{ $contact['email'] }}" class="flex items-center gap-3 text-white/70 transition hover:text-white">
                            <x-icon name="mail" class="size-4 text-brand-blue" /> {{ $contact['email'] }}
                        </a>
                    </li>
                @endif
                @if ($contact['phone'])
                    <li>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}" class="flex items-center gap-3 text-white/70 transition hover:text-white">
                            <x-icon name="phone" class="size-4 text-brand-blue" /> {{ $contact['phone'] }}
                        </a>
                    </li>
                @endif
                @if ($contact['whatsapp'])
                    <li>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $contact['whatsapp']) }}" class="flex items-center gap-3 text-white/70 transition hover:text-white" target="_blank" rel="noopener">
                            <x-icon name="whatsapp" class="size-4 text-brand-blue" /> WhatsApp us
                        </a>
                    </li>
                @endif
                @if ($contact['location'])
                    <li class="flex items-center gap-3 text-white/70">
                        <x-icon name="pin" class="size-4 text-brand-blue" /> {{ $contact['location'] }}
                    </li>
                @endif
                <li>
                    <a href="{{ route('contact') }}" class="link-arrow mt-2">Send us a message <x-icon name="arrow-right" class="size-4" /></a>
                </li>
            </ul>

            @if (count($social))
                <ul class="mt-7 flex gap-3">
                    @foreach ($social as $network => $url)
                        <li>
                            <a href="{{ $url }}" class="grid size-10 place-items-center rounded-full border border-white/15 text-white/70 transition hover:border-brand-blue hover:bg-brand-blue hover:text-white" target="_blank" rel="noopener">
                                <span class="sr-only">{{ ucfirst($network) }}</span>
                                <x-icon :name="$network" class="size-4" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-site flex flex-col gap-4 py-7 text-xs text-white/50 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ config('zarin.name') }}. All rights reserved.</p>
            <p class="flex flex-wrap items-center gap-x-4 gap-y-2 font-display font-semibold tracking-[0.3em] uppercase">
                <span>Strategy</span><span class="h-3 w-px bg-white/25"></span>
                <span>Design</span><span class="h-3 w-px bg-white/25"></span>
                <span>Content</span><span class="h-3 w-px bg-white/25"></span>
                <span>Digital</span>
            </p>
        </div>
    </div>
</footer>
