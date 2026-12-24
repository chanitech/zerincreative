<footer class="site-footer">
    <div class="container footer-main">
        <div class="footer-brand">
            <a class="brand brand-footer" href="{{ route('home') }}"><img src="{{ asset('assets/brand/logos/zarin-logo-white.webp') }}" alt="{{ config('zarin.name') }}" width="800" height="232" loading="lazy"></a>
            <p class="footer-slogan"><span class="footer-product-phrase">A Great Product Deserves</span> <span class="footer-brand-highlight">A Great Brand<span class="footer-slogan-period">.</span></span></p>
            <p class="footer-description">An integrated creative and digital solutions company helping businesses build brands, communicate value and grow.</p>
        </div>
        <div>
            <h4 class="footer-action-heading">Explore Capabilities <span aria-hidden="true">↗</span></h4>
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('work') }}">Our Work</a>
            <a href="{{ route('products') }}">Products</a>
            <a href="{{ route('about') }}">About Us</a>
        </div>
        <div>
            <h4 class="footer-action-heading">Our Services</h4>
            @foreach (['Strategy', 'Design', 'Content', 'Digital'] as $capability)
                <a href="{{ route('services') }}#{{ strtolower($capability) }}">{{ $capability }}</a>
            @endforeach
        </div>
        <div>
            <h4 class="footer-action-heading">Get in Touch <span aria-hidden="true">↗</span></h4>
            <a href="{{ route('contact') }}">Start a project</a>
            <a href="mailto:{{ config('zarin.email') }}">{{ config('zarin.email') }}</a>
            <a href="{{ config('zarin.whatsapp_url') }}" target="_blank" rel="noopener">WhatsApp</a>
            <a href="{{ config('zarin.instagram_url') }}" target="_blank" rel="noopener">Instagram</a>
            <span>{{ config('zarin.location') }}</span>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© {{ now()->year }} {{ config('zarin.name') }}. All rights reserved.</span>
        <x-capability-sequence />
        <a href="{{ route('privacy') }}">Privacy</a>
    </div>
</footer>
