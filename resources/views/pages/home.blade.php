@php
    $featured = [
        [
            'title' => 'Hisense Tanzania',
            'label' => 'MARKETING · CONTENT · CAMPAIGNS',
            'text' => 'Social media management, promotional content and marketing campaigns that strengthen visibility and connect Hisense with customers.',
            'image' => 'projects/hisense-tanzania.jpg',
            'anchor' => 'hisense-azikiwe-flagship',
        ],
        [
            'title' => 'Zanzibar Rovers Tours & Safaris',
            'label' => 'BRAND STRATEGY · IDENTITY DESIGN',
            'text' => 'Brand strategy and identity inspired by Zanzibar’s heritage, bringing together the character of a traditional door and the spirit of a dhow.',
            'image' => 'projects/zanzibar-rovers.jpg',
            'anchor' => 'zanzibar-rovers-tours-and-safaris',
        ],
        [
            'title' => 'ShulePRO',
            'label' => 'DIGITAL PRODUCT · SOFTWARE',
            'text' => 'Digital product development for a connected school management platform that brings departments, information and everyday school operations together.',
            'image' => 'projects/shulepro.webp',
            'anchor' => 'shulepro',
        ],
    ];

    $reasons = [
        ['Integrated capabilities', 'Complementary disciplines working together to address different business needs.'],
        ['Strategic perspective', 'Solutions informed by business objectives, not aesthetics alone.'],
        ['Creative excellence', 'Thoughtful design and communication that help brands stand out.'],
        ['Digital thinking', 'Technology and innovation applied to practical business challenges.'],
    ];

    $steps = [
        ['Understand', 'We learn about your business, audience, challenges and ambitions.'],
        ['Plan', 'We establish the right direction, identify opportunities and determine how best to achieve your objectives.'],
        ['Create', 'We bring ideas to life through strategy, design, content and digital technology.'],
        ['Deliver', 'We execute and implement the agreed solutions with attention to quality and purpose.'],
    ];

    $testimonials = [
        [
            'ZARIN Creative has consistently delivered on its promise of quality and reliability. We have received excellent services, provided promptly and efficiently. Their team is dependable, and their pricing is reasonable. I would gladly recommend ZARIN Creative to any business seeking reliable and quality creative solutions.',
            'Omar',
            'Manager, Zanzibar Rovers Tours & Safaris · Zanzibar',
        ],
        [
            'Working with ZARIN Creative has been a good experience. The team is supportive, communicates well, and is always willing to guide us with ideas and creative approaches to our marketing activities. We appreciate their commitment and the effort they put into understanding our needs.',
            'Luqman Nassor',
            'Manager, Hisense Azikiwe Flagship · Dar es Salaam',
        ],
        [
            'It was an honour working with ZARIN Creative and having the opportunity to work with some of the greatest minds in the industry. Their expertise, commitment and dedication exceeded our expectations. We were particularly impressed by their exceptional customer service, timely project delivery and, most importantly, the quality of their work. Having worked with many creative companies, this was truly a five-star experience. Thank you, ZARIN Creative!',
            'Arafa Gedamara',
            'CEO, Sisters of Africa · Zanzibar',
        ],
    ];
@endphp

