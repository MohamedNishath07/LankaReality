<nav class="mk-dock" aria-label="Quick navigation">
    @foreach([
        ['home', 'home', 'Home', 'home'],
        ['properties.index', 'grid', 'Properties', 'properties.*'],
        ['property-requests.create', 'plus', 'Add Property', 'property-requests.*'],
        ['pages.contact', 'phone', 'Contact', 'pages.contact'],
    ] as [$destination, $icon, $label, $active])
        <a href="{{ route($destination) }}" @if(request()->routeIs($active)) aria-current="page" @endif>
            <x-marketplace-icon :name="$icon"/>
            <span>{{ $label }}</span>
        </a>
    @endforeach
</nav>
