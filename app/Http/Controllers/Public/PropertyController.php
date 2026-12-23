<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Property;
use App\Models\Province;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::published()
            ->with(['images', 'province', 'district']);

        if ($request->filled('purpose')) {
            $query->where('purpose', $request->purpose);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('province')) {
            $query->where('province_id', $request->province);
        }

        if ($request->filled('district')) {
            $query->where('district_id', $request->district);
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        if ($request->filled('bathrooms')) {
            $query->where('bathrooms', '>=', $request->bathrooms);
        }

        if ($request->filled('land_size')) {
            $query->where('land_size', '>=', $request->land_size);
        }

        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'oldest' => $query->oldest(),
            'price_low' => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        $properties = $query->paginate(9)->withQueryString();

        $provinces = Province::with('districts')->get();

        return view('properties.index', compact('properties', 'provinces', 'request'));
    }

    public function show(Property $property)
    {
        if (! $property->is_published || $property->status !== 'published') {
            abort(404);
        }

        $property->load(['images', 'province', 'district', 'featuresList', 'inquiries']);

        $related = Property::published()
            ->where('id', '!=', $property->id)
            ->where(function ($q) use ($property) {
                $q->where('category', $property->category)
                  ->orWhere('district_id', $property->district_id);
            })
            ->with(['images'])
            ->latest()
            ->take(4)
            ->get();

        return view('properties.show', compact('property', 'related'));
    }
}
