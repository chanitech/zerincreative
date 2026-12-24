@php
    $values = [
        ['excellence', 'Excellence', 'We pursue high standards in our thinking, creativity and delivery.'],
        ['creativity', 'Creativity', 'We explore ideas and possibilities to develop distinctive solutions.'],
        ['integrity', 'Integrity', 'We value honesty, responsibility and trust in our relationships.'],
        ['collaboration', 'Collaboration', 'We believe better outcomes emerge through shared understanding and teamwork.'],
        ['continuous-learning', 'Continuous Learning', 'We keep developing our knowledge, skills and use of emerging technologies.'],
    ];
@endphp

<x-layouts.app page="about" title="Our Story, Founder & Team" description="Discover the story, philosophy, founder and people behind ZARIN Creative, an integrated creative, marketing and digital agency based in Zanzibar, Tanzania.">
    <section class="page-hero about-hero">
        <div class="container">
            <p class="eyebrow"><span></span> WHO WE ARE</p>
            <h1>Creativity with purpose.<br><em>Solutions with meaning.</em></h1>
            <p>ZARIN Creative brings strategy, design, content and digital technology together to help businesses communicate their value, build distinctive brands and connect with the people they serve.</p>
        </div>
        <div class="hero-index" aria-hidden="true">ABOUT / ZARIN</div>
    </section>

    <section class="about-story section-pad">
        <div class="container about-intro-grid">
            <div>
                <p class="eyebrow dark">ABOUT ZARIN CREATIVE</p>
                <h2>We bring ideas, strategy and technology <em>together.</em></h2>
            </div>
            <div class="about-story-copy">
                <p class="lead">ZARIN Creative is an integrated creative, marketing and digital agency based in Zanzibar, Tanzania.</p>
                <p>We help businesses and organisations communicate their value, build distinctive brands and create meaningful connections with the people they serve. Our work brings together business understanding, strategic thinking, creative execution, storytelling and technology.</p>
                <p>We believe a great product or service deserves more than a good presentation. It needs clear direction, a recognisable identity, effective communication and the right ways to reach its audience.</p>
                <a class="text-link" href="{{ route('services') }}">Explore what we do <span aria-hidden="true">↗</span></a>
            </div>
            <figure class="about-zanzibar-visual">
                <img src="{{ asset('assets/images/sections/zanzibar-doorway.webp') }}" alt="Traditional carved wooden doorway in Stone Town, Zanzibar" width="900" height="1200" loading="lazy">
                <figcaption><span class="zanzibar-location-mark" aria-hidden="true">↗</span><span><strong>ROOTED IN ZANZIBAR</strong><small>Connected to the world.</small></span></figcaption>
            </figure>
        </div>
    </section>

    <section class="story-section section-pad">
        <div class="container story-layout">
            <div class="story-visual">
                <img src="{{ asset('assets/images/team/about-team.webp') }}" alt="Creative professionals collaborating in a modern studio" loading="lazy">
                <x-capability-sequence class="story-capability-sequence" />
            </div>
            <div class="story-copy">
                <p class="eyebrow dark">OUR STORY</p>
                <h2>A creative journey.<br><em>An expanding vision.</em></h2>
                <p>Our creative journey began in 2014 with an exploration of graphic design and the possibilities of visual communication. Over time, that interest developed into broader experience across design, photography, video production, editing and multimedia.</p>
                <p>Working across areas including consumer electronics, education and nonprofit initiatives revealed a wider need: organisations benefit most when strategy, identity, communication and technology work together.</p>
                <p>That understanding shaped the direction of ZARIN Creative, bringing complementary capabilities into one connected agency, with a commitment to purposeful work, quality and continuous growth.</p>
            </div>
        </div>
    </section>

    <section class="philosophy section-pad">
        <div class="container philosophy-inner">
            <p class="eyebrow">OUR PHILOSOPHY</p>
            <h2>A Great Product<br><em>Deserves a Great Brand.</em></h2>
            <p>A great product can go unnoticed when its value is not communicated effectively. Businesses need to be understood, recognised and trusted by the people they are meant to serve. We connect strategic thinking, creativity and technology to help make that happen.</p>
        </div>
    </section>

    <section class="founder-section section-pad">
        <div class="container founder-layout">
            <div class="founder-photo-wrap">
                <x-photo src="team/founder-portrait.webp" alt="Portrait of Mundhir Nassor Al-Bajoun, Founder and CEO of ZARIN Creative"><div class="founder-monogram" aria-hidden="true">MN</div></x-photo>
                <span class="founder-photo-caption">MUNDHIR NASSOR AL-BAJOUN · FOUNDER &amp; CEO</span>
            </div>
            <div class="founder-message">
                <p class="eyebrow dark">A WORD FROM THE FOUNDER &amp; CEO</p>
                <h2>Building with purpose.<br><em>Creating with intention.</em></h2>
                <div class="founder-quote-mark" aria-hidden="true">“</div>
                <p class="founder-lead">ZARIN Creative is built on a simple belief: great ideas and great products deserve to be presented with the quality, clarity and creativity they deserve.</p>
                <p>My journey into the creative field began with an interest in graphic design and gradually grew into a wider appreciation of how design, photography, video, communication and technology can shape the way people experience a business.</p>
                <p>Over time, I came to understand that these disciplines are most powerful when they work together. A business does not simply need a logo, a video or a website. It needs a clear direction, a recognisable identity, meaningful communication and solutions that help it connect with its audience.</p>
                <p>That thinking is at the heart of ZARIN Creative. Our ambition is to bring these capabilities together, approach every project with purpose and deliver work that creates meaningful value for the businesses and organisations we serve.</p>
                <p>We are committed to continuous learning, creative excellence and innovation. Our goal is not simply to complete projects, but to build lasting relationships and develop solutions that make a real difference.</p>
                <div class="founder-signoff"><strong>Mundhir Nassor Al-Bajoun</strong><span>Founder &amp; CEO, ZARIN Creative</span></div>
            </div>
        </div>
    </section>

    <section class="mission-vision section-pad">
        <div class="container mission-grid">
            <article>
                <p class="eyebrow">OUR MISSION</p>
                <h2>Empowering businesses<br>through <em>connected creativity.</em></h2>
                <p>To empower businesses and organisations through integrated creative, marketing and digital solutions that strengthen brands, improve communication and create meaningful value.</p>
            </article>
            <article>
                <p class="eyebrow">OUR VISION</p>
                <h2>Excellence without<br><em>boundaries.</em></h2>
                <p>To become an internationally recognised creative and technology company, distinguished by excellence, innovation and the ability to transform ideas into meaningful solutions.</p>
            </article>
        </div>
    </section>

    <section class="values section-pad">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow dark">WHAT GUIDES US</p>
                    <h2>The principles<br><em>behind our work.</em></h2>
                </div>
                <p>Our values shape how we think, collaborate, create and deliver, and how we build relationships with the people we serve.</p>
            </div>
            <div class="values-grid values-five">
                @foreach ($values as [$image, $title, $text])
                    <article>
                        <div class="value-photo"><img src="{{ asset("assets/images/about-values/{$image}.jpg") }}" alt="" width="640" height="480" loading="lazy"></div>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="people-section section-pad">
        <div class="container people-layout">
            <div>
                <p class="eyebrow">OUR PEOPLE</p>
                <h2>Different expertise.<br><em>One shared ambition.</em></h2>
                <p>Our work brings together a network of international creative, strategic and technical professionals with different areas of expertise. We collaborate across disciplines and assemble the right capabilities around each project's needs.</p>
            </div>
            <div class="people-stats">
                <div><strong>08</strong><span>Professionals in our network</span></div>
                <div><strong>30+</strong><span>Years of combined experience</span></div>
                <div><strong>100+</strong><span>Projects across our wider creative journey</span></div>
            </div>
        </div>
    </section>

    <section class="commitment section-pad">
        <div class="container commitment-layout">
            <div class="commitment-inner">
                <p class="eyebrow">WHAT WE AIM TO CREATE</p>
                <h2>Thoughtful work.<br><em>Meaningful value.</em></h2>
                <p class="commitment-copy">Whether developing a brand, producing content or building a digital solution, our focus is on work that is relevant, purposeful and aligned with the needs of the businesses we serve.</p>
                <a class="btn btn-gold" href="{{ route('contact') }}">Work With Us <span aria-hidden="true">↗</span></a>
            </div>
            <div class="commitment-image"><img src="{{ asset('assets/images/sections/why-zarin-background.webp') }}" alt="The ZARIN Creative logo on the studio reception wall" loading="lazy"></div>
        </div>
    </section>
</x-layouts.app>
