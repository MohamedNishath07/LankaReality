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

    public function test_blank_replacement_inputs_do_not_block_image_uploads(): void
    {
        $disk = Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $image = fn () => UploadedFile::fake()->image('banner.jpg');
        $options = ['enabled' => 1, 'seconds' => 5];
        $this->put('/admin/settings', ['slides' => $options + ['add' => [$image(), $image()]]])
            ->assertSessionHasNoErrors();
        $images = WebsiteSetting::slideshow()['images'];
        [$a, $b] = array_keys($images);

        // PHP normalizes unused associative multipart file slots to null.
        $this->post('/admin/settings', [
            '_method' => 'PUT',
            'slides' => $options + [
                'order' => [$a, $b],
                'replace' => [$a => null, $b => null],
                'add' => [$image()],
            ],
            'logo' => $image(),
            'favicon' => $image(),
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $saved = WebsiteSetting::slideshow()['images'];
        $this->assertCount(3, $saved);
        $this->assertSame($images, array_slice($saved, 0, 2, true));
        $disk->assertExists([...array_values($saved), WebsiteSetting::get('logo'), WebsiteSetting::get('favicon')]);

        $this->put('/admin/settings', ['slides' => $options + [
            'add' => [null],
            'replace' => [$a => $image(), $b => null],
        ]])->assertSessionHasNoErrors();
        $updated = WebsiteSetting::slideshow()['images'];
        $this->assertCount(3, $updated);
        $this->assertNotSame($saved[$a], $updated[$a]);
        $this->assertSame($saved[$b], $updated[$b]);
        $this->put('/admin/settings', ['slides' => $options + [
            'replace' => [$a => null, $b => UploadedFile::fake()->create('bad.txt')],
        ]])->assertSessionHasErrors("slides.replace.$b");
        $this->assertSame($updated, WebsiteSetting::slideshow()['images']);
    }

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

    public function test_slideshow_image_upload_limit_is_5mb(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $options = ['enabled' => 1, 'seconds' => 5];

        $this->put('/admin/settings', ['slides' => $options + [
            'add' => [UploadedFile::fake()->image('five-mb.jpg')->size(5120)],
        ]])->assertSessionHasNoErrors();

        $this->put('/admin/settings', ['slides' => $options + [
            'add' => [UploadedFile::fake()->image('over-five-mb.jpg')->size(5121)],
        ]])->assertSessionHasErrors('slides.add.0');
    }
}
