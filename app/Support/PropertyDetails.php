<?php

namespace App\Support;

use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class PropertyDetails
{
    public const LABELS = [
        'bedrooms' => 'Bedrooms',
        'bathrooms' => 'Bathrooms',
        'land_size' => 'Land size',
        'building_size' => 'Building size',
    ];

    public const FIELDS = [
        'land' => ['land_size'],
        'house' => ['bedrooms', 'bathrooms', 'land_size', 'building_size'],
        'apartment' => ['bedrooms', 'bathrooms', 'building_size'],
        'commercial' => ['bathrooms', 'land_size', 'building_size'],
        'other' => ['bedrooms', 'bathrooms', 'land_size', 'building_size'],
    ];

    public const UNITS = [
        'land_size' => ['sqft' => 'sq ft', 'perches' => 'perches', 'acres' => 'acres', 'sqm' => 'sq m'],
        'building_size' => ['sqft' => 'sq ft', 'sqm' => 'sq m'],
    ];

    public static function values(object $record): array
    {
        $values = [];
        foreach (self::FIELDS[$record->category] ?? [] as $field) {
            if ($record->$field !== null) {
                $values[$field] = $record->$field.(isset(self::UNITS[$field]) ? ' sq ft' : '');
            }
        }

        return $values;
    }

    public static function rules(mixed $category): array
    {
        $fields = is_string($category) ? self::FIELDS[$category] ?? [] : [];
        $rules = [];
        foreach ($fields as $field) {
            if (isset(self::UNITS[$field])) {
                $rules[$field] = ['nullable', 'numeric', 'min:0', 'max:99999999.99'];
                $rules[$field.'_unit'] = ['nullable', Rule::in(array_keys(self::UNITS[$field]))];
            } else {
                $rules[$field] = ['nullable', 'integer', 'between:0,255'];
            }
        }
        return $rules;
    }

    // Both listing and request tables store areas in square feet.
    public static function normalize(array $data): array
    {
        foreach (array_diff(array_keys(self::LABELS), self::FIELDS[$data['category']]) as $field) {
            $data[$field] = null;
        }
        foreach (self::UNITS as $field => $units) {
            $unit = $data[$field.'_unit'] ?? 'sqft';
            unset($data[$field.'_unit']);
            if (isset($data[$field])) {
                $factor = match ($unit) {
                    'perches' => 272.25,
                    'acres' => 43560,
                    'sqm' => 1 / 0.09290304,
                    default => 1,
                };
                $data[$field] = round($data[$field] * $factor, 2);
                if ($data[$field] > 99999999.99) {
                    throw ValidationException::withMessages([$field => 'Area exceeds 99,999,999.99 square feet.']);
                }
            }
        }
        return $data;
    }
}
