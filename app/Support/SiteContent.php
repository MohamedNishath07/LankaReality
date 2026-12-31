<?php

namespace App\Support;

use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SiteContent
{
    public static function fields(string $editor): array
    {
        return array_merge(...array_values(config("site_content.$editor")));
    }

    public static function defaults(): array
    {
        $defaults = [];
        foreach (array_keys(config('site_content')) as $editor) {
            foreach (self::fields($editor) as $key => $field) {
                $defaults[$key] = $field[1];
            }
        }

        return $defaults;
    }

    public static function rules(string $editor): array
    {
        $rules = [];
        foreach (self::fields($editor) as $key => $field) {
            $rules[$key] = match ($field[2] ?? 'text') {
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'number' => ['sometimes', 'required', 'integer', 'between:1,24'],
                'url' => ['sometimes', 'required', 'string', 'max:2048', 'regex:~\A(?:/(?!/)|https?://[^/\s]+)[^\s\\\\]*\z~i'],
                'label' => ['nullable', 'string', 'max:30'],
                'textarea' => ['nullable', 'string', 'max:5000'],
                default => ['nullable', 'string', 'max:255'],
            };
            if (($field[2] ?? null) === 'image') {
                $rules["remove_$key"] = ['boolean'];
            }
        }

        return $rules;
    }

    public static function transaction(callable $save): void
    {
        $uploaded = [];
        $obsolete = [];
        try {
            DB::transaction(function () use ($save, &$uploaded, &$obsolete) {
                $save($uploaded, $obsolete);
            });
        } catch (\Throwable $error) {
            Storage::disk('public')->delete($uploaded);
            throw $error;
        }
        Storage::disk('public')->delete($obsolete);
    }

    public static function storeImage($file, string $key, array &$uploaded): string
    {
        $path = $file->store('settings', 'public');
        if (! $path) {
            throw ValidationException::withMessages([$key => 'Image upload failed. Please try again.']);
        }
        $uploaded[] = $path;

        return $path;
    }

    public static function save(string $editor, Request $request, array &$uploaded, array &$obsolete): void
    {
        foreach (self::fields($editor) as $key => $field) {
            if (($field[2] ?? null) === 'image') {
                if (! $request->hasFile($key) && ! $request->boolean("remove_$key")) {
                    continue;
                }
                $previous = WebsiteSetting::get($key);
                $value = $request->hasFile($key)
                    ? self::storeImage($request->file($key), $key, $uploaded)
                    : null;
                if ($previous && str_starts_with($previous, 'settings/')) {
                    $obsolete[] = $previous;
                }
            } elseif ($request->has($key)) {
                $value = $request->input($key) ?? '';
            } else {
                continue;
            }
            WebsiteSetting::updateOrCreate(['key' => $key], ['group' => $editor, 'value' => $value]);
        }
    }
}
