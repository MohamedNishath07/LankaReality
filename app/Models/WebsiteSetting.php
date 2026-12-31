<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'group',
        'value',
    ];

    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = self::where('key', $key)->value('value');
        return $setting ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public const SLIDESHOW = 'homepage_slideshow';

    public static function slideshow(): array
    {
        return json_decode(self::get(self::SLIDESHOW, '{}'), true, flags: JSON_THROW_ON_ERROR)
            + ['enabled' => true, 'seconds' => 5, 'images' => []];
    }

    public static function allSettings(): array
    {
        return self::where('key', '!=', self::SLIDESHOW)->pluck('value', 'key')->toArray() + \App\Support\SiteContent::defaults();
    }
}
