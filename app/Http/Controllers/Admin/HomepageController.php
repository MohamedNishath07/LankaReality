<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HomepageRequest;
use App\Models\HomepageSection;
use App\Support\SiteContent;

class HomepageController extends Controller
{
    public function index()
    {
        $sections = HomepageSection::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.homepage.index', compact('sections'));
    }

    public function update(HomepageRequest $request)
    {
        SiteContent::transaction(function (&$uploaded, &$obsolete) use ($request) {
            SiteContent::save('homepage', $request, $uploaded, $obsolete);
            $data = $request->validated('sections', []);
            foreach (HomepageSection::whereIn('id', array_keys($data))->get() as $section) {
                $id = $section->id;
                $fields = $data[$id] ?? null;
                if (! $fields) {
                    continue;
                }
                $section->fill($fields);
                $section->is_visible = $request->boolean("sections.$id.is_visible");
                $section->sort_order ??= $section->getOriginal('sort_order');

                $key = "section_image_$id";
                if ($section->name === 'hero' && $request->hasFile($key)) {
                    if ($section->image_path) {
                        $obsolete[] = $section->image_path;
                    }
                    $section->image_path = SiteContent::storeImage($request->file($key), $key, $uploaded);
                }
                $section->save();
            }
        });

        return redirect()->route('admin.homepage.index')->with('success', 'Homepage updated.');
    }
}
