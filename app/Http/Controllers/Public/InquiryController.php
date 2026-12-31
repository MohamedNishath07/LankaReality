<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Property;
use App\Support\AdminNotifier;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function contact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $inquiry = Inquiry::create([
            'customer_name' => $data['name'],
            'customer_email' => $data['email'],
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
        ]);

        AdminNotifier::notifyAdmins(
            'inquiry',
            'New contact message',
            $inquiry->customer_name.' sent a general message.',
            route('admin.inquiries.show', $inquiry)
        );

        return redirect()->route('pages.contact')->with('success', 'Thank you. We received your message.');
    }

    public function store(Request $request, Property $property)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $inquiry = $property->inquiries()->create($validated);

        AdminNotifier::notifyAdmins(
            'inquiry',
            'New customer inquiry',
            $inquiry->customer_name . ' sent an inquiry about ' . $property->title . '.',
            route('admin.inquiries.show', $inquiry)
        );

        return back()->with('success', 'Your inquiry has been sent successfully.');
    }
}
