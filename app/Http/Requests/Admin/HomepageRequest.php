<?php

namespace App\Http\Requests\Admin;

use App\Models\HomepageSection;
use App\Support\SiteContent;
use Illuminate\Foundation\Http\FormRequest;

class HomepageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            ...SiteContent::rules('homepage'),
            'sections' => ['sometimes', 'array'],
            'sections.*' => ['array:title,description,is_visible,sort_order'],
            'sections.*.title' => ['nullable', 'string', 'max:255'],
            'sections.*.description' => ['nullable', 'string', 'max:2000'],
            'sections.*.is_visible' => ['boolean'],
            'sections.*.sort_order' => ['nullable', 'integer', 'between:0,255'],
        ];
        foreach (HomepageSection::where('name', 'hero')->pluck('id') as $id) {
            $rules["section_image_{$id}"] = ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'];
        }

        return $rules;
    }
}
