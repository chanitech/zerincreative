{{-- Gallery lightbox, opened by links with a data-lightbox="group" attribute. --}}
<dialog class="lightbox m-auto max-h-none max-w-none bg-transparent p-0 text-white backdrop:bg-navy-950/90" data-lightbox-dialog aria-label="Image viewer">
    <div class="flex h-[100svh] w-screen flex-col">
        <div class="flex items-center justify-between px-5 py-4 sm:px-8">
            <p class="font-display text-xs font-semibold tracking-[0.3em] text-white/70" data-lightbox-counter></p>
            <button type="button" class="grid size-11 place-items-center rounded-full bg-white/10 transition hover:bg-white/20" data-lightbox-close autofocus>
                <span class="sr-only">Close</span>
                <x-icon name="close" class="size-5" />
            </button>
        </div>
        <div class="relative flex min-h-0 flex-1 items-center justify-center px-4 sm:px-20">
            <button type="button" class="absolute left-3 grid size-12 place-items-center rounded-full bg-white/10 transition hover:bg-brand-blue sm:left-6" data-lightbox-prev>
                <span class="sr-only">Previous image</span>
                <x-icon name="chevron-left" class="size-6" />
            </button>
            <img src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" alt="" class="max-h-full max-w-full rounded-xl object-contain shadow-2xl" data-lightbox-image>
            <button type="button" class="absolute right-3 grid size-12 place-items-center rounded-full bg-white/10 transition hover:bg-brand-blue sm:right-6" data-lightbox-next>
                <span class="sr-only">Next image</span>
                <x-icon name="chevron-right" class="size-6" />
            </button>
        </div>
        <p class="px-5 py-5 text-center text-sm text-white/75 sm:px-8" data-lightbox-caption></p>
    </div>
</dialog>
