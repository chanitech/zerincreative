<x-layouts.app title="Page not found">
    <section class="page-hero error-hero">
        <div class="container">
            <p class="eyebrow">ERROR 404</p>
            <h1>This page went<br><em>unnoticed.</em></h1>
            <p>The page you are looking for doesn't exist or has moved.</p>
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('home') }}">Back to Home</a>
                <a class="btn btn-outline" href="{{ route('work') }}">Explore Our Work</a>
            </div>
        </div>
    </section>
</x-layouts.app>
