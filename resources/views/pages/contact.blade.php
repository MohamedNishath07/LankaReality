@extends('layouts.app')

@section('title', $settings['contact_title'])
@section('description', $settings['contact_description'])

@section('content')
<section class="mk-page mk-reach">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
            <div>
                <h1 class="text-3xl lg:text-4xl font-bold text-primary mb-6">{{ $settings['contact_heading'] }}</h1>
                <p class="text-[#182230]/70 text-lg mb-8">
                    {{ $settings['contact_intro'] }}
                </p>

                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center text-secondary flex-shrink-0">
                            <x-marketplace-icon name="phone"/>
                        </div>
                        <div>
                            <div class="font-semibold text-primary">Phone</div>
                            <div class="text-[#182230]/70">{{ $settings['contact_phone'] ?? '+94770000000' }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center text-secondary flex-shrink-0">
                            <x-marketplace-icon name="mail"/>
                        </div>
                        <div>
                            <div class="font-semibold text-primary">Email</div>
                            <div class="text-[#182230]/70">{{ $settings['contact_email'] ?? 'info@LankaRealty.com' }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center text-secondary flex-shrink-0">
                            <x-marketplace-icon name="map-pin"/>
                        </div>
                        <div>
                            <div class="font-semibold text-primary">Address</div>
                            <div class="text-[#182230]/70">{{ $settings['address'] ?? 'Colombo, Sri Lanka' }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center text-secondary flex-shrink-0">
                            <x-marketplace-icon name="whatsapp"/>
                        </div>
                        <div>
                            <div class="font-semibold text-primary">WhatsApp</div>
                            <a href="https://wa.me/{{ str_replace('+', '', $settings['whatsapp_number'] ?? '94770000000') }}" target="_blank" class="text-secondary hover:underline">{{ $settings['whatsapp_number'] ?? '+94770000000' }}</a>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="bg-white p-8 lg:p-12 rounded-3xl border border-[#EEF2F6] shadow-sm">
                    <h3 class="text-lg font-bold text-primary mb-6">{{ $settings['contact_form_heading'] }}</h3>
                    <form action="{{ route('pages.contact.store') }}" method="POST" class="space-y-4">
                        @csrf
                        @if(session('success'))
                            <p role="status" class="text-green-700">{{ session('success') }}</p>
                        @endif
                        @foreach($errors->all() as $error)
                            <p role="alert" class="text-red-700">{{ $error }}</p>
                        @endforeach
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="mk-name" class="block text-sm font-medium text-[#182230] mb-1">Your Name</label>
                                <input id="mk-name" type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label for="mk-email" class="block text-sm font-medium text-[#182230] mb-1">Email</label>
                                <input id="mk-email" type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                        </div>
                        <div>
                            <label for="mk-subject" class="block text-sm font-medium text-[#182230] mb-1">Subject</label>
                            <input id="mk-subject" type="text" name="subject" value="{{ old('subject') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div>
                            <label for="mk-message" class="block text-sm font-medium text-[#182230] mb-1">Message</label>
                            <textarea id="mk-message" name="message" rows="5" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-dark transition">{{ $settings['contact_submit'] }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
