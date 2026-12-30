<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HomepageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [];

        foreach ($this->input('sections', []) as $id => $section) {
            $rules["sections.{$id}.title"] = ['nullable', 'string', 'max:255'];
            $rules["sections.{$id}.subtitle"] = ['nullable', 'string', 'max:255'];
            $rules["sections.{$id}.content"] = ['nullable', 'string'];
            $rules["sections.{$id}.is_visible"] = ['boolean'];
            $rules["sections.{$id}.sort_order"] = ['nullable', 'integer', 'min:0'];
        }

        return $rules;
    }
}
