<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInquiriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_inquiries_index_is_accessible(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $response = $this->get('/admin/inquiries');

        $response->assertStatus(200);
        $response->assertViewIs('admin.inquiries.index');
    }

    public function test_admin_can_view_inquiry(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $property = Property::factory()->create();
        $inquiry = Inquiry::factory()->create([
            'property_id' => $property->id,
            'is_read' => false,
        ]);

        $response = $this->get('/admin/inquiries/' . $inquiry->id);

        $response->assertStatus(200);
        $response->assertViewIs('admin.inquiries.show');

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'is_read' => true,
        ]);
    }

    public function test_admin_can_delete_inquiry(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $inquiry = Inquiry::factory()->create();

        $response = $this->delete('/admin/inquiries/' . $inquiry->id);

        $response->assertRedirect('/admin/inquiries');
        $this->assertDatabaseMissing('inquiries', ['id' => $inquiry->id]);
    }

    public function test_unauthenticated_user_cannot_access_inquiries(): void
    {
        $response = $this->get('/admin/inquiries');

        $response->assertRedirect('/admin/login');
    }
}
