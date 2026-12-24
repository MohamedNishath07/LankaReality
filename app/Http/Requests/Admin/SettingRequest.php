<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'website_name' => ['nullable', 'string', 'max:255'],
            'primary_color' => ['nullable', 'regex:/\A#[0-9A-Fa-f]{6}\z/'],
            'secondary_color' => ['nullable', 'regex:/\A#[0-9A-Fa-f]{6}\z/'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'whatsapp_number' => ['nullable', 'string', 'max:50'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'facebook_link' => ['nullable', 'string', 'max:2048', 'regex:/\A(?:#|https?:\/\/\S+)\z/i'],
            'twitter_link' => ['nullable', 'string', 'max:2048', 'regex:/\A(?:#|https?:\/\/\S+)\z/i'],
            'instagram_link' => ['nullable', 'string', 'max:2048', 'regex:/\A(?:#|https?:\/\/\S+)\z/i'],
            'linkedin_link' => ['nullable', 'string', 'max:2048', 'regex:/\A(?:#|https?:\/\/\S+)\z/i'],
            'footer_description' => ['nullable', 'string'],
            'copyright_text' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'favicon' => ['nullable', 'image', 'mimes:ico,png,jpg,jpeg', 'max:5120'],
        ];
    }
}
