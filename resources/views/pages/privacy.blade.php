<x-layouts.app page="privacy" title="Privacy" description="How ZARIN Creative handles the information you share through this website.">
    <div class="section-pad">
        <div class="container legal-copy">
            <p class="eyebrow dark">WEBSITE INFORMATION</p>
            <h1>Privacy Notice</h1>
            <p>This notice explains what happens to the information you share with ZARIN Creative, based in {{ config('zarin.location') }}, through this website.</p>

            <h2>What we collect</h2>
            <p>When you send an enquiry we receive the details you enter: your name, email address and message, plus your phone number, company, service and budget if you provide them. We also record when it was sent, and the IP address and browser type it was sent from, to protect the form against misuse.</p>

            <h2>How we use it</h2>
            <p>We use this information only to respond to your enquiry, assess your project requirements and communicate with you about relevant services. We do not sell it.</p>

            <h2>Where it goes</h2>
            <p>Enquiries are stored on our website hosting and sent to our email inbox, so our hosting and email providers process them on our behalf.</p>

            <h2>Cookies and preferences</h2>
            <p>The site uses the cookies needed to keep the enquiry form secure and remembers your light or dark theme choice in your browser. It does not use advertising or analytics cookies.</p>

            <h2>Your choices</h2>
            <p>To ask what we hold about you, or to have it corrected or deleted, write to <a href="mailto:{{ config('zarin.email') }}">{{ config('zarin.email') }}</a>.</p>
        </div>
    </div>
</x-layouts.app>
