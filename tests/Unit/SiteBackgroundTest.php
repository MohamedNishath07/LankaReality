<?php

namespace Tests\Unit;

use App\Support\SiteBackground;
use PHPUnit\Framework\TestCase;

class SiteBackgroundTest extends TestCase
{
    public function test_primary_color_selects_a_coordinated_background_family(): void
    {
        $this->assertSame('images/lankareality-background.svg', SiteBackground::forPrimaryColor('#142B45'));
        $this->assertSame('images/lankareality-background-green.svg', SiteBackground::forPrimaryColor('#16A34A'));
        $this->assertSame('images/lankareality-background-violet.svg', SiteBackground::forPrimaryColor('#7C3AED'));
        $this->assertSame('images/lankareality-background-warm.svg', SiteBackground::forPrimaryColor('#EA580C'));
        $this->assertSame('images/lankareality-background.svg', SiteBackground::forPrimaryColor('#FFFFFF'));
    }

    public function test_invalid_primary_color_uses_the_navy_background(): void
    {
        $this->assertSame('images/lankareality-background.svg', SiteBackground::forPrimaryColor('not-a-color'));
    }
}
