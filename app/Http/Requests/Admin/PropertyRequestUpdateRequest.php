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
            'property_title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'in:land,house,apartment,commercial,other'],
            'purpose' => ['required', 'in:sale,rent'],
            'price' => ['required', 'integer', 'min:0'],
            'province_id' => ['required', 'exists:provinces,id'],
            'district_id' => ['required', 'integer', \Illuminate\Validation\Rule::exists('districts', 'id')->where('province_id', $this->integer('province_id'))],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'integer', 'min:0'],
            'land_size' => ['nullable', 'numeric', 'min:0'],
            'building_size' => ['nullable', 'numeric', 'min:0'],
            'admin_notes' => ['nullable', 'string'],
        ];
    }
}
