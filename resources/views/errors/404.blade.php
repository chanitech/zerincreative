<x-layouts.app title="Page not found">
    <section class="relative isolate flex min-h-[85svh] items-center overflow-hidden bg-navy-radial pt-28 pb-20 text-white">
        <x-logo-mark class="pointer-events-none absolute top-1/2 left-1/2 -z-10 w-[56rem] max-w-[140%] -translate-x-1/2 -translate-y-1/2 opacity-[0.06]" />
        <div class="container-site text-center">
            <x-brand-dots class="text-lg" />
            <p class="mt-8 font-elegant text-8xl font-semibold text-brand-blue sm:text-9xl">404</p>
            <h1 class="heading-lg mt-4">This page went unnoticed<span class="dot">.</span></h1>
            <p class="mx-auto mt-6 max-w-xl text-lg text-white/75">
                The page you are looking for doesn't exist or has moved. Let's get you back to something worth seeing.
            </p>
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="{{ route('home') }}" class="btn btn-primary">Back to home</a>
                <a href="{{ route('work.index') }}" class="btn btn-light">See our work</a>
            </div>
        </div>
    </section>
</x-layouts.app>
