<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
$grouped = [];
        foreach (WebsiteSetting::orderBy('group')->orderBy('key')->get() as $setting) {
            $grouped[$setting->group][] = $setting;
        }
        $settings = collect($grouped)->map(fn ($items) => collect($items));

        return view('admin.settings.index', compact('settings'));
    }

    public function update(SettingRequest $request)
    {
        foreach ($request->except('_token', '_method') as $key => $value) {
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

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully.');
    }
}
