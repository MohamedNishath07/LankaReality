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

        $response = $this->get('/admin/settings');

        $response->assertStatus(200);
        $response->assertViewIs('admin.settings.index');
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

    public function test_unauthenticated_user_cannot_access_settings(): void
    {
        $response = $this->get('/admin/settings');

        $response->assertRedirect('/admin/login');
    }
}
