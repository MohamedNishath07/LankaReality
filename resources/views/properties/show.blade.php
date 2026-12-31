@extends('layouts.app')

@section('title', $property->title)
@section('description', $property->description)
@section('og_title', $property->title)
@section('og_description', $property->description)

@section('content')
<section class="py-8 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Property Gallery -->
            <div class="lg:col-span-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    @foreach ($property->images as $image)
                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $property->title }}" class="w-full h-48 object-cover rounded-xl cursor-pointer hover:opacity-90 transition border border-[#EEF2F6]">
                    @endforeach
                </div>
                <div class="relative h-56 sm:h-80 lg:h-96 rounded-3xl overflow-hidden shadow-xl border border-[#EEF2F6]">
                    <img src="{{ $property->mainImage->first() ? asset('storage/' . $property->mainImage->first()->image_path) : 'https://placehold.co/800x600?text=Property' }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Property Details -->
            <div class="lg:col-span-1 space-y-6">
                <div>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-secondary/10 text-secondary mb-2">
                        {{ ucfirst($property->category) }}
                    </span>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-primary/10 text-primary">
                        {{ ucfirst($property->purpose) }}
                    </span>
                    <h1 class="text-3xl lg:text-4xl font-bold text-primary mt-2 mb-4">{{ $property->title }}</h1>
                    <div class="text-2xl font-bold text-primary mb-6">{{ $property->price_formatted }}</div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-[#EEF2F6]">
                    <h3 class="text-lg font-bold text-primary mb-4">Property Details</h3>
                    <div class="space-y-3 text-sm text-[#182230]/80">
                        <p class="flex flex-wrap justify-between gap-x-3"><span>Reference:</span> <span class="font-semibold text-primary">{{ $property->reference_number }}</span></p>
                        <p class="flex flex-wrap justify-between gap-x-3"><span>Category:</span> <span>{{ ucfirst($property->category) }}</span></p>
                        <p class="flex flex-wrap justify-between gap-x-3"><span>Purpose:</span> <span>{{ ucfirst($property->purpose) }}</span></p>
                        <p class="flex flex-wrap justify-between gap-x-3"><span>Location:</span> <span>{{ $property->city }}, {{ optional($property->district)->name }}, {{ optional($property->province)->name }}</span></p>
                        <p class="flex flex-wrap justify-between gap-x-3"><span>Bedrooms:</span> <span>{{ $property->bedrooms ?? 'Not specified' }}</span></p>
                        <p class="flex flex-wrap justify-between gap-x-3"><span>Bathrooms:</span> <span>{{ $property->bathrooms ?? 'Not specified' }}</span></p>
                        @if ($property->land_size)
                            <p class="flex flex-wrap justify-between gap-x-3"><span>Land Size:</span> <span>{{ $property->land_size }} sq ft</span></p>
                        @endif
                        @if ($property->building_size)
                            <p class="flex flex-wrap justify-between gap-x-3"><span>Building Size:</span> <span>{{ $property->building_size }} sq ft</span></p>
                        @endif
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-[#EEF2F6]">
                    <h3 class="text-lg font-bold text-primary mb-4">Description</h3>
                    <p class="text-[#182230]/80 leading-relaxed">{{ $property->description }}</p>
                </div>

                @if ($property->google_maps_location)
                <div class="bg-white p-6 rounded-2xl border border-[#EEF2F6]">
                    <h3 class="text-lg font-bold text-primary mb-4">Location</h3>
                    <a href="{{ $property->google_maps_location }}" target="_blank" class="text-secondary font-medium hover:text-secondary-dark flex items-center gap-2">
                        <i-data-lucide="map-pin" class="w-4 h-4"></i-data-lucide> View on Google Maps
                    </a>
                </div>
                @endif

                <div class="bg-[#EEF2F6] p-6 rounded-2xl">
                    <h3 class="text-lg font-bold text-primary mb-4">Contact</h3>
                    <p class="text-sm text-[#182230]/70 mb-3">Contact the broker for more information.</p>
                    <a href="https://wa.me/{{ str_replace('+', '', $settings['whatsapp_number'] ?? '94770000000') }}?text=Hi, I am interested in {{ $property->title }} ({{ $property->reference_number }})" target="_blank" class="block w-full bg-[#25D366] text-white text-center py-3 rounded-xl font-semibold hover:bg-[#20ad57] transition mb-3 flex items-center justify-center gap-2">
                        <i-data-lucide="phone" class="w-4 h-4"></i-data-lucide> WhatsApp Us
                    </a>
                </div>
            </div>
        </div>

        <!-- Inquiry Form -->
        <div class="mt-12 lg:mt-16">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white p-8 lg:p-12 rounded-3xl border border-[#EEF2F6] shadow-sm">
                    <h2 class="text-2xl lg:text-3xl font-bold text-primary mb-6">Send an Inquiry</h2>
                    @if (session('success'))
                        <div class="bg-secondary/10 text-secondary px-4 py-3 rounded-lg mb-6">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('inquiries.store', $property->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-[#182230] mb-1">Your Name</label>
                                <input type="text" name="customer_name" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#182230] mb-1">Email</label>
                                <input type="email" name="customer_email" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-1">Phone</label>
                            <input type="tel" name="customer_phone" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-1">Message</label>
                            <textarea name="message" rows="4" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-dark transition">Send Inquiry</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Related Properties -->
        @if ($related->count() > 0)
        <div class="mt-16 lg:mt-20">
            <h2 class="text-2xl lg:text-3xl font-bold text-primary mb-8">Related Properties</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($related as $relatedProperty)
                    @include('properties.partials.card', ['property' => $relatedProperty])
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
