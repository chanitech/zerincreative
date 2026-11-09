<x-layouts.app title="Contact" description="Tell Zarin Creative about your business and your project. Strategy, design, content and digital: let's build a brand that gets noticed.">
    @php $contact = config('zarin.contact'); @endphp

    <x-site.page-hero
        eyebrow="Contact"
        title="Let's talk"
        intro="Tell us about your business, your product and where you want to take it. We'll get back to you to talk through the next steps." />

    <section class="bg-ice">
        <div class="container-site grid grid-cols-1 gap-12 py-20 sm:py-28 lg:grid-cols-[1.55fr_1fr] lg:gap-16">
            {{-- Form --------------------------------------------------------- --}}
            <div class="rounded-[2rem] bg-white p-6 shadow-[0_30px_80px_-40px_rgba(6,27,52,0.35)] sm:p-10 lg:p-12" data-reveal>
                @if (session('status') === 'sent')
                    <div class="flex flex-col items-start gap-5 py-6" role="status">
                        <span class="grid size-14 place-items-center rounded-full bg-brand-green/15 text-brand-green">
                            <x-icon name="check" class="size-7" />
                        </span>
                        <h2 class="heading-md">Thank you, your message is on its way<span class="dot">.</span></h2>
                        <p class="max-w-xl text-lg leading-relaxed text-navy-900/75">
                            We've received your enquiry and will be in touch shortly. In the meantime, take a look at some of our recent work.
                        </p>
                        <div class="mt-2 flex flex-wrap gap-4">
                            <a href="{{ route('work.index') }}" class="btn btn-primary">See our work <x-icon name="arrow-right" class="size-4" /></a>
                            <a href="{{ route('contact') }}" class="btn btn-dark">Send another message</a>
                        </div>
                    </div>
                @else
                    <h2 class="heading-md">Start a project<span class="dot">.</span></h2>
                    <p class="mt-3 text-navy-900/70">Fields marked <span class="text-brand-red">*</span> are required.</p>

                    @if ($errors->any())
                        <div class="mt-8 rounded-2xl border border-brand-red/30 bg-brand-red/5 p-5 text-sm text-brand-red" role="alert">
                            Please check the highlighted fields and try again.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="relative mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2" novalidate>
                        @csrf

                        <div>
                            <label for="name" class="field-label">Your name <span class="text-brand-red">*</span></label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="120" autocomplete="name"
                                class="field" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                            @error('name') <p id="name-error" class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="field-label">Email <span class="text-brand-red">*</span></label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email"
                                class="field" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                            @error('email') <p id="email-error" class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="phone" class="field-label">Phone</label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="40" autocomplete="tel"
                                class="field" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                            @error('phone') <p id="phone-error" class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="company" class="field-label">Company / brand</label>
                            <input id="company" name="company" type="text" value="{{ old('company') }}" maxlength="150" autocomplete="organization"
                                class="field" @error('company') aria-invalid="true" aria-describedby="company-error" @enderror>
                            @error('company') <p id="company-error" class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="topic" class="field-label">What can we help with?</label>
                            <select id="topic" name="topic" class="field field-select"
                                @error('topic') aria-invalid="true" aria-describedby="topic-error" @enderror>
                                <option value="">Choose a service</option>
                                @foreach ($topics as $value => $label)
                                    <option value="{{ $value }}" @selected(old('topic', $selectedTopic) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('topic') <p id="topic-error" class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="message" class="field-label">Tell us about your project <span class="text-brand-red">*</span></label>
                            <textarea id="message" name="message" rows="6" required minlength="10" maxlength="5000"
                                placeholder="Your business, your goals, timelines, anything that helps us understand what you need."
                                class="field resize-y" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                            @error('message') <p id="message-error" class="field-error">{{ $message }}</p> @enderror
                        </div>

                        {{-- Honeypot: hidden from people, irresistible to bots. --}}
                        <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
                            <label for="website">Leave this field empty</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="flex flex-col gap-4 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-sm text-navy-900/55">We only use your details to reply to your enquiry.</p>
                            <button type="submit" class="btn btn-primary">
                                Send message <x-icon name="arrow-right" class="size-4" />
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            {{-- Details ------------------------------------------------------ --}}
            <aside class="space-y-6" data-reveal style="--reveal-delay: 120ms">
                <div class="relative isolate overflow-hidden rounded-[2rem] bg-navy-900 p-8 text-white sm:p-10">
                    <x-logo-mark class="pointer-events-none absolute -right-16 -bottom-14 -z-10 w-72 opacity-[0.08]" />
                    <x-brand-dots class="text-sm" />
                    <h2 class="mt-5 font-display text-xs font-bold tracking-[0.3em] text-brand-blue uppercase">Reach us directly</h2>

                    <ul class="mt-7 space-y-5">
                        @if ($contact['email'])
                            <li>
                                <a href="mailto:{{ $contact['email'] }}" class="group flex items-center gap-4">
                                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-white/10 text-brand-blue transition group-hover:bg-brand-blue group-hover:text-white"><x-icon name="mail" class="size-5" /></span>
                                    <span class="break-all">{{ $contact['email'] }}</span>
                                </a>
                            </li>
                        @endif
                        @if ($contact['phone'])
                            <li>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}" class="group flex items-center gap-4">
                                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-white/10 text-brand-blue transition group-hover:bg-brand-blue group-hover:text-white"><x-icon name="phone" class="size-5" /></span>
                                    {{ $contact['phone'] }}
                                </a>
                            </li>
                        @endif
                        @if ($contact['whatsapp'])
                            <li>
                                <a href="https://wa.me/{{ preg_replace('/\D/', '', $contact['whatsapp']) }}" class="group flex items-center gap-4" target="_blank" rel="noopener">
                                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-white/10 text-brand-blue transition group-hover:bg-brand-blue group-hover:text-white"><x-icon name="whatsapp" class="size-5" /></span>
                                    Chat on WhatsApp
                                </a>
                            </li>
                        @endif
                        @if ($contact['location'])
                            <li class="flex items-center gap-4">
                                <span class="grid size-11 shrink-0 place-items-center rounded-full bg-white/10 text-brand-blue"><x-icon name="pin" class="size-5" /></span>
                                {{ $contact['location'] }}
                            </li>
                        @endif
                    </ul>

                    @if (count(config('zarin.social')))
                        <ul class="mt-8 flex gap-3 border-t border-white/10 pt-8">
                            @foreach (config('zarin.social') as $network => $url)
                                <li>
                                    <a href="{{ $url }}" class="grid size-11 place-items-center rounded-full border border-white/15 transition hover:border-brand-blue hover:bg-brand-blue" target="_blank" rel="noopener">
                                        <span class="sr-only">{{ ucfirst($network) }}</span>
                                        <x-icon :name="$network" class="size-4" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="rounded-[2rem] border border-ice-300 bg-white p-8 sm:p-10">
                    <h2 class="font-display text-xs font-bold tracking-[0.3em] text-brand-blue uppercase">What happens next</h2>
                    <ol class="mt-6 space-y-5">
                        @foreach (['We read your message and get back to you to arrange a conversation.', 'We learn about your business, goals and audience.', 'We send you a clear proposal with scope, timeline and cost.'] as $step)
                            <li class="flex gap-4">
                                <span class="font-serif text-2xl leading-none font-semibold text-brand-blue">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-navy-900/80">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.app>
