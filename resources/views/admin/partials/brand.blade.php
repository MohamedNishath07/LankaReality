<span class="ad-brand">
    @if(!empty($siteSettings['logo']))
        <img src="{{ asset('storage/'.$siteSettings['logo']) }}" alt="">
    @else
        <span class="ad-mark"><x-marketplace-icon name="house"/></span>
    @endif
    <span>{{ $siteSettings['website_name'] ?? 'LankaRealty' }}</span>
</span>
