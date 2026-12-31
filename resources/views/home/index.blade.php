@extends('layouts.app')

@section('title', $settings['seo_title'])
@section('description', $settings['seo_description'])

@section('content')
    @php
        $showOffers = $slides['enabled'] && $slides['images'];
        // Use the marketplace order only for sections still in their seeded positions.
        $defaults = ['hero', 'search', 'featured', 'latest', 'categories', 'locations', 'why', 'cta', 'contact'];
        $custom = $sections->contains(fn ($item) => $item->name !== ($defaults[$item->sort_order - 1] ?? null));
        if (!$custom) {
            $order = array_flip(['search', 'categories', 'featured', 'latest', 'locations', 'hero', 'why', 'cta', 'contact']);
            $sections = $sections->sortBy(fn ($item) => $order[$item->name] ?? 99);
        }
        $hasSearch = $sections->contains('name', 'search');
    @endphp
    @foreach($sections as $section)
        @if($showOffers && $custom && $section->name === 'search')
            @include('home.partials.slideshow')
        @endif
        @if(in_array($section->name, ['hero', 'search', 'featured', 'latest', 'categories', 'locations', 'why', 'cta', 'contact'], true))
            @include('home.partials.'.$section->name)
        @endif
        @if($showOffers && ((!$custom && $section->name === 'search') || (!$hasSearch && $loop->first)))
            @include('home.partials.slideshow')
        @endif
    @endforeach
    @if($showOffers && $sections->isEmpty())
        @include('home.partials.slideshow')
    @endif
@endsection
