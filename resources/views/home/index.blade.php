@extends('layouts.app')

@section('title', $settings['seo_title'])
@section('description', $settings['seo_description'])

@section('content')
    @php
        $showOffers = $slides['enabled'] && $slides['images'];
        $hasSearch = $sections->contains('name', 'search');
    @endphp
    @foreach($sections as $section)
        @if($showOffers && $section->name === 'search')
            @include('home.partials.slideshow')
        @endif
        @if(in_array($section->name, ['hero', 'search', 'featured', 'latest', 'categories', 'locations', 'why', 'cta', 'contact'], true))
            @include('home.partials.'.$section->name)
        @endif
        @if($showOffers && !$hasSearch && $loop->first)
            @include('home.partials.slideshow')
        @endif
    @endforeach
    @if($showOffers && $sections->isEmpty())
        @include('home.partials.slideshow')
    @endif
@endsection
