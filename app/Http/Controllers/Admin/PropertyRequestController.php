<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PropertyRequestUpdateRequest;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyRequest;
use App\Support\AdminNotifier;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\PropertyRequestStatusMail;
use Illuminate\Support\Facades\Storage;

class PropertyRequestController extends Controller
{
    public function index()
    {
        $query = PropertyRequest::with(['province', 'district'])->latest();

        if (request()->filled('status')) {
            $query->where('status', request()->status);
        }
        if (request()->filled('search')) {
            $query->where('title', 'like', '%' . request()->search . '%')
                ->orWhere('seller_name', 'like', '%' . request()->search . '%')
                ->orWhere('reference_number', 'like', '%' . request()->search . '%');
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

    public function update(PropertyRequestUpdateRequest $request, PropertyRequest $propertyRequest)
    {
        $propertyRequest->update(\App\Support\PropertyDetails::normalize($request->validated()));

        return redirect()->route('admin.property-requests.show', $propertyRequest)->with('success', 'Request updated.');
    }

    public function approve(PropertyRequest $propertyRequest)
    {
        if ($propertyRequest->status === 'approved') {
            return redirect()->route('admin.property-requests.index')->with('error', 'This request has already been approved.');
        }

        $property = DB::transaction(function () use ($propertyRequest) {
            $property = Property::create([
                'user_id' => auth()->id(),
                'title' => $propertyRequest->property_title,
                'slug' => Str::slug($propertyRequest->title) . '-' . uniqid(),
                'reference_number' => 'PR-' . strtoupper(Str::random(8)),
                'description' => $propertyRequest->description,
                'category' => $propertyRequest->category,
                'purpose' => $propertyRequest->purpose,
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
                'is_published' => true,
                'published_at' => now(),
                'is_featured' => false,
            ]);

            foreach ($propertyRequest->images as $reqImg) {
                $newPath = str_replace('property-requests/', 'properties/', $reqImg->image_path);
                if (Storage::disk('public')->exists($reqImg->image_path)) {
                    Storage::disk('public')->copy($reqImg->image_path, $newPath);
                }
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => Storage::disk('public')->exists($newPath) ? $newPath : $reqImg->image_path,
                    'is_main' => $reqImg->is_main,
                    'sort_order' => $reqImg->sort_order,
                ]);
            }

            $propertyRequest->update([
                'status' => 'approved',
                'approved_property_id' => $property->id,
                'approved_at' => now(),
            ]);

            return $property;
        });

        AdminNotifier::notifyAdmins(
            'property_change',
            'Property created',
            '"' . $property->title . '" was published from an approved submission.',
            route('admin.properties.show', $property)
        );

        if ($propertyRequest->seller_email) {
            Mail::to($propertyRequest->seller_email)->send(new PropertyRequestStatusMail('approved', $propertyRequest->property_title, route('properties.show', $property)));
        }

        return redirect()->route('admin.property-requests.index')->with('success', 'Request approved and property published.');
    }

    public function reject(PropertyRequest $propertyRequest)
    {
        if ($propertyRequest->status === 'approved') {
            return redirect()->route('admin.property-requests.index')->with('error', 'Cannot reject an already approved request.');
        }

        $propertyRequest->update([
            'status' => 'rejected',
            'rejected_at' => now(),
        ]);

        if ($propertyRequest->seller_email) {
            Mail::to($propertyRequest->seller_email)->send(new PropertyRequestStatusMail('rejected', $propertyRequest->property_title));
        }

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

