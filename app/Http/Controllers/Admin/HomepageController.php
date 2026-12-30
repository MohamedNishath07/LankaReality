<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HomepageRequest;
use App\Models\HomepageSection;
use Illuminate\Support\Facades\Storage;

class HomepageController extends Controller
{
    public function index()
    {
        $sections = HomepageSection::orderBy('sort_order')->get();

        return view('admin.homepage.index', compact('sections'));
    }

    public function update(HomepageRequest $request)
    {
        foreach ($request->input('sections', []) as $id => $data) {
            $section = HomepageSection::find($id);
            if ($section) {
                $section->update([
                    'title' => $data['title'] ?? $section->title,
                    'subtitle' => $data['subtitle'] ?? $section->subtitle,
                    'content' => $data['content'] ?? $section->content,
                    'is_visible' => isset($data['is_visible']),
                    'sort_order' => $data['sort_order'] ?? $section->sort_order,
                ]);

                if ($section->name === 'hero' && $request->hasFile("section_image_{$id}")) {
                    if ($section->image_path) {
                        Storage::disk('public')->delete($section->image_path);
                    }
                    $section->update([
                        'image_path' => $request->file("section_image_{$id}")->store('homepage', 'public'),
                    ]);
                }
            }
        }

        return redirect()->route('admin.homepage.index')->with('success', 'Homepage updated.');
    }
}
