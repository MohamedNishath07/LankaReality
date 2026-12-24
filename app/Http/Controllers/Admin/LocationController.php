<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LocationRequest;
use App\Models\Province;
use App\Models\District;
use App\Models\City;
use Illuminate\Support\Facades\Storage;

class LocationController extends Controller
{
    public function index()
    {
        $provinces = Province::with(['districts.cities'])->orderBy('name')->get();

        return view('admin.locations.index', compact('provinces'));
    }

    public function storeProvince(LocationRequest $request)
    {
        Province::create($request->validated());

        return redirect()->route('admin.locations.index')->with('success', 'Province added.');
    }

    public function storeDistrict(LocationRequest $request)
    {
        $request->validate(['province_id' => 'required|exists:provinces,id']);
        $data = array_merge($request->validated(), $request->only('province_id'));

        District::create($data);

        return redirect()->route('admin.locations.index')->with('success', 'District added.');
    }

    public function storeCity(LocationRequest $request)
    {
        $request->validate(['district_id' => 'required|exists:districts,id']);
        $data = array_merge($request->validated(), $request->only('district_id'));

        City::create($data);

        return redirect()->route('admin.locations.index')->with('success', 'City added.');
    }

    public function destroyProvince(Province $province)
    {
        $province->delete();

        return redirect()->route('admin.locations.index')->with('success', 'Province deleted.');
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
