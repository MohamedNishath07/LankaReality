<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PropertyRequestUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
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
        ];
    }
}
