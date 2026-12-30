@extends('layouts.app')

@section('title')
@section('description', 'Find premium properties for sale and rent across Sri Lanka.')

@section('content')
@php
    $sectionMap = $sections->keyBy('name');
@endphp

@if($sectionMap->has('hero'))
    @include('home.partials.hero', ['section' => $sectionMap->get('hero'), 'settings' => $settings])
@endif

<!-- Advertisement Slideshow -->
@if ($ads->count() > 0)
<section class="py-12 lg:py-16 bg-[#EEF2F6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-primary mb-2">Featured Advertisements</h2>
            <p class="text-[#182230]/70">Promoted listings from our partners</p>
        </div>
        <div class="relative group">
            <div class="relative overflow-hidden rounded-3xl border border-primary/20 bg-white shadow-sm aspect-video" x-data="{ 
                current: 0, 
                interval: {{ $slideshowDuration }} * 1000, 
                autoplay: {{ $settings['ad_slideshow_autoplay'] ?? 'true' }},
                timer: null,
                init() {
                    this.startTimer();
                },
                startTimer() {
                    if (!this.autoplay) return;
                    this.timer = setInterval(() => this.next(), this.interval);
                },
                stopTimer() {
                    if (this.timer) clearInterval(this.timer);
                },
                next() {
                    this.current = (this.current + 1) % $refs.slides.length;
                    this.stopTimer();
                    this.startTimer();
                },
                prev() {
                    this.current = (this.current - 1 + $refs.slides.length) % $refs.slides.length;
                    this.stopTimer();
                    this.startTimer();
                },
                goTo(index) {
                    this.current = index;
                    this.stopTimer();
                    this.startTimer();
                }
            } @if ($settings['ad_slideshow_autoplay'] ?? true) x-on:mouseenter="stopTimer" x-on:mouseleave="startTimer" @endif>
                <div class="flex transition-transform duration-700 ease-in-out" :style="'transform: translateX(-' + (current * 100) + '%)'">
                    <template x-for="ad in @js($ads)" :key="ad.id">
                        <div ref="slides" class="min-w-full flex flex-col items-center justify-center p-4 lg:p-8">
                            <div class="relative w-full max-w-4xl aspect-[16/9] rounded-2xl overflow-hidden shadow-xl border border-[#EEF2F6] mx-auto">
                                <img :src="ad.image_path ? '/storage/' + ad.image_path : 'https://placehold.co/1200x675?text=Ad'" :alt="ad.title" class="w-full h-full object-cover">
                            </div>
                            <h3 class="text-xl lg:text-2xl font-bold text-primary mt-6 mb-2 text-center" x-text="ad.title"></h3>
                            <p class="text-[#182230]/70 text-lg mb-6 max-w-xl text-center" x-text="ad.description"></p>
                            <a :href="ad.destination_link || '/properties'" class="bg-primary text-white px-8 py-3 rounded-xl font-semibold hover:bg-primary-dark transition inline-block">@{{ ad.button_text || 'View Details' }}</a>
                        </div>
                    </template>
                </div>

                <!-- Navigation Buttons -->
                <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 z-10 bg-black/20 hover:bg-black/40 text-white px-4 py-2 rounded-full text-xl transition group-hover:bg-black/60">
                    &lt;
                </button>
                <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 z-10 bg-black/20 hover:bg-black/40 text-white px-4 py-2 rounded-full text-xl transition group-hover:bg-black/60">
                    &gt;
                </button>

                <!-- Dot Indicators -->
                <div class="flex justify-center gap-2 mt-6">
                    <template x-for="(ad, index) in $refs.slides" :key="index">
                        <button @click="goTo(index)" :class="current === index ? 'bg-primary w-3' : 'bg-primary/30 w-2'" class="h-2 rounded-full transition"></button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@if($sectionMap->has('search'))
    @include('home.partials.search', ['section' => $sectionMap->get('search'), 'provinces' => $provinces])
@endif

@if($sectionMap->has('featured'))
    @include('home.partials.featured', ['section' => $sectionMap->get('featured'), 'featuredProperties' => $featuredProperties])
@endif

@if($sectionMap->has('latest'))
    @include('home.partials.latest', ['section' => $sectionMap->get('latest'), 'latestProperties' => $latestProperties])
@endif

@if($sectionMap->has('categories'))
    @include('home.partials.categories', ['section' => $sectionMap->get('categories')])
@endif

@if($sectionMap->has('locations'))
    @include('home.partials.locations', ['section' => $sectionMap->get('locations'), 'provinces' => $provinces])
@endif

@if($sectionMap->has('why'))
    @include('home.partials.why', ['section' => $sectionMap->get('why')])
@endif

@if($sectionMap->has('cta'))
    @include('home.partials.cta', ['section' => $sectionMap->get('cta')])
@endif

@if($sectionMap->has('contact'))
    @include('home.partials.contact', ['section' => $sectionMap->get('contact'), 'settings' => $settings])
@endif
@endsection
