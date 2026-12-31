<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PropertyRequest;
use App\Http\Requests\Admin\PropertyUpdateRequest;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyFeature;
use App\Models\Province;
use App\Models\District;
use App\Support\AdminNotifier;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index()
    {
        $query = Property::with(['province', 'district', 'images'])->latest();

        if (request()->filled('search')) {
            $query->where('title', 'like', '%' . request()->search . '%');
        }
        if (request()->filled('status')) {
            $query->where('status', request()->status);
        }
        if (request()->filled('category')) {
            $query->where('category', request()->category);
        }

        $properties = $query->paginate(15)->withQueryString();

        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        $provinces = Province::with('districts')->get();
        $features = PropertyFeature::orderBy('name')->get();

        return view('admin.properties.create', compact('provinces', 'features'));
    }

    public function store(PropertyRequest $request)
    {
        $data = \App\Support\PropertyDetails::normalize($request->validated());
        $data['slug'] = Str::slug($request->title) . '-' . uniqid();
        $data['reference_number'] = 'PR-' . strtoupper(Str::random(8));
        $data['user_id'] = auth()->id();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['purpose'] = $request->listing_type;

        $property = Property::create($data);

        if ($request->hasFile('main_image')) {
            $path = $request->file('main_image')->store('properties', 'public');
            $property->images()->create([
                'image_path' => $path,
                'is_main' => true,
                'sort_order' => 0,
            ]);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $img) {
                $path = $img->store('properties', 'public');
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'sort_order' => $i,
                ]);
            }
        }

        if ($request->filled('features')) {
            $property->featuresList()->sync($request->features);
        }

        $this->notifyPropertyChange(
            $property,
            'Property created',
            '"' . $property->title . '" was added to the listings.'
        );

        return redirect()->route('admin.properties.index')->with('success', 'Property created successfully.');
    }

    public function show(Property $property)
    {
        $property->load(['province', 'district', 'featuresList', 'images']);

        return view('admin.properties.show', compact('property'));
    }

    public function edit(Property $property)
    {
        $property->load(['featuresList', 'images']);
        $provinces = Province::with('districts')->get();
        $features = PropertyFeature::orderBy('name')->get();
        $districts = District::where('province_id', $property->province_id)->get();

        return view('admin.properties.edit', compact('property', 'provinces', 'features', 'districts'));
    }

    public function update(PropertyUpdateRequest $request, Property $property)
    {
        $data = \App\Support\PropertyDetails::normalize($request->validated());
        $data['is_featured'] = $request->boolean('is_featured');
        $data['purpose'] = $request->listing_type;

        $property->update($data);

        if ($request->hasFile('main_image')) {
            foreach ($property->mainImage as $oldMain) {
                Storage::disk('public')->delete($oldMain->image_path);
                $oldMain->delete();
            }
            $path = $request->file('main_image')->store('properties', 'public');
            $property->images()->create([
                'image_path' => $path,
                'is_main' => true,
                'sort_order' => 0,
            ]);
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $img) {
                $path = $img->store('properties', 'public');
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'sort_order' => $property->images()->count() + $i,
                ]);
            }
        }

        $property->featuresList()->sync($request->features ?? []);

        $this->notifyPropertyChange(
            $property,
            'Property updated',
            '"' . $property->title . '" details were updated.'
        );

        return redirect()->route('admin.properties.index')->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        $propertyTitle = $property->title;

        foreach ($property->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        $property->delete();

        AdminNotifier::notifyAdmins(
            'property_change',
            'Property deleted',
            '"' . $propertyTitle . '" was removed from the listings.',
            route('admin.properties.index')
        );

        return redirect()->route('admin.properties.index')->with('success', 'Property deleted successfully.');
    }

    public function publish(Property $property)
    {
        $property->update(['status' => 'published', 'published_at' => now()]);
        $this->notifyPropertyChange($property, 'Property status changed', '"' . $property->title . '" is now published.');

        return back()->with('success', 'Property published.');
    }

    public function unpublish(Property $property)
    {
        $property->update(['status' => 'draft', 'published_at' => null]);
        $this->notifyPropertyChange($property, 'Property status changed', '"' . $property->title . '" was moved to draft.');

        return back()->with('success', 'Property unpublished.');
    }

    public function toggleFeatured(Property $property)
    {
        $property->update(['is_featured' => ! $property->is_featured]);
        $this->notifyPropertyChange(
            $property,
            'Featured status changed',
            '"' . $property->title . '" ' . ($property->is_featured ? 'was featured.' : 'is no longer featured.')
        );

        return back()->with('success', 'Featured status updated.');
    }

    public function markSold(Property $property)
    {
        $property->update(['status' => 'sold']);
        $this->notifyPropertyChange($property, 'Property status changed', '"' . $property->title . '" was marked as sold.');

        return back()->with('success', 'Property marked as sold.');
    }

    public function markRented(Property $property)
    {
        $property->update(['status' => 'rented']);
        $this->notifyPropertyChange($property, 'Property status changed', '"' . $property->title . '" was marked as rented.');

        return back()->with('success', 'Property marked as rented.');
    }

    private function notifyPropertyChange(Property $property, string $title, string $message): void
    {
        AdminNotifier::notifyAdmins(
            'property_change',
            $title,
            $message,
            route('admin.properties.show', $property)
        );
    }

    public function destroyImage(PropertyImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Image deleted.');
    }
}
