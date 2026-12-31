@php
    $paths = [
        'user' => 'M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 21v-2a6 6 0 0 1 6-5h4a6 6 0 0 1 6 5v2',
        'logout' => 'M11 3H4v18h7M9 12h12m-5-5 5 5-5 5',
        'file-text' => 'M6 3h8l5 5v13H5V3Zm8 0v6h5M9 13h6m-6 4h5',
        'settings' => 'M10 2h4l1 3 3 1 2-1 2 4-3 2v2l3 2-2 4-2-1-3 1-1 3h-4l-1-3-3-1-2 1-2-4 3-2v-2L2 9l2-4 2 1 3-1zM15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0',
        'bell' => 'M5 10a7 7 0 1 1 14 0c0 5 2 7 2 7H3s2-2 2-7Zm5 10q2 3 4 0',
        'check' => 'm4 12 5 5 11-11',
        'check-check' => 'm2 12 5 5L17 6m-6 10 2 2 9-10',
        'external' => 'M14 3h7v7M21 3 10 14m0-10H4v16h16v-6',
        'close' => 'm6 6 12 12M6 18 18 6',
    ];
    $aliases = [
        'building-2' => 'apartment', 'building' => 'apartment', 'badge-check' => 'shield-check',
        'clipboard-clock' => 'clock', 'messages-square' => 'mail', 'message-circle' => 'mail',
        'file-plus-2' => 'plus', 'shield' => 'shield-check',
    ];
@endphp
@if(isset($paths[$symbol]))
    <svg class="ad-icon" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="{{ $paths[$symbol] }}"/>
    </svg>
@else
    <x-marketplace-icon :name="$aliases[$symbol] ?? $symbol"/>
@endif
