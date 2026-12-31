<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SlideshowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_manages_public_slides(): void
    {
        $disk = Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $save = fn ($changes) => $this->put('/admin/settings', ['slides' => $changes + ['enabled' => 1, 'seconds' => 6]]);
        $image = fn () => UploadedFile::fake()->image('ad.jpg');
        $save(['add' => [$image(), $image()]])->assertSessionHasNoErrors()->assertRedirect();
        $images = WebsiteSetting::slideshow()['images'];
        [$first, $second] = array_values($images);
        $disk->assertExists([$first, $second]);
        $this->get('/admin/settings')->assertOk()->assertSee($first)->assertDontSee('name="homepage_slideshow"', false);
        $this->get('/')->assertOk()->assertSeeInOrder([$first, $second, 'Next advertisement', '6000']);
        $save(['add' => [UploadedFile::fake()->create('bad.txt')], 'seconds' => 1])->assertSessionHasErrors(['slides.add.0', 'slides.seconds']);
        $save(['enabled' => 0])->assertSessionHasNoErrors();
        $this->get('/')->assertOk()->assertDontSee($first);
        [$a, $b] = array_keys($images);
        $save(['replace' => [$a => $image()], 'remove' => [$b => 1]])->assertSessionHasNoErrors();
        $disk->assertMissing([$first, $second]);
        $new = WebsiteSetting::slideshow()['images'][$a];
        $disk->assertExists($new);
        $this->get('/')->assertOk()->assertSee($new)->assertDontSee('Next advertisement');
        $save(['remove' => [$a => 1]])->assertSessionHasNoErrors();
        $this->get('/')->assertOk()->assertDontSee('homepage-ads');
    }
}
