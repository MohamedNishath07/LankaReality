@extends('layouts.app')

@section('title', 'About Us')
@section('description', 'Learn more about LankaRealty, your trusted real estate partner in Sri Lanka.')

@section('content')
<section class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <img src="https://placehold.co/600x500?text=About+Us" alt="About Us" class="w-full h-auto rounded-2xl shadow-xl border border-[#EEF2F6]">
            </div>
            <div>
                <h2 class="text-3xl lg:text-4xl font-bold text-primary mb-6">About LankaRealty</h2>
                <p class="text-[#182230]/80 text-lg leading-relaxed mb-6">
                    LankaRealty is Sri Lanka's premier real estate marketplace, connecting buyers, sellers, and renters across all nine provinces. Our mission is to make property transactions transparent, fast, and trustworthy.
                </p>
                <p class="text-[#182230]/80 text-lg leading-relaxed mb-6">
                    Whether you're looking for a luxury apartment in Colombo, land in Kandy, or a commercial space in Galle, we have verified listings to match your needs.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('properties.index') }}" class="bg-primary text-white px-6 py-3 rounded-xl font-semibold hover:bg-primary-dark transition">Browse Properties</a>
                    <a href="{{ route('property-requests.create') }}" class="border border-primary text-primary px-6 py-3 rounded-xl font-semibold hover:bg-primary hover:text-white transition">List Your Property</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
