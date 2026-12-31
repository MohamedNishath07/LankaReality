@extends('layouts.app')

@section('title', '')
@section('description', 'Find premium properties for sale and rent across Sri Lanka.')

@section('content')
@php
    $sectionMap = $sections->keyBy('name');
@endphp

@if($sectionMap->has('hero'))
    @include('home.partials.hero', ['section' => $sectionMap->get('hero'), 'settings' => $settings])
@endif

@if($slides['enabled'] && $slides['images'])
    @include('home.partials.slideshow')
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

