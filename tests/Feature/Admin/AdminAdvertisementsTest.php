<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Advertisement;
use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAdvertisementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_advertisements_index_is_accessible(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $response = $this->get('/admin/advertisements');

        $response->assertStatus(200);
        $response->assertViewIs('admin.advertisements.index');
    }

    public function test_admin_can_store_advertisement(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $response = $this->post('/admin/advertisements', [
            'title' => 'Test Advertisement',
            'description' => 'Test description',
            'button_text' => 'Learn More',
            'link' => 'https://example.com',
            'image' => \Illuminate\Http\UploadedFile::fake()->image('ad.jpg'),
            'sort_order' => 1,
            'is_active' => true,
            'duration' => 5,
        ]);

        $response->assertRedirect('/admin/advertisements');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('advertisements', [
            'title' => 'Test Advertisement',
        ]);
    }

    public function test_admin_can_update_advertisement(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $advertisement = Advertisement::factory()->create([
            'title' => 'Original Title',
        ]);

        $response = $this->put('/admin/advertisements/' . $advertisement->id, [
            'title' => 'Updated Title',
            'description' => 'Updated description',
            'sort_order' => 2,
            'is_active' => true,
            'duration' => 5,
        ]);

        $response->assertRedirect('/admin/advertisements');

        $this->assertDatabaseHas('advertisements', [
            'id' => $advertisement->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_admin_can_delete_advertisement(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $advertisement = Advertisement::factory()->create();

        $response = $this->delete('/admin/advertisements/' . $advertisement->id);

        $response->assertRedirect('/admin/advertisements');
        $this->assertDatabaseMissing('advertisements', ['id' => $advertisement->id]);
    }

    public function test_admin_can_toggle_advertisement(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $advertisement = Advertisement::factory()->create(['is_active' => true]);

        $response = $this->post('/admin/advertisements/' . $advertisement->id . '/toggle');

        $response->assertRedirect('/admin/advertisements');

        $this->assertDatabaseHas('advertisements', [
            'id' => $advertisement->id,
            'is_active' => false,
        ]);
    }

    public function test_unauthenticated_user_cannot_access_advertisements(): void
    {
        $response = $this->get('/admin/advertisements');

        $response->assertRedirect('/admin/login');
    }
}
