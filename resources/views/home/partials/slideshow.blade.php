@php
    $offersTitle = ($settings['offers_heading'] ?? '') === 'Exclusive Property Offers'
        ? 'Featured Properties & Offers' : ($settings['offers_heading'] ?? 'Featured Properties & Offers');
@endphp
<div class="mk-offers">
    @if(filled($offersTitle) || filled($settings['offers_subheading']))
        <div class="mk-wrap mk-heading">
            @if(filled($offersTitle))<h2 id="homepage-ads-title">{{ $offersTitle }}</h2>@endif
            @if(filled($settings['offers_subheading']))<p>{{ $settings['offers_subheading'] }}</p>@endif
        </div>
    @endif
<section id="homepage-ads" aria-label="{{ $offersTitle ?: 'Advertisements' }}" aria-roledescription="carousel">
    @foreach($slides['images'] as $path)
        <img decoding="async" fetchpriority="{{ $loop->first ? 'high' : 'low' }}" src="{{ asset('storage/'.$path) }}" alt="Advertisement {{ $loop->iteration }} of {{ $loop->count }}"
             @if(!$loop->first) hidden @endif>
    @endforeach
    <button type="button" class="mk-expand" aria-label="View full advertisement" aria-haspopup="dialog">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M3 9V3h6m6 0h6v6m0 6v6h-6m-6 0H3v-6"/>
        </svg>
    </button>
    <dialog class="mk-full-ad" aria-label="Full advertisement">
        <button type="button" aria-label="Close advertisement" autofocus>&times;</button>
        <img alt="">
    </dialog>
    @if(count($slides['images']) > 1)
        <button type="button" aria-label="Previous advertisement" class="ad-arrow ad-prev">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
        </button>
        <button type="button" aria-label="Next advertisement" class="ad-arrow ad-next">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
        </button>
        <div class="ad-dots" role="group" aria-label="Choose advertisement">
            @foreach($slides['images'] as $path)
                <button type="button" aria-label="Show advertisement {{ $loop->iteration }}"
                        @if($loop->first) aria-current="true" @endif></button>
            @endforeach
        </div>
        <script>
            (() => {
                const root = document.getElementById('homepage-ads');
                const images = root.querySelectorAll(':scope > img');
                const [previous, next] = root.querySelectorAll('.ad-arrow');
                const dots = root.querySelectorAll('.ad-dots button');
                let index = 0;
                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                let timer;

                function schedule() {
                    clearTimeout(timer);
                    if (!reducedMotion && !document.hidden && !root.querySelector('dialog').open) {
                        timer = setTimeout(() => move(1), {{ (int) $slides['seconds'] * 1000 }});
                    }
                }

                function move(step) {
                    images[index].hidden = true;
                    dots[index].removeAttribute('aria-current');
                    index = (index + step + images.length) % images.length;
                    images[index].hidden = false;
                    dots[index].setAttribute('aria-current', 'true');
                    schedule();
                }

                let start;
                root.addEventListener('pointerdown', event => {
                    if (!event.isPrimary || event.pointerType === 'mouse' || event.target.closest('button, dialog')) return;
                    start = { id: event.pointerId, x: event.clientX, y: event.clientY };
                    // Touch and pen inputs implicitly capture the pointer on the image.
                    clearTimeout(timer);
                });
                root.addEventListener('pointerup', event => {
                    if (start?.id !== event.pointerId) return;
                    const dx = event.clientX - start.x;
                    const dy = event.clientY - start.y;
                    start = null;
                    if (Math.abs(dx) > Math.max(42, Math.abs(dy) * 1.4)) move(dx < 0 ? 1 : -1);
                    else schedule();
                });
                root.addEventListener('pointercancel', cancelSwipe);
                root.addEventListener('lostpointercapture', cancelSwipe);
                function cancelSwipe(event) {
                    if (event.pointerId === start?.id) {
                        start = null;
                        schedule();
                    }
                }

                root.addEventListener('ad:visibility', schedule);
                previous.onclick = () => move(-1);
                next.onclick = () => move(1);
                dots.forEach((dot, target) => dot.onclick = () => move(target - index));
                document.addEventListener('visibilitychange', schedule);
                schedule();
            })();
        </script>
    @endif
</section>
</div>
