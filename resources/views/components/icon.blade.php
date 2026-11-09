@props(['name'])

{{-- Inline SVG icon set (stroke icons use currentColor). --}}
@switch($name)
    {{-- Service icons ------------------------------------------------------ --}}
    @case('target')
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="21" cy="27" r="16" />
            <circle cx="21" cy="27" r="10" />
            <circle cx="21" cy="27" r="4" />
            <path d="M21 27 39 9" />
            <path d="M34 8.5 39 9l.5 5" />
            <path d="M39 9l5-1-4 4.5 4.5.5-4.5 4" />
        </svg>
    @break

    @case('pen')
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" aria-hidden="true">
            <path d="M24 7c-5 6-9 12-9 18 0 4 3 7 9 9 6-2 9-5 9-9 0-6-4-12-9-18Z" fill="currentColor" />
            <path d="M24 13v11" stroke="#0a2a52" stroke-width="2.4" stroke-linecap="round" />
            <circle cx="24" cy="26" r="2.4" fill="#0a2a52" />
            <path d="M18.5 35.5h11v4.5h-11zM20 40h8v3.5h-8z" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round" />
            <path d="M10 18c2.5-6 7.5-9.5 14-10.5M38 18c-2.5-6-7.5-9.5-14-10.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" />
            <rect x="7.5" y="17" width="5" height="5" rx="1" fill="currentColor" />
            <rect x="35.5" y="17" width="5" height="5" rx="1" fill="currentColor" />
            <rect x="21.5" y="3" width="5" height="5" rx="1" fill="currentColor" />
        </svg>
    @break

    @case('play')
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" aria-hidden="true">
            <rect x="12" y="10" width="28" height="24" rx="6" transform="rotate(8 26 22)" stroke="currentColor" stroke-width="3" />
            <rect x="7" y="15" width="28" height="24" rx="6" fill="currentColor" />
            <path d="M18 21.5v11l9-5.5-9-5.5Z" fill="#0a2a52" stroke="#0a2a52" stroke-width="2" stroke-linejoin="round" />
        </svg>
    @break

    @case('code')
        <svg {{ $attributes }} viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="8" y="9" width="32" height="23" rx="2.5" />
            <path d="M4 37h40l-2.5 4h-35Z" />
            <path d="m19 16-5 4.5 5 4.5M29 16l5 4.5-5 4.5M26 14.5l-4 12" />
        </svg>
    @break

    {{-- Interface icons ---------------------------------------------------- --}}
    @case('arrow-right')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
    @break

    @case('arrow-left')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" /></svg>
    @break

    @case('arrow-up-right')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9" /></svg>
    @break

    @case('chevron-left')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
    @break

    @case('chevron-right')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
    @break

    @case('menu')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M10 17h10" /></svg>
    @break

    @case('close')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
    @break

    @case('check')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5" /></svg>
    @break

    @case('expand')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" /></svg>
    @break

    @case('mail')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5" /><path d="m4 7 8 6 8-6" /></svg>
    @break

    @case('phone')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h3.5l1.8 4.6-2.3 1.5a11 11 0 0 0 5.9 5.9l1.5-2.3L20 15.5V19a2 2 0 0 1-2.2 2A16 16 0 0 1 3 6.2 2 2 0 0 1 5 4Z" /></svg>
    @break

    @case('pin')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5a7 7 0 0 0-14 0C5 14.8 12 21 12 21Z" /><circle cx="12" cy="9.5" r="2.5" /></svg>
    @break

    @case('whatsapp')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.2a9.7 9.7 0 0 0-8.4 14.6L2.3 21.7l5-1.3A9.7 9.7 0 1 0 12 2.2Zm0 17.7a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 19.9Zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.5.1l-.8 1c-.1.2-.3.2-.5.1a6.6 6.6 0 0 1-3.3-2.9c-.2-.4.3-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.7.3 2.8 2.8 0 0 0-.9 2.1 4.9 4.9 0 0 0 1 2.6 11.2 11.2 0 0 0 4.3 3.8c1.6.7 2.2.7 3 .6.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.5-.3Z" /></svg>
    @break

    @case('instagram')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" /><circle cx="12" cy="12" r="4" /><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" /></svg>
    @break

    @case('linkedin')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9.75h4v11H3v-11Zm6.5 0h3.8v1.5h.1c.5-1 1.8-1.9 3.7-1.9 4 0 4.7 2.6 4.7 6v5.4h-4v-4.8c0-1.2 0-2.7-1.6-2.7s-1.9 1.3-1.9 2.6v4.9h-4v-11Z" /></svg>
    @break

    @case('facebook')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-7.5H16l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.5V4.4a20 20 0 0 0-2.3-.1c-2.2 0-3.8 1.4-3.8 3.9v2.3H8v3h2.5V21h3Z" /></svg>
    @break

    @case('x')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.8 3h3l-6.6 7.6L22 21h-6.1l-4.8-6.2L5.6 21h-3l7.1-8.1L2.3 3h6.2l4.3 5.7L17.8 3Zm-1 16.2h1.7L7.4 4.7H5.6l11.2 14.5Z" /></svg>
    @break
@endswitch
