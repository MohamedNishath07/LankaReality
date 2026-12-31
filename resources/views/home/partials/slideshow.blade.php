<section id="homepage-ads" aria-label="Advertisements" aria-roledescription="carousel" class="mx-auto max-w-7xl px-4 pt-8 sm:px-6 lg:px-8">
    <div class="overflow-hidden rounded-2xl bg-slate-100" style="aspect-ratio:4/1">
        @foreach($slides['images'] as $path)
            <img src="{{ asset('storage/'.$path) }}" alt="Advertisement {{ $loop->iteration }} of {{ $loop->count }}"
                 class="h-full w-full object-contain" @if(!$loop->first) hidden @endif>
        @endforeach
    </div>
    @if(count($slides['images']) > 1)
        <div class="mt-3 flex items-center justify-center gap-3 text-sm text-primary">
            <button type="button" aria-label="Previous advertisement" class="rounded-full border px-4 py-2 text-xl">&larr;</button>
            <span aria-live="off">1 / {{ count($slides['images']) }}</span>
            <button type="button" aria-label="Next advertisement" class="rounded-full border px-4 py-2 text-xl">&rarr;</button>
            <button type="button" class="rounded-full border px-4 py-3">Pause</button>
        </div>
        <script>
            (() => {
                const root = document.getElementById('homepage-ads');
                const images = root.querySelectorAll('img');
                const [previous, next, toggle] = root.querySelectorAll('button');
                const counter = root.querySelector('span');
                let index = 0;
                let paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                let timer;

                function schedule() {
                    clearTimeout(timer);
                    toggle.textContent = paused ? 'Play' : 'Pause';
                    counter.setAttribute('aria-live', paused ? 'polite' : 'off');
                    if (!paused && !document.hidden) {
                        timer = setTimeout(() => move(1), {{ (int) $slides['seconds'] * 1000 }});
                    }
                }

                function move(step) {
                    images[index].hidden = true;
                    index = (index + step + images.length) % images.length;
                    images[index].hidden = false;
                    counter.textContent = (index + 1) + ' / ' + images.length;
                    schedule();
                }

                previous.onclick = () => move(-1);
                next.onclick = () => move(1);
                toggle.onclick = () => {
                    paused = !paused;
                    schedule();
                };
                document.addEventListener('visibilitychange', schedule);
                schedule();
            })();
        </script>
    @endif
</section>
