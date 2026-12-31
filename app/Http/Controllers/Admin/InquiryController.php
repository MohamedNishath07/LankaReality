<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inquiry::with('property')->latest();

        if (in_array($request->status, ['read', 'unread'], true)) {
            $query->where('is_read', $request->status === 'read');
        }

        $inquiries = $query->paginate(15)->withQueryString();

        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function show(Inquiry $inquiry)
    {
        $inquiry->update(['is_read' => true]);

        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function unread(Inquiry $inquiry)
    {
        $inquiry->update(['is_read' => false]);

        return redirect()->route('admin.inquiries.index')->with('success', 'Message marked unread.');
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('success', 'Inquiry deleted.');
    }
}
