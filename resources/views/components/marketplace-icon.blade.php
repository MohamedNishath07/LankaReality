@props(['name'])
@php
    $paths = [
        'home' => 'M3 10 12 3l9 7v11h-6v-7H9v7H3Z',
        'house' => 'M2 11 12 3l10 8M5 9v12h14V9M9 21v-7h6v7M16 6V4h3v5',
        'land' => 'm2 14 8-4 12 5-9 6zM6 16l9-4M10 19l9-5M7 11V8M4 8l3-6 3 6ZM17 3v7m0-7 5 2-5 2',
        'apartment' => 'M2 21h20M5 21V3h10v18m0-14h5v14M8 7h1m2 0h1M8 11h1m2 0h1M8 15h1m2 0h1M9 21v-3h2v3',
        'commercial' => 'M3 9l2-6h14l2 6a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0M4 12v9h16v-9M9 21v-6h6v6M9 9l1-6m5 6-1-6',
        'other' => 'm12 3 10 5-10 5L2 8zm-10 9 10 5 10-5M2 16l10 5 10-5',
        'grid' => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        'plus' => 'M12 5v14M5 12h14',
        'menu' => 'M3 6h18M3 12h18M3 18h18',
        'search' => 'M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Zm-2 5 6 6',
        'filters' => 'M3 7h4m4 0h10M3 17h10m4 0h4M7 7a2 2 0 1 0 4 0 2 2 0 1 0-4 0m6 10a2 2 0 1 0 4 0 2 2 0 1 0-4 0',
        'arrow' => 'M4 12h16m-6-6 6 6-6 6',
        'map-pin' => 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0ZM15 10a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
        'phone' => 'M5 3h4l2 5-3 2a14 14 0 0 0 6 6l2-3 5 2v4a2 2 0 0 1-2 2A18 18 0 0 1 3 5a2 2 0 0 1 2-2Z',
        'mail' => 'M2 5h20v14H2ZM2 5l10 8 10-8',
        'whatsapp' => 'M4 17a9 9 0 1 1 4 3l-6 2zM8 10h.2m3.8 0h.2m3.8 0h.2',
        'shield-check' => 'm12 2 9 4v5q0 7-9 11-9-4-9-11V6zM8 12l3 3 5-6',
        'clock' => 'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0ZM12 6v6l4 2',
        'dollar-sign' => 'M3 4h9l9 9-8 8-10-10ZM7 8h.2',
        'facebook' => 'M14 22V13h3l1-4h-4V7c0-2 1-2 4-2V2h-3q-5 0-5 5v2H7v4h3v9',
        'instagram' => 'M8 3h8q5 0 5 5v8q0 5-5 5H8q-5 0-5-5V8q0-5 5-5ZM16 12a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM17 7h.1',
        'x' => 'M3 3h5l13 18h-5ZM21 3l-7 8m-4 3-7 7',
        'linkedin' => 'M4 9v12M4 4h.1M10 21V9m0 5a5 5 0 0 1 10 0v7',
        'image' => 'M3 4h18v16H3ZM3 17l6-6 4 4 3-3 5 5M15 8h.1',
    ];
@endphp
<svg {{ $attributes->class('mk-icon') }} width="24" height="24" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="{{ $paths[$name] ?? $paths['home'] }}"/>
</svg>
