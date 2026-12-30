@props(['title', 'description' => null])

<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-[#142B45]">{{ $title }}</h1>
        @if($description)
            <p class="text-[#182230]/60 mt-1 text-sm">{{ $description }}</p>
        @endif
    </div>
    <div class="flex items-center gap-2 self-start sm:self-auto">
        {{ $slot }}
    </div>
</div>