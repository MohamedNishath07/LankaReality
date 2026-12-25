<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_index_is_accessible(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        WebsiteSetting::factory()->create([
            'key' => 'website_name',
            'value' => 'Test Site',
            'group' => 'general',
        ]);
        WebsiteSetting::factory()->create([
            'key' => 'primary_color',
            'value' => '#142B45',
            'group' => 'colors',
        ]);

        $response = $this->get('/admin/settings');

        $response->assertStatus(200);
        $response->assertViewIs('admin.settings.index');
        $response->assertSee('Choose a preset');
        $response->assertSee('Save Changes');
    }

    public function test_admin_can_update_settings(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        WebsiteSetting::factory()->create([
            'key' => 'website_name',
            'value' => 'Old Name',
            'group' => 'general',
        ]);

        $response = $this->put('/admin/settings', [
            'website_name' => 'New Name',
        ]);

        $response->assertRedirect('/admin/settings');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('website_settings', [
            'key' => 'website_name',
            'value' => 'New Name',
        ]);
    }

    public function test_admin_can_save_brand_colors_and_default_social_links(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        foreach ([
            'primary_color' => ['#142B45', 'colors'],
            'secondary_color' => ['#159B78', 'colors'],
            'facebook_link' => ['#', 'social'],
            'twitter_link' => ['#', 'social'],
            'instagram_link' => ['#', 'social'],
            'linkedin_link' => ['#', 'social'],
        ] as $key => [$value, $group]) {
            WebsiteSetting::factory()->create(compact('key', 'value', 'group'));
        }

        $response = $this->put('/admin/settings', [
            'primary_color' => '#2563EB',
            'secondary_color' => '#16A34A',
            'facebook_link' => '#',
            'twitter_link' => '#',
            'instagram_link' => '#',
            'linkedin_link' => '#',
        ]);

        $response->assertRedirect('/admin/settings');
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('website_settings', ['key' => 'primary_color', 'value' => '#2563EB']);
        $this->assertDatabaseHas('website_settings', ['key' => 'secondary_color', 'value' => '#16A34A']);

        $this->get(route('pages.about'))
            ->assertSee('style="--site-primary: #2563EB; --site-secondary: #16A34A"', false)
            ->assertSee('images/lankareality-background.svg');
    }

    public function test_saving_a_green_primary_color_selects_its_matching_public_background(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        WebsiteSetting::factory()->create([
            'key' => 'primary_color',
            'value' => '#142B45',
            'group' => 'colors',
        ]);

        $this->put('/admin/settings', ['primary_color' => '#16A34A'])
            ->assertRedirect('/admin/settings')
            ->assertSessionHasNoErrors();

        $this->get(route('pages.about'))
            ->assertOk()
            ->assertSee('images/lankareality-background-green.svg');
    }

    public function test_unauthenticated_user_cannot_access_settings(): void
    {
        $response = $this->get('/admin/settings');

        $response->assertRedirect('/admin/login');
    }
}