<x-layouts.app page="home">
    <x-slot:head>
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => config('zarin.name'),
                'url' => url('/'),
                'logo' => asset('apple-touch-icon.png'),
                'description' => config('zarin.description'),
                'email' => config('zarin.email'),
                'address' => config('zarin.location'),
                'sameAs' => [config('zarin.instagram_url')],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
        </script>
    </x-slot:head>

    <section class="hero hero-home">
        <div class="hero-image" role="img" aria-label="Creative team collaborating in a professional studio"></div>
        <div class="container hero-content">
            <div class="hero-capabilities">
                <p class="hero-cap-label"><x-capability-sequence /></p>
                <h1>We build brands, digital experiences and solutions <span class="hero-highlight">that move businesses forward.</span></h1>
            </div>
            <p class="hero-copy">We bring strategy, design, content and technology together to help businesses establish their identity, communicate their value and grow.</p>
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('contact') }}">Start a Project <span aria-hidden="true">↗</span></a>
                <a class="btn btn-outline" href="{{ route('work') }}">Explore Our Work</a>
            </div>
        </div>
    </section>

    <section class="intro section-pad">
        <div class="container split">
            <div>
                <p class="eyebrow dark">A CONNECTED APPROACH</p>
                <h2>Ideas need more than inspiration. <em>They need the right execution.</em></h2>
            </div>
            <div class="intro-text">
                <p>A great product or service is only part of building a successful business. Its value must be clearly communicated, its identity recognised and its audience reached.</p>
                <p>At ZARIN Creative, we connect business strategy, creativity and technology to turn ideas into meaningful solutions.</p>
                <a class="text-link" href="{{ route('about') }}">Get to know ZARIN <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

    <section class="capabilities section-pad">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">WHAT WE BRING TO THE TABLE</p>
                    <h2>Four Capabilities.<br><em>One Creative Vision.</em></h2>
                </div>
                <p>We bring together the thinking, creativity, storytelling and technology businesses need to move forward.</p>
            </div>
            <div class="bento-cap-grid">
                @foreach ($services as $service)
                    <a class="bento-cap-card bento-{{ $service->slug }}" href="{{ route('services') }}#{{ $service->slug }}">
                        <img class="bento-cap-photo" src="{{ asset("assets/images/capabilities/{$service->slug}.jpg") }}" alt="" loading="lazy">
                        <span class="bento-cap-wash" aria-hidden="true"></span>
                        <span class="bento-cap-content">
                            <span class="bento-cap-title-row"><strong>{{ $service->name }}</strong><span class="bento-cap-icon"><img src="{{ asset("assets/brand/icons/{$service->icon}") }}" alt="" width="29" height="29"></span></span>
                            <small>{{ $service->tagline }}</small>
                            <span class="bento-cap-text">{{ $service->intro }}</span>
                            <em>Explore {{ $service->name }} ↗</em>
                        </span>
                    </a>
                @endforeach
            </div>
            <div class="center-action"><a class="btn btn-dark" href="{{ route('services') }}">Explore All Services <span aria-hidden="true">↗</span></a></div>
        </div>
    </section>

    <section class="featured section-pad">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow dark">SELECTED PROJECTS</p>
                    <h2>Ideas to Reality.<br><em>Work That Speaks.</em></h2>
                </div>
                <p>Every project presents a different challenge. We bring together strategy, creativity and technology to develop solutions that communicate value and address real needs.</p>
            </div>
            <div class="project-grid">
                @foreach ($featured as $project)
                    <a @class(['project', 'project-large' => $loop->first]) href="{{ route('work') }}#{{ $project['anchor'] }}">
                        <div class="project-visual">
                            <x-photo class="project-visual-image" :src="$project['image']" :alt="$project['title'].' project artwork'"><x-title-card :title="$project['title']" /></x-photo>
                            <span class="visual-label">{{ $project['label'] }}</span>
                        </div>
                        <div class="project-meta">
                            <div><h3>{{ $project['title'] }}</h3><p>{{ $project['text'] }}</p></div>
                            <span aria-hidden="true">↗</span>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="center-action"><a class="text-link" href="{{ route('work') }}">View All Selected Work <span aria-hidden="true">↗</span></a></div>
        </div>
    </section>

    <section class="why section-pad">
        <div class="container why-layout">
            <div>
                <p class="eyebrow">WHY ZARIN CREATIVE</p>
                <h2>More Than Creative Services.<br><em>An Integrated Approach to Exceptional Brand Growth.</em></h2>
                <p class="muted-light">We bring strategy, design, content and digital technology together to help businesses build distinctive brands, communicate their value and create meaningful connections with their audiences.</p>
                <a class="btn btn-gold" href="{{ route('about') }}">Discover Our Approach <span aria-hidden="true">↗</span></a>
            </div>
            <div class="why-list">
                @foreach ($reasons as [$title, $text])
                    <div><span>0{{ $loop->iteration }}</span><div><h3>{{ $title }}</h3><p>{{ $text }}</p></div></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="process section-pad">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow dark">HOW WE WORK</p>
                    <h2>From Understanding<br>to <em>Meaningful Solutions.</em></h2>
                </div>
                <p>Every successful project starts with understanding the need. We follow a collaborative process that brings clarity, direction and purposeful execution to every engagement.</p>
            </div>
            <div class="process-grid">
                @foreach ($steps as [$title, $text])
                    <div><span>0{{ $loop->iteration }}</span><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="product-feature section-pad">
        <div class="container product-panel">
            <div class="product-copy">
                <p class="eyebrow">A DIGITAL PRODUCT BY ZARIN CREATIVE</p>
                <h2>Technology we build.<br><em>Solutions we believe in.</em></h2>
                <p>We develop digital products that address practical challenges and create meaningful value.</p>
                <x-shulepro-brand />
                <p class="small-copy">ShulePRO brings essential school departments, people and operations together in one connected digital environment, helping institutions improve coordination, manage information and gain greater visibility across their activities.</p>
                <a class="btn btn-gold" href="{{ route('products') }}">Explore ShulePRO <span aria-hidden="true">↗</span></a>
            </div>
            <div class="product-art"><x-shulepro-dashboard /></div>
        </div>
    </section>

    <section class="testimonial section-pad">
        <div class="container testimonial-inner">
            <p class="eyebrow dark">CLIENT EXPERIENCES</p>
            <h2>Good Work Builds<br><em>Lasting Relationships.</em></h2>
            <div class="testimonial-grid">
                @foreach ($testimonials as [$quote, $name, $role])
                    <article class="quote-card">
                        <span class="quote-mark" aria-hidden="true">“</span>
                        <blockquote>{{ $quote }}</blockquote>
                        <div class="quote-person"><b>{{ $name }}</b><span>{{ $role }}</span></div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container cta-content">
            <div class="cta-copy">
                <p class="eyebrow">LET'S CREATE WHAT'S NEXT</p>
                <h2>Ready to Build a <em>Stronger Brand?</em></h2>
                <p>We bring the right thinking, creativity and technology together to clarify your value, strengthen your presence and help your business move forward.</p>
                <a class="btn btn-gold" href="{{ route('contact') }}">Start a Project <span aria-hidden="true">↗</span></a>
            </div>
            <div class="cta-image"><img src="{{ asset('assets/images/sections/cta-whats-next.webp') }}" alt="" loading="lazy"></div>
        </div>
    </section>
</x-layouts.app>
