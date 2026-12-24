@extends('layouts.app')

@section('title', 'Contact Us')
@section('description', 'Get in touch with the LankaRealty team.')

@section('content')
<section class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
            <div>
                <h2 class="text-3xl lg:text-4xl font-bold text-primary mb-6">Contact Us</h2>
                <p class="text-[#182230]/70 text-lg mb-8">
                    Have questions about a property or need help with your submission? Reach out to our team.
                </p>

                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center text-secondary flex-shrink-0">
                            <i-data-lucide="phone" class="w-5 h-5"></i-data-lucide>
                        </div>
                        <div>
                            <div class="font-semibold text-primary">Phone</div>
                            <div class="text-[#182230]/70">{{ $settings['contact_phone'] ?? '+94770000000' }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center text-secondary flex-shrink-0">
                            <i-data-lucide="mail" class="w-5 h-5"></i-data-lucide>
                        </div>
                        <div>
                            <div class="font-semibold text-primary">Email</div>
                            <div class="text-[#182230]/70">{{ $settings['contact_email'] ?? 'info@LankaRealty.com' }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center text-secondary flex-shrink-0">
                            <i-data-lucide="map-pin" class="w-5 h-5"></i-data-lucide>
                        </div>
                        <div>
                            <div class="font-semibold text-primary">Address</div>
                            <div class="text-[#182230]/70">{{ $settings['address'] ?? 'Colombo, Sri Lanka' }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center text-secondary flex-shrink-0">
                            <i-data-lucide="whatsapp" class="w-5 h-5"></i-data-lucide>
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
                    <h3 class="text-lg font-bold text-primary mb-6">Send a Message</h3>
                    <form action="{{ route('pages.contact') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-[#182230] mb-1">Your Name</label>
                                <input type="text" name="name" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#182230] mb-1">Email</label>
                                <input type="email" name="email" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-1">Subject</label>
                            <input type="text" name="subject" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-1">Message</label>
                            <textarea name="message" rows="5" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-dark transition">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
