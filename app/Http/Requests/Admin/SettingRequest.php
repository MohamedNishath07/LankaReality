<?php

namespace App\Http\Requests\Admin;

use App\Support\SiteContent;
use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $image = ['file', 'image', 'mimes:jpeg,png,webp', 'max:2048'];

        return [
            'slides' => ['sometimes', 'array:enabled,seconds,add,replace,remove,order'],
            'slides.enabled' => ['required_with:slides', 'boolean'],
            'slides.seconds' => ['required_with:slides', 'integer', 'between:3,30'],
            'slides.add' => ['array', 'max:10'],
            'slides.add.*' => $image,
            'slides.replace' => ['array', 'max:10'],
            'slides.replace.*' => $image,
            'slides.remove' => ['array', 'max:10'],
            'slides.remove.*' => ['boolean'],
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
            'slides.order' => ['array', 'max:10'],
            'slides.order.*' => ['string', 'distinct'],
            ...SiteContent::rules('website'),
            ...SiteContent::rules('slideshow'),
        ];
    }
}
