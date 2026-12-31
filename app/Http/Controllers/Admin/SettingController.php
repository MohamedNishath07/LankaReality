<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\WebsiteSetting;
use App\Support\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SettingController extends Controller
{
    public function index()
    {
        $slides = WebsiteSetting::slideshow();
        $grouped = [];
        foreach (WebsiteSetting::whereNotIn('key', [WebsiteSetting::SLIDESHOW, ...array_keys(SiteContent::defaults())])->orderBy('group')->orderBy('key')->get() as $setting) {
            $grouped[$setting->group][] = $setting;
        }
        $settings = collect($grouped)->map(fn ($items) => collect($items));

        return view('admin.settings.index', compact('settings', 'slides'));
    }

    public function update(SettingRequest $request)
    {
        SiteContent::transaction(function (&$uploaded, &$obsolete) use ($request) {
            if ($request->has('slides')) {
                $this->saveSlides($request, $uploaded, $obsolete);
            }
            SiteContent::save('website', $request, $uploaded, $obsolete);
            SiteContent::save('slideshow', $request, $uploaded, $obsolete);
            foreach ($request->safe()->except(['slides', ...array_keys(SiteContent::defaults())]) as $key => $value) {
                if (! str_starts_with($key, 'remove_')) {
                    WebsiteSetting::set($key, $value);
                }
            }
        });

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully.');
    }

    private function saveSlides(SettingRequest $request, array &$uploaded, array &$obsolete): void
    {
        $setting = WebsiteSetting::firstOrCreate(['key' => WebsiteSetting::SLIDESHOW], [
            'group' => 'homepage', 'value' => '{}',
        ]);
        $setting = WebsiteSetting::whereKey($setting->id)->lockForUpdate()->firstOrFail();
        $images = WebsiteSetting::slideshow()['images'];
        $store = function ($file) use (&$uploaded) {
            $path = $file->store('slideshow', 'public');
            if (! $path) {
                throw ValidationException::withMessages(['slides' => 'Image upload failed. Please try again.']);
            }

            return $uploaded[] = $path;
        };

        foreach ($images as $id => $path) {
            if ($request->boolean("slides.remove.$id")) {
                unset($images[$id]);
            } elseif ($request->hasFile("slides.replace.$id")) {
                $images[$id] = $store($request->file("slides.replace.$id"));
            } else {
                continue;
            }
            $obsolete[] = $path;
        }
        // Reorder existing IDs only. Preserve slides added by another editor.
        $order = array_flip($request->input('slides.order', []));
        $images = array_replace(array_intersect_key($order, $images), $images);

        foreach ($request->file('slides.add', []) as $file) {
            if ($file === null) {
                continue;
            }
            $images[(string) Str::uuid()] = $store($file);
        }
        if (count($images) > 10) {
            throw ValidationException::withMessages(['slides' => 'Keep up to 10 slides. Remove some before adding more.']);
        }
        $setting->update(['value' => json_encode([
            'enabled' => $request->boolean('slides.enabled'),
            'seconds' => $request->integer('slides.seconds'),
            'images' => $images,
        ], JSON_THROW_ON_ERROR)]);
    }

    public function pages()
    {
        return view('admin.settings.pages');
    }

    public function updatePages(Request $request)
    {
        $request->validate(SiteContent::rules('pages'));
        SiteContent::transaction(function (&$uploaded, &$obsolete) use ($request) {
            SiteContent::save('pages', $request, $uploaded, $obsolete);
        });

        return redirect()->route('admin.pages.index')->with('success', 'Pages updated.');
    }
}
