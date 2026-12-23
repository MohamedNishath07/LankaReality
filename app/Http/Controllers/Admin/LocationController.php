<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\District;
use App\Models\City;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $provinces = Province::with(['districts.cities'])->orderBy('name')->get();

        return view('admin.locations.index', compact('provinces'));
    }

    public function storeProvince(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255|unique:provinces,name']);
        Province::create($data);

        return back()->with('success', 'Province added.');
    }

    public function storeDistrict(Request $request)
    {
        $data = $request->validate([
            'province_id' => 'required|exists:provinces,id',
            'name' => 'required|string|max:255',
        ]);
        District::create($data);

        return back()->with('success', 'District added.');
    }

    public function storeCity(Request $request)
    {
        $data = $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|string|max:255',
        ]);
        City::create($data);

        return back()->with('success', 'City added.');
    }

    public function destroyProvince(Province $province)
    {
        $province->delete();

        return back()->with('success', 'Province deleted.');
    }

    public function destroyDistrict(District $district)
    {
        $district->delete();

        return back()->with('success', 'District deleted.');
    }

    public function destroyCity(City $city)
    {
        $city->delete();

        return back()->with('success', 'City deleted.');
    }
}
