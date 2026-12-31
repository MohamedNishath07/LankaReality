@extends('layouts.app')

@section('title', 'Properties')
@section('description', 'Browse all available properties for sale and rent in Sri Lanka.')

@section('content')
<section class="mk-page mk-results">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10">
            <div>
                <h1 class="text-3xl font-bold text-primary mb-2">Properties</h1>
                <p class="text-[#182230]/70">
                    {{ $properties->total() }} {{ $properties->total() === 1 ? 'property' : 'properties' }} found
                </p>
            </div>
            <form action="{{ route('properties.index') }}" method="GET" class="mk-sort">
                <label for="results-sort">Sort by</label>
                <select name="sort" id="results-sort" class="bg-white border border-[#EEF2F6] px-3 py-2 rounded-lg text-sm focus:ring-2 focus:ring-secondary outline-none" onchange="this.form.submit()">
                    <option value="latest" {{ (request('sort') ?? 'latest') === 'latest' ? 'selected' : '' }}>Latest</option>
                    <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
                <input type="hidden" name="purpose" value="{{ request('purpose') }}">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <input type="hidden" name="province" value="{{ request('province') }}">
                <input type="hidden" name="district" value="{{ request('district') }}">
                <input type="hidden" name="city" value="{{ request('city') }}">
                <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                <input type="hidden" name="bedrooms" value="{{ request('bedrooms') }}">
                @foreach(['bathrooms', 'land_size'] as $parameter)
                    @if(request()->filled($parameter))
                        <input type="hidden" name="{{ $parameter }}" value="{{ request($parameter) }}">
                    @endif
                @endforeach
                <noscript><button>Apply</button></noscript>
            </form>
        </div>

        <div class="mk-listings">
            @forelse ($properties as $property)
                @include('properties.partials.card', ['property' => $property])
            @empty
                <div class="mk-empty">
                    <x-marketplace-icon name="search"/>
                    <h2>No properties found</h2>
                    <p>Try another location or adjust your filters.</p>
                    <a class="mk-action" href="{{ route('properties.index') }}">Browse all properties</a>
                </div>
            @endforelse
        </div>

        {{ $properties->links() }}
    </div>
</section>
@endsection
