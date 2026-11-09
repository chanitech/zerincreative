@props([
    // "light" = white mark for dark backgrounds, "dark" = navy mark for light backgrounds.
    'variant' => 'light',
    'title' => null,
])

@php
    $ink = $variant === 'light' ? '#ffffff' : '#061b34';
    $cut = $variant === 'light' ? '#061b34' : '#ffffff';
@endphp

{{-- Zarin Creative mark: open book / leaves, pen nib and bezier handles. --}}
<svg {{ $attributes }} viewBox="90 24 512 392" fill="none" xmlns="http://www.w3.org/2000/svg"
    @if ($title) role="img" aria-label="{{ $title }}" @else aria-hidden="true" focusable="false" @endif>
    {{-- top bar --}}
    <path d="M220 34 L436 46 Q447 47 445 57 Q443 66 432 66 L405 66 Q362 73 333 110 Q302 72 252 55 L222 52 Q210 50 212 42 Q213 34 220 34 Z"
        stroke="{{ $ink }}" stroke-width="7" stroke-linejoin="round" />
    {{-- left upper leaf --}}
    <path d="M97 147 L176 74 Q258 66 309 128 Q284 166 272 216 Q205 152 97 147 Z" fill="{{ $ink }}" />
    {{-- left lower leaf --}}
    <path d="M105 178 C186 172 250 210 278 265 C295 305 299 350 295 386 C292 392 286 391 283 386 L105 184 Z" fill="{{ $ink }}" />
    {{-- right wing (outline) --}}
    <path d="M354 126 Q420 96 498 93 Q506 93 510 99 L546 152 Q550 160 541 161 Q467 166 401 224 Q388 168 354 126 Z"
        stroke="{{ $ink }}" stroke-width="7" stroke-linejoin="round" />
    {{-- pen nib --}}
    <path d="M333 140 C305 175 290 215 291 262 C292 320 318 365 333 392 C348 365 374 320 375 262 C376 215 361 175 333 140 Z" fill="{{ $ink }}" />
    <path d="M333 132 V236" stroke="{{ $cut }}" stroke-width="5" stroke-linecap="round" />
    <circle cx="333" cy="246" r="9" fill="{{ $ink }}" stroke="{{ $cut }}" stroke-width="4" />
    {{-- bezier handles --}}
    <g stroke="#1592fe" stroke-width="6" stroke-linecap="round">
        <path d="M333 128 C300 146 277 186 270 228" />
        <path d="M333 128 C366 146 389 186 393 232" />
        <path d="M372 410 C350 300 420 216 520 201 C550 197 575 199 592 207" />
        <path d="M346 410 L580 158" />
    </g>
    <rect x="323" y="118" width="20" height="20" fill="#fdd107" />
    <rect x="260" y="218" width="20" height="20" fill="#1e985a" />
    <rect x="383" y="222" width="20" height="20" fill="#e50911" />
</svg>
