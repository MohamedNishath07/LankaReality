<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyRequest;
use App\Models\PropertyRequestImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PropertyRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = PropertyRequest::with(['province', 'district'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('seller_name', 'like', '%' . $request->search . '%')
                  ->orWhere('reference_number', 'like', '%' . $request->search . '%');
        }

        $requests = $query->paginate(15)->withQueryString();

        return view('admin.property-requests.index', compact('requests'));
    }

    public function show(PropertyRequest $propertyRequest)
    {
        $propertyRequest->load(['province', 'district', 'images']);

        return view('admin.property-requests.show', compact('propertyRequest'));
    }

    public function edit(PropertyRequest $propertyRequest)
    {
        $propertyRequest->load(['province', 'district', 'images']);
        $provinces = \App\Models\Province::with('districts')->get();
        $districts = \App\Models\District::where('province_id', $propertyRequest->province_id)->get();

        return view('admin.property-requests.edit', compact('propertyRequest', 'provinces', 'districts'));
    }

    public function update(Request $request, PropertyRequest $propertyRequest)
    {
        $data = $request->validate([
            'seller_name' => ['required', 'string', 'max:255'],
            'seller_email' => ['required', 'email'],
            'seller_phone' => ['required', 'string', 'max:50'],
            'seller_whatsapp' => ['nullable', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'in:land,house,apartment,commercial,other'],
            'listing_type' => ['required', 'in:sale,rent'],
            'price' => ['required', 'numeric', 'min:0'],
            'province_id' => ['required', 'exists:provinces,id'],
            'district_id' => ['required', 'exists:districts,id'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'land_size' => ['nullable', 'numeric', 'min:0'],
            'land_size_unit' => ['nullable', 'in:perches,acres,sqft,sqm'],
            'building_size' => ['nullable', 'numeric', 'min:0'],
            'building_size_unit' => ['nullable', 'in:sqft,sqm'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $propertyRequest->update($data);

        return redirect()->route('admin.property-requests.show', $propertyRequest)->with('success', 'Request updated.');
    }

    public function approve(Request $request, PropertyRequest $propertyRequest)
    {
        if ($propertyRequest->status === 'approved') {
            return back()->with('error', 'This request has already been approved.');
        }

        DB::transaction(function () use ($propertyRequest, $request) {
            $property = Property::create([
                'user_id' => auth()->id(),
                'title' => $propertyRequest->title,
                'slug' => Str::slug($propertyRequest->title) . '-' . uniqid(),
                'reference_number' => 'PR-' . strtoupper(Str::random(8)),
                'description' => $propertyRequest->description,
                'category' => $propertyRequest->category,
                'listing_type' => $propertyRequest->listing_type,
                'price' => $propertyRequest->price,
                'province_id' => $propertyRequest->province_id,
                'district_id' => $propertyRequest->district_id,
                'city' => $propertyRequest->city,
                'address' => $propertyRequest->address,
                'bedrooms' => $propertyRequest->bedrooms,
                'bathrooms' => $propertyRequest->bathrooms,
                'land_size' => $propertyRequest->land_size,
                'land_size_unit' => $propertyRequest->land_size_unit,
                'building_size' => $propertyRequest->building_size,
                'building_size_unit' => $propertyRequest->building_size_unit,
                'status' => 'published',
                'published_at' => now(),
                'is_featured' => false,
            ]);

            // Copy images
            foreach ($propertyRequest->images as $reqImg) {
                $newPath = str_replace('property-requests/', 'properties/', $reqImg->image_path);
                if (Storage::disk('public')->exists($reqImg->image_path)) {
                    Storage::disk('public')->copy($reqImg->image_path, $newPath);
                }
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => Storage::disk('public')->exists($newPath) ? $newPath : $reqImg->image_path,
                    'sort_order' => $reqImg->sort_order,
                ]);
            }

            if ($propertyRequest->main_image && Storage::disk('public')->exists($propertyRequest->main_image)) {
                $newMain = str_replace('property-requests/', 'properties/', $propertyRequest->main_image);
                Storage::disk('public')->copy($propertyRequest->main_image, $newMain);
                $property->update(['main_image' => $newMain]);
            }

            $propertyRequest->update([
                'status' => 'approved',
                'admin_notes' => $request->input('admin_notes', $propertyRequest->admin_notes),
                'approved_property_id' => $property->id,
                'approved_at' => now(),
            ]);
        });

        return redirect()->route('admin.property-requests.index')->with('success', 'Request approved and property published.');
    }

    public function reject(Request $request, PropertyRequest $propertyRequest)
    {
        if ($propertyRequest->status === 'approved') {
            return back()->with('error', 'Cannot reject an already approved request.');
        }

        $propertyRequest->update([
            'status' => 'rejected',
            'admin_notes' => $request->input('admin_notes', $propertyRequest->admin_notes),
            'rejected_at' => now(),
        ]);

        return redirect()->route('admin.property-requests.index')->with('success', 'Request rejected.');
    }

    public function destroy(PropertyRequest $propertyRequest)
    {
        foreach ($propertyRequest->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        if ($propertyRequest->main_image) {
            Storage::disk('public')->delete($propertyRequest->main_image);
        }
        $propertyRequest->delete();

        return redirect()->route('admin.property-requests.index')->with('success', 'Request deleted.');
    }
}