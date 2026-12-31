<style>
    #homepage-ads {
        position: relative;
        width: 100%;
        height: clamp(200px, 56vw, 250px);
        overflow: hidden;
        background: #eef2f6;
    }
    @media (min-width: 768px) {
        #homepage-ads { height: 350px; }
    }
    @media (min-width: 1024px) {
        #homepage-ads { height: 450px; }
    }
    #homepage-ads img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
    #homepage-ads button {
        display: grid;
        place-items: center;
        cursor: pointer;
        border-radius: 50%;
        touch-action: manipulation;
    }
    #homepage-ads button:focus-visible {
        outline: 2px solid white;
        box-shadow: 0 0 0 4px #142b45;
    }
    #homepage-ads .ad-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 44px;
        height: 44px;
        color: white;
        background: rgb(10 25 43 / 55%);
    }
    #homepage-ads .ad-arrow:hover { background: rgb(10 25 43 / 80%); }
    #homepage-ads .ad-prev { left: clamp(8px, 2vw, 32px); }
    #homepage-ads .ad-next { right: clamp(8px, 2vw, 32px); }
    #homepage-ads .ad-dots {
        position: absolute;
        bottom: clamp(8px, 1.25vw, 18px);
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        padding: 0 4px;
        border-radius: 24px;
        background: rgb(10 25 43 / 55%);
    }
    #homepage-ads .ad-dots button { width: clamp(24px, 8vw, 30px); height: 32px; }
    #homepage-ads .ad-dots button::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: white;
        opacity: .55;
    }
    #homepage-ads .ad-dots [aria-current]::before { opacity: 1; transform: scale(1.4); }
</style>
@if(filled($settings['offers_heading']))
<h2 id="homepage-ads-title" class="text-center text-3xl font-bold text-primary"
    style="margin: clamp(16px, 3vw, 32px) 16px 0; font-size: clamp(1.5rem, 4vw, 1.875rem)">
    {{ $settings['offers_heading'] }}
</h2>
@endif
@if(filled($settings['offers_subheading']))
<p class="text-center text-[#182230]/70" style="margin: 8px 16px clamp(12px, 2vw, 24px)">
    {{ $settings['offers_subheading'] }}
</p>
@endif
<section id="homepage-ads" aria-label="{{ $settings['offers_heading'] ?: 'Advertisements' }}" aria-roledescription="carousel">
    @foreach($slides['images'] as $path)
        <img src="{{ asset('storage/'.$path) }}" alt="Advertisement {{ $loop->iteration }} of {{ $loop->count }}"
             @if(!$loop->first) hidden @endif>
    @endforeach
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
                const images = root.querySelectorAll('img');
                const [previous, next] = root.querySelectorAll('.ad-arrow');
                const dots = root.querySelectorAll('.ad-dots button');
                let index = 0;
                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                let timer;

                function schedule() {
                    clearTimeout(timer);
                    if (!reducedMotion && !document.hidden) {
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

                previous.onclick = () => move(-1);
                next.onclick = () => move(1);
                dots.forEach((dot, target) => dot.onclick = () => move(target - index));
                document.addEventListener('visibilitychange', schedule);
                schedule();
            })();
        </script>
    @endif
</section>
