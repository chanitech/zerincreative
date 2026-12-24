<x-layouts.app page="services" title="Services" description="Explore ZARIN Creative's integrated strategy, design, content and digital services for businesses.">
    <section class="page-hero">
        <div class="services-hero-photo" aria-hidden="true"><img src="{{ asset('assets/images/sections/services-hero.webp') }}" alt=""></div>
        <div class="container">
            <p class="eyebrow">WHAT WE DO</p>
            <h1>Integrated capabilities.<br><em>Meaningful business solutions.</em></h1>
            <p>Every business has different needs. We bring together strategy, design, content and digital to help businesses address those needs through thoughtful planning and purposeful execution.</p>
        </div>
    </section>

    <nav class="services-index" aria-label="Explore our services">
        <div class="container services-index-inner">
            <span class="services-index-label">EXPLORE OUR CAPABILITIES</span>
            @foreach ($services as $service)
                <a href="#{{ $service->slug }}"><i>0{{ $loop->iteration }}</i> {{ $service->name }} <b aria-hidden="true">↘</b></a>
            @endforeach
        </div>
    </nav>

    @foreach ($services as $service)
        <section class="service-detail service-feature" id="{{ $service->slug }}">
            <div class="container">
                <div class="service-feature-card">
                    <div class="service-feature-photo"><img src="{{ asset("assets/images/capabilities/{$service->slug}.jpg") }}" alt="" loading="lazy"></div>
                    <div class="service-feature-content">
                        <div class="service-feature-title">
                            <span class="service-heading-icon"><img src="{{ asset("assets/brand/icons/{$service->icon}") }}" alt="" width="34" height="34"></span>
                            <div><h3>{{ $service->name }}</h3><p class="service-feature-tag">{{ $service->tag }}</p></div>
                        </div>
                        <p class="service-feature-description">{{ $service->summary }}</p>
                        <ul class="service-list">
                            @foreach ($service->offerings as $offering)
                                <li><a class="service-item-link" href="{{ route('contact', ['service' => $offering]) }}">{{ $offering }}</a></li>
                            @endforeach
                        </ul>
                        <a class="text-link" href="{{ route('contact') }}">Discuss a {{ strtolower($service->name) }} project <span aria-hidden="true">↗</span></a>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    <section class="integration section-pad">
        <div class="container integration-inner">
            <p class="eyebrow">ONE BUSINESS. MULTIPLE NEEDS.</p>
            <h2>Connected capabilities.<br><em>Coordinated solutions.</em></h2>
            <p>A business launching a new product may need strategic positioning, brand identity, promotional content and a professional website. We can bring these elements together under one coordinated project, or deliver the specific service you need.</p>
            <a class="btn btn-primary" href="{{ route('contact') }}">Tell Us About Your Project <span aria-hidden="true">↗</span></a>
        </div>
    </section>
</x-layouts.app>
