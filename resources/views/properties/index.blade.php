@extends('layouts.app')

@section('title', 'Properties')
@section('description', 'Browse all available properties for sale and rent in Sri Lanka.')

@section('content')
<section class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-10">
            <div>
                <h1 class="text-3xl font-bold text-[#142B45] mb-2">Properties</h1>
                <p class="text-[#182230]/70">
                    {{ $properties->total() }} property{{ $properties->total() != 1 ? 'ies' : '' }} found
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-[#182230]/70 text-sm">Sort:</span>
                <select class="bg-white border border-[#EEF2F6] px-3 py-2 rounded-lg text-sm focus:ring-2 focus:ring-[#159B78] outline-none" onchange="this.form.submit()">
                    <option value="latest" {{ request('sort') ?? 'latest' === 'latest' ? 'selected' : '' }}>Latest</option>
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
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($properties as $property)
                @include('properties.partials.card', ['property' => $property])
            @endforeach
        </div>

        {{ $properties->links() }}
    </div>
</section>
@endsection
