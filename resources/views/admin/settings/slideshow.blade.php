@if($errors->any())
    <div role="alert" class="rounded-xl bg-red-50 p-4 text-red-700">
        @foreach($errors->all() as $message)
            <p>{{ $message }}</p>
        @endforeach
        <p>Please reselect any files before saving again.</p>
    </div>
@endif
<section class="rounded-2xl bg-white p-6 shadow-sm space-y-5">
    <h2 class="text-lg font-bold text-[#142B45]">Advertisement slideshow</h2>
    <div class="flex flex-wrap items-center justify-between gap-4 text-sm">
        <label class="flex items-center gap-2">
            <input type="hidden" name="slides[enabled]" value="0">
            <input type="checkbox" name="slides[enabled]" value="1" @checked(old('slides.enabled', $slides['enabled']))>
            Show above property search
        </label>
        <label>Change every
            <input class="w-20 rounded-lg border p-2" type="number" name="slides[seconds]" min="3" max="30" required value="{{ old('slides.seconds', $slides['seconds']) }}">
            seconds
        </label>
    </div>
    <p class="text-sm text-gray-600">Use wide banners (1600 ? 400 recommended). Up to 10 images in upload order. JPG, PNG or WebP, 2 MB each.</p>
    @foreach($slides['images'] as $id => $path)
        <div class="flex flex-wrap items-center gap-4 border-t pt-4 text-sm">
            <img class="w-40 rounded-lg" src="{{ asset('storage/'.$path) }}" alt="Slide {{ $loop->iteration }}">
            <label class="min-w-0 flex-1">Replace slide {{ $loop->iteration }}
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
    const bannerInput = document.querySelector('input[name="slides[add][]"]');
    bannerInput.form.addEventListener('submit', event => {
        const files = [...bannerInput.form.querySelectorAll('input[type=file]')].flatMap(input => [...input.files]);
        if (files.reduce((sum, file) => sum + file.size, 0) > 7 * 1024 * 1024) {
            event.preventDefault();
            alert('Upload at most 7 MB per save. Save smaller batches to add more images.');
        }
    });
</script>
