@extends('layouts.app')

@section('title', $property->title)
@section('description', $property->description)
@section('og_title', $property->title)
@section('og_description', $property->description)

@section('content')
<section class="mk-page mk-detail">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mk-detail-layout">
            <div class="mk-gallery">
                <div class="mk-photo">
                    @if($property->mainImage->first() || $property->images->first())
                        <img id="listing-image" src="{{ asset('storage/'.($property->mainImage->first() ?? $property->images->first())->image_path) }}" alt="{{ $property->title }}">
                    @else
                        <x-marketplace-icon name="image"/>
                    @endif
                </div>
                @if($property->images->count() > 1)
                    <div class="mk-thumbs" role="group" aria-label="Property photos">
                        @foreach ($property->images as $image)
                            <button type="button" aria-label="Show photo {{ $loop->iteration }}" aria-pressed="{{ $image->id === ($property->mainImage->first() ?? $property->images->first())->id ? 'true' : 'false' }}">
                                <img loading="lazy" src="{{ asset('storage/'.$image->image_path) }}" alt="">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Property Details -->
            <div class="mk-summary">
                <div>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-secondary/10 text-secondary mb-2">
                        {{ ucfirst($property->category) }}
                    </span>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-primary/10 text-primary">
                        {{ ucfirst($property->purpose) }}
                    </span>
                    <h1 class="text-3xl lg:text-4xl font-bold text-primary mt-2 mb-4">{{ $property->title }}</h1>
                    <div class="mk-price">{{ $property->price_formatted }}</div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-[#EEF2F6]">
                    <h3 class="text-lg font-bold text-primary mb-4">Property Details</h3>
                    <div class="space-y-3 text-sm text-[#182230]/80">
                        <p class="flex flex-wrap justify-between gap-x-3"><span>Reference:</span> <span class="font-semibold text-primary">{{ $property->reference_number }}</span></p>
                        <p class="flex flex-wrap justify-between gap-x-3"><span>Category:</span> <span>{{ ucfirst($property->category) }}</span></p>
                        <p class="flex flex-wrap justify-between gap-x-3"><span>Purpose:</span> <span>{{ ucfirst($property->purpose) }}</span></p>
                        <p class="flex flex-wrap justify-between gap-x-3"><span>Location:</span> <span>{{ $property->city }}, {{ optional($property->district)->name }}, {{ optional($property->province)->name }}</span></p>
                        @foreach(\App\Support\PropertyDetails::values($property) as $field => $value)
                            <p class="flex flex-wrap justify-between gap-x-3"><span>{{ \App\Support\PropertyDetails::LABELS[$field] }}:</span> <span>{{ $value }}</span></p>
                        @endforeach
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
                        <x-marketplace-icon name="map-pin"/> View on Google Maps
                    </a>
                </div>
                @endif

                <div class="bg-[#EEF2F6] p-6 rounded-2xl">
                    <h3 class="text-lg font-bold text-primary mb-4">Contact</h3>
                    <p class="text-sm text-[#182230]/70 mb-3">Contact the broker for more information.</p>
                    <a href="https://wa.me/{{ str_replace('+', '', $settings['whatsapp_number'] ?? '94770000000') }}?text=Hi, I am interested in {{ $property->title }} ({{ $property->reference_number }})" target="_blank" class="mk-action block w-full bg-[#25D366] text-white text-center py-3 rounded-xl font-semibold hover:bg-[#20ad57] transition mb-3 flex items-center justify-center gap-2">
                        <x-marketplace-icon name="phone"/> WhatsApp Us
                    </a>
                    <a class="mk-inquire-link" href="#inquiry">Send an Inquiry <x-marketplace-icon name="arrow"/></a>
                </div>
            </div>
        </div>

        <!-- Inquiry Form -->
        <div id="inquiry" class="mk-inquiry">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white p-8 lg:p-12 rounded-3xl border border-[#EEF2F6] shadow-sm">
                    <h2 class="text-2xl lg:text-3xl font-bold text-primary mb-6">Send an Inquiry</h2>
                    @if (session('success'))
                        <div class="bg-secondary/10 text-secondary px-4 py-3 rounded-lg mb-6">{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('inquiries.store', $property->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @foreach($errors->all() as $error)
                            <p role="alert" class="text-red-700">{{ $error }}</p>
                        @endforeach
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
                            <div>
                                <label for="mk-customer_name" class="block text-sm font-medium text-[#182230] mb-1">Your Name</label>
                                <input id="mk-customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label for="mk-customer_email" class="block text-sm font-medium text-[#182230] mb-1">Email</label>
                                <input id="mk-customer_email" type="email" name="customer_email" value="{{ old('customer_email') }}" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                        </div>
                        <div>
                            <label for="mk-customer_phone" class="block text-sm font-medium text-[#182230] mb-1">Phone</label>
                            <input id="mk-customer_phone" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div>
                            <label for="mk-message" class="block text-sm font-medium text-[#182230] mb-1">Message</label>
                            <textarea id="mk-message" name="message" rows="4" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">{{ old('message') }}</textarea>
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
            <div class="mk-listings">
                @foreach ($related as $relatedProperty)
                    @include('properties.partials.card', ['property' => $relatedProperty])
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
