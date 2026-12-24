<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PropertyRequest;
use App\Models\Province;
use App\Models\District;
use App\Support\AdminNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PropertyRequestController extends Controller
{
    public function create()
    {
        $provinces = Province::with('districts')->get();

        return view('property-requests.create', compact('provinces'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'seller_name' => ['required', 'string', 'max:255'],
            'seller_email' => ['required', 'email', 'max:255'],
            'seller_phone' => ['required', 'string', 'max:255'],
            'seller_whatsapp' => ['nullable', 'string', 'max:255'],
            'property_title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:land,house,apartment,commercial,other'],
            'purpose' => ['required', 'in:sale,rent'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'additional_features' => ['nullable', 'string'],
            'province_id' => ['nullable', 'exists:provinces,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'google_maps_location' => ['nullable', 'url'],
            'land_size' => ['nullable', 'numeric', 'min:0'],
            'building_size' => ['nullable', 'numeric', 'min:0'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'terms' => ['required', 'accepted'],
            'main_image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'additional_images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $referenceNumber = null;

        $propertyRequest = DB::transaction(function () use ($validated, $request, &$referenceNumber) {
            $referenceNumber = 'RQ-' . strtoupper(Str::random(8));

            $requestData = Arr::except($validated, ['main_image', 'additional_images', 'terms']);

            $requestData['reference_number'] = $referenceNumber;

            $propertyRequest = PropertyRequest::create($requestData);

            if ($request->hasFile('main_image')) {
                $path = $request->file('main_image')->store('property-requests', 'public');
                $propertyRequest->images()->create([
                    'image_path' => $path,
                    'is_main' => true,
                    'sort_order' => 0,
                ]);
            }

            if ($request->hasFile('additional_images')) {
                $sortOrder = 1;
                foreach ($request->file('additional_images') as $image) {
                    $path = $image->store('property-requests', 'public');
                    $propertyRequest->images()->create([
                        'image_path' => $path,
                        'is_main' => false,
                        'sort_order' => $sortOrder++,
                    ]);
                }
            }

            return $propertyRequest;
        });

        AdminNotifier::notifyAdmins(
            'property_request',
            'New property submission',
            $propertyRequest->seller_name . ' submitted "' . $propertyRequest->property_title . '".',
            route('admin.property-requests.show', $propertyRequest)
        );

        return redirect()
            ->route('home')
            ->with('success', 'Your property submission has been received successfully. Reference: ' . $referenceNumber);
    }
}
