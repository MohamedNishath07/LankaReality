@if($errors->any())
    <p>Please reselect any files before saving again.</p>
@endif
<section class="rounded-2xl bg-white p-6 shadow-sm space-y-5">
    <h2 class="text-lg font-bold text-[#142B45]">Advertisement slideshow</h2>
    @include('admin.settings.fields', ['fields' => config('site_content.slideshow.offers')])
    <div class="flex flex-wrap items-center justify-between gap-4 text-sm">
        <label class="flex items-center gap-2">
            <input type="hidden" name="slides[enabled]" value="0">
            <input type="checkbox" name="slides[enabled]" value="1" @checked(old('slides.enabled', $slides['enabled']))>
            Show slideshow on homepage
        </label>
        <label>Change every
            <input class="w-20 rounded-lg border p-2" type="number" name="slides[seconds]" min="3" max="30" required value="{{ old('slides.seconds', $slides['seconds']) }}">
            seconds
        </label>
    </div>
    <p class="text-sm text-gray-600">Use wide banners (keep key text centered). Up to 10 images. JPG, PNG or WebP, 5 MB each.</p>
    @foreach($slides['images'] as $id => $path)
        <div data-slide-row class="flex flex-wrap items-center gap-4 border-t pt-4 text-sm">
            <input type="hidden" name="slides[order][]" value="{{ $id }}">
            <div class="flex gap-2">
                <button type="button" data-shift="-1" class="rounded-lg border p-2">Move up</button>
                <button type="button" data-shift="1" class="rounded-lg border p-2">Move down</button>
            </div>
            <img class="w-full sm:w-40 rounded-lg" src="{{ asset('storage/'.$path) }}" alt="Slide {{ $loop->iteration }}">
            <label class="min-w-0 basis-full sm:flex-1">Replace image
                <input class="block w-full mt-2" type="file" name="slides[replace][{{ $id }}]" accept="image/jpeg,image/png,image/webp">
            </label>
            <label class="text-red-700">
                <input type="checkbox" name="slides[remove][{{ $id }}]" value="1" @checked(old("slides.remove.$id"))> Remove
            </label>
        </div>
    @endforeach
    <label class="block text-sm font-medium">Add images
        <input class="mt-2 block w-full rounded-xl border p-3" type="file" multiple name="slides[add][]" accept="image/jpeg,image/png,image/webp">
    </label>
</section>
<script>
    document.querySelectorAll('[data-shift]').forEach(button => {
        button.onclick = () => {
            const row = button.closest('[data-slide-row]');
            const up = button.dataset.shift === '-1';
            const sibling = up ? row.previousElementSibling : row.nextElementSibling;
            if (!sibling?.matches('[data-slide-row]')) return;
            if (up) sibling.before(row);
            else sibling.after(row);
            button.focus();
        };
    });
    const bannerInput = document.querySelector('input[name="slides[add][]"]');
    const uploadForm = bannerInput.form;
    uploadForm.addEventListener('change', event => {
        const input = event.target;
        if (input.type !== 'file') return;
        const large = [...input.files].find(file => file.size > 5 * 1024 * 1024);
        input.setCustomValidity(large ? large.name + ' exceeds the 5 MB limit. Choose a smaller image.' : '');
        if (large) input.reportValidity();
    });
    uploadForm.addEventListener('submit', event => {
        const files = [...uploadForm.querySelectorAll('input[type=file]')].flatMap(input => [...input.files]);
        if (files.reduce((sum, file) => sum + file.size, 0) > 7 * 1024 * 1024) {
            event.preventDefault();
            alert('Upload at most 7 MB per save. Save smaller batches to add more images.');
        }
    });
</script>
