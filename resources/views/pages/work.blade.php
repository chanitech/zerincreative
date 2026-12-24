<x-layouts.app page="work" title="Our Work" description="Selected branding, marketing, content and digital projects by ZARIN Creative.">
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">SELECTED WORK</p>
            <h1>Ideas into reality.<br><em>Work that speaks.</em></h1>
            <p>Explore projects across brand identity, marketing, content production, websites and digital products. Each project reflects a different challenge and a purposeful combination of creative and technical capabilities.</p>
        </div>
    </section>

    <section class="portfolio section-pad">
        <div class="container">
            <div class="portfolio-grid">
                @foreach ($projects as $project)
                    <article class="portfolio-card" id="{{ $project->slug }}">
                        <div class="portfolio-art">
                            <span class="visual-label" aria-hidden="true">{{ $project->discipline }}</span>
                            <x-photo class="portfolio-image" :src="'projects/'.$project->cover_image" :alt="$project->title.' project'"><x-title-card :title="$project->title" /></x-photo>
                        </div>
                        <div class="portfolio-info">
                            <p class="eyebrow dark">{{ $project->discipline }}</p>
                            <h3>{{ $project->title }}</h3>
                            <p>{{ $project->summary }}</p>
                            <p class="portfolio-services"><strong>Services:</strong> {{ implode(', ', $project->deliverables) }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container cta-content">
            <div>
                <p class="eyebrow">YOUR PROJECT COULD BE NEXT</p>
                <h2>Ready to Build a <em>Stronger Brand?</em></h2>
                <p>Whether you are starting a new business, growing an existing one or ready to take your brand to the next level, we are here to help you make it happen.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a Project <span aria-hidden="true">↗</span></a>
        </div>
    </section>
</x-layouts.app>
