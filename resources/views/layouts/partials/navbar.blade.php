<header class="mk-header">
    <div class="mk-wrap mk-bar">
        <a href="{{ route('home') }}" class="mk-brand">
            @if (!empty($settings['logo']))
                <img src="{{ asset('storage/'.$settings['logo']) }}" alt="">
            @else
                <span class="mk-mark"><x-marketplace-icon name="house"/></span>
            @endif
            <span>{{ $settings['website_name'] ?? 'LankaRealty' }}</span>
        </a>
        <button id="mobile-menu-btn" type="button" aria-label="Main menu" aria-expanded="false" aria-controls="mobile-menu">
            <x-marketplace-icon name="menu"/>
        </button>
        <nav id="mobile-menu" aria-label="Main navigation">
            @for($slot = 1; $slot <= 5; $slot++)
                @if($settings["navigation_{$slot}_label"])
                    <a href="{{ $settings["navigation_{$slot}_url"] }}" @class(['mk-action' => $slot === 5])>
                        @if($slot === 5)<x-marketplace-icon name="plus"/>@endif
                        {{ $settings["navigation_{$slot}_label"] }}
                    </a>
                @endif
            @endfor
        </nav>
    </div>
</header>
