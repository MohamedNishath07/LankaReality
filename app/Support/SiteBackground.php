<?php

namespace App\Support;

class SiteBackground
{
    public static function forPrimaryColor(string $color): string
    {
        if (! preg_match('/\A#[0-9A-Fa-f]{6}\z/', $color)) {
            return 'images/lankareality-background.svg';
        }

        $red = hexdec(substr($color, 1, 2)) / 255;
        $green = hexdec(substr($color, 3, 2)) / 255;
        $blue = hexdec(substr($color, 5, 2)) / 255;
        $max = max($red, $green, $blue);
        $min = min($red, $green, $blue);
        $delta = $max - $min;

        if ($delta < 0.12) {
            return 'images/lankareality-background.svg';
        }

        if ($max === $red) {
            $hue = 60 * fmod(($green - $blue) / $delta, 6);
        } elseif ($max === $green) {
            $hue = 60 * (($blue - $red) / $delta + 2);
        } else {
            $hue = 60 * (($red - $green) / $delta + 4);
        }

        $hue = fmod($hue + 360, 360);

        if ($hue >= 75 && $hue < 180) {
            return 'images/lankareality-background-green.svg';
        }

        if ($hue >= 235 && $hue < 305) {
            return 'images/lankareality-background-violet.svg';
        }

        if ($hue >= 305 || $hue < 75) {
            return 'images/lankareality-background-warm.svg';
        }

        return 'images/lankareality-background.svg';
    }
}
