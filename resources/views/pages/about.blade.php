@extends('layouts.app')

@section('title', $settings['about_title'])
@section('description', $settings['about_description'])

@section('content')
<section class="mk-page mk-about">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                @if($settings['about_image'])
                    <img class="mk-about-photo" src="{{ asset('storage/'.$settings['about_image']) }}" alt="{{ $settings['about_heading'] }}">
                @else
                    <div class="mk-illustration"><x-marketplace-icon name="apartment"/></div>
                @endif
            </div>
            <div>
                <h1 class="text-3xl lg:text-4xl font-bold text-primary mb-6">{{ $settings['about_heading'] }}</h1>
                <p class="text-[#182230]/80 text-lg whitespace-pre-line leading-relaxed mb-6">
                    {{ $settings['about_body'] }}
                </p>
                <p class="text-[#182230]/80 text-lg whitespace-pre-line leading-relaxed mb-6">
                    {{ $settings['about_details'] }}
                </p>
                <div class="flex flex-col sm:flex-row sm:flex-wrap gap-3 text-center">
                    <a href="{{ route('properties.index') }}" class="bg-primary text-white px-6 py-3 rounded-xl font-semibold hover:bg-primary-dark transition">Browse Properties</a>
                    <a href="{{ route('property-requests.create') }}" class="border border-primary text-primary px-6 py-3 rounded-xl font-semibold hover:bg-primary hover:text-white transition">List Your Property</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
