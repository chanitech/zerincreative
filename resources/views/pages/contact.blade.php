@php
    $selectedService = old('service', request()->query('service'));

    $faqs = [
        ['Can I engage ZARIN for just one service?', 'Yes. You can engage us for an individual service or combine capabilities into a broader project, depending on your needs.'],
        ['How does a project begin?', 'Start by sharing your objectives and requirements. We will review your enquiry, arrange a discussion where appropriate and propose a scope, timeline and investment.'],
        ['Do you work with businesses outside Tanzania?', 'Share your location and project requirements with us, and we can discuss the best way to work together.'],
        ['Can you work with our existing brand or website?', 'Yes, depending on the project. We can discuss improvements, extensions or new work that builds on your existing brand and digital assets.'],
        ['How much do your services cost?', 'Project costs depend on the scope, deliverables, complexity and timeline. We provide a tailored proposal after understanding the requirements.'],
    ];
@endphp

<x-layouts.app page="contact" title="Start a Project" description="Tell ZARIN Creative about your business or project. Get in touch about strategy, design, content and digital solutions.">
    <section class="page-hero contact-hero">
        <div class="container">
            <p class="eyebrow">LET'S TALK</p>
            <h1>Have a business goal?<br><em>Let's build the right solution.</em></h1>
            <p>Tell us what you're working towards. We'd love to understand your plans and explore how ZARIN Creative can help.</p>
        </div>
    </section>

    <section class="contact-section section-pad">
        <div class="container contact-layout">
            <div class="contact-copy">
                <p class="eyebrow dark">START A CONVERSATION</p>
                <h2>Good projects<br>begin with <em>a conversation.</em></h2>
                <p>Whether you're building a new brand, strengthening your market presence, creating engaging content or developing a digital solution, tell us a little about it.</p>
                <div class="contact-method"><span>EMAIL</span><a href="mailto:{{ config('zarin.email') }}">{{ config('zarin.email') }}</a></div>
                <div class="contact-method"><span>WHATSAPP</span><a href="{{ config('zarin.whatsapp_url') }}" target="_blank" rel="noopener">Chat with our team ↗</a></div>
                <div class="contact-method"><span>LOCATION</span><p>{{ config('zarin.location') }}</p></div>
            </div>

            @if (session('status') === 'sent')
                <div class="project-form form-success" id="project-form" role="status">
                    <h3>Thank you. Your enquiry has been sent.</h3>
                    <p>We will review it and get back to you. In the meantime, take a look at some of our work.</p>
                    <a class="btn btn-primary" href="{{ route('work') }}">Explore Our Work <span aria-hidden="true">↗</span></a>
                </div>
            @else
                <form class="project-form" id="project-form" method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <h3>Tell us about your project</h3>
                    <p>Fields marked * are required.</p>
                    @if ($errors->any())
                        <ul class="form-errors" role="alert">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="form-grid">
                        <label>Full name *<input name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" placeholder="Your name" @error('name') aria-invalid="true" @enderror></label>
                        <label>Work email *<input type="email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" placeholder="you@company.com" @error('email') aria-invalid="true" @enderror></label>
                        <label>Phone / WhatsApp<input type="tel" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" placeholder="+255 ..." @error('phone') aria-invalid="true" @enderror></label>
                        <label>Company / Brand<input name="company" value="{{ old('company') }}" maxlength="150" autocomplete="organization" placeholder="Your organisation" @error('company') aria-invalid="true" @enderror></label>
                        <label class="full">What do you need help with? *
                            <select name="service" required @error('service') aria-invalid="true" @enderror>
                                <option value="">Select a service</option>
                                @foreach ($services as $service)
                                    <optgroup label="{{ $service->name }}">
                                        @foreach ($service->offerings as $offering)
                                            <option @selected($selectedService === $offering)>{{ $offering }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                                @foreach (config('zarin.extra_enquiry_options') as $option)
                                    <option @selected($selectedService === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="full">Estimated project budget (optional)
                            <select name="budget" @error('budget') aria-invalid="true" @enderror>
                                <option value="">Prefer to discuss</option>
                                @foreach (config('zarin.budgets') as $budget)
                                    <option @selected(old('budget') === $budget)>{{ $budget }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="full">Tell us about your project *<textarea name="details" required minlength="10" maxlength="5000" rows="5" placeholder="What are you looking to achieve?" @error('details') aria-invalid="true" @enderror>{{ old('details') }}</textarea></label>
                    </div>
                    {{-- Honeypot: hidden from people, irresistible to bots. --}}
                    <div class="form-trap" aria-hidden="true"><label>Leave this field empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
                    <label class="consent"><input type="checkbox" name="consent" value="1" required @checked(old('consent'))> <span>I agree that ZARIN Creative may contact me about this enquiry. See our <a href="{{ route('privacy') }}">privacy notice</a>.</span></label>
                    <button class="btn btn-dark form-submit" type="submit">Send Enquiry <span aria-hidden="true">↗</span></button>
                </form>
            @endif
        </div>
    </section>

    <section class="faq-section section-pad">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow dark">COMMON QUESTIONS</p>
                    <h2>A few things you<br><em>might want to know.</em></h2>
                </div>
                <p>Some useful information before you get in touch.</p>
            </div>
            <div class="faq-list">
                @foreach ($faqs as [$question, $answer])
                    <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>
