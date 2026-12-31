<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $slides = WebsiteSetting::slideshow();
        $grouped = [];
        foreach (WebsiteSetting::where('key', '!=', WebsiteSetting::SLIDESHOW)->orderBy('group')->orderBy('key')->get() as $setting) {
            $grouped[$setting->group][] = $setting;
        }
        $settings = collect($grouped)->map(fn ($items) => collect($items));

        return view('admin.settings.index', compact('settings', 'slides'));
    }

    public function update(SettingRequest $request)
    {
        $uploaded = [];
        $obsolete = [];
        try {
            DB::transaction(function () use ($request, &$uploaded, &$obsolete) {
                if ($request->has('slides')) {
                    $this->saveSlides($request, $uploaded, $obsolete);
                }
                $this->saveSettings($request);
            });
        } catch (\Throwable $error) {
            Storage::disk('public')->delete($uploaded);
            throw $error;
        }
        Storage::disk('public')->delete($obsolete);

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
                throw \Illuminate\Validation\ValidationException::withMessages(['slides' => 'Image upload failed. Please try again.']);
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
        foreach ($request->file('slides.add', []) as $file) {
            $images[(string) \Illuminate\Support\Str::uuid()] = $store($file);
        }
        if (count($images) > 10) {
            throw \Illuminate\Validation\ValidationException::withMessages(['slides' => 'Keep up to 10 slides. Remove some before adding more.']);
        }
        $setting->update(['value' => json_encode([
            'enabled' => $request->boolean('slides.enabled'),
            'seconds' => $request->integer('slides.seconds'),
            'images' => $images,
        ], JSON_THROW_ON_ERROR)]);
    }

    private function saveSettings(SettingRequest $request): void
    {
        foreach ($request->except('_token', '_method', 'slides', WebsiteSetting::SLIDESHOW) as $key => $value) {
            $setting = WebsiteSetting::where('key', $key)->first();
            if (! $setting) {
                continue;
            }

            if ($setting->type === 'image' && $request->hasFile($key)) {
                if ($setting->value) {
                    Storage::disk('public')->delete($setting->value);
                }
                $value = $request->file($key)->store('settings', 'public');
            }

            $setting->update(['value' => $value]);
        }

    }
}
