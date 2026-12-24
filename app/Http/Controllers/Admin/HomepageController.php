<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HomepageRequest;
use App\Models\HomepageSection;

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
                ]);
            }
        }

        return redirect()->route('admin.homepage.index')->with('success', 'Homepage updated.');
    }
}
