<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\PropertyRequest;
use App\Models\Province;
use App\Models\District;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPropertyRequestsTest extends TestCase
{
    use RefreshDatabase;

    public function test_property_requests_index_is_accessible(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $response = $this->get('/admin/property-requests');

        $response->assertStatus(200);
        $response->assertViewIs('admin.property-requests.index');
    }

    public function test_admin_can_approve_property_request(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $province = Province::factory()->create(['name' => 'Colombo']);
        $district = District::factory()->create(['province_id' => $province->id, 'name' => 'Colombo District']);

        $propertyRequest = PropertyRequest::factory()->create([
            'status' => 'pending',
            'province_id' => $province->id,
            'district_id' => $district->id,
        ]);

        $response = $this->post('/admin/property-requests/' . $propertyRequest->id . '/approve');

        $response->assertRedirect('/admin/property-requests');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('property_requests', [
            'id' => $propertyRequest->id,
            'status' => 'approved',
        ]);

        $this->assertDatabaseHas('properties', [
            'title' => $propertyRequest->property_title,
        ]);
    }

    public function test_admin_can_reject_property_request(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $province = Province::factory()->create(['name' => 'Colombo']);
        $district = District::factory()->create(['province_id' => $province->id, 'name' => 'Colombo District']);

        $propertyRequest = PropertyRequest::factory()->create([
            'status' => 'pending',
            'province_id' => $province->id,
            'district_id' => $district->id,
        ]);

        $response = $this->post('/admin/property-requests/' . $propertyRequest->id . '/reject');

        $response->assertRedirect('/admin/property-requests');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('property_requests', [
            'id' => $propertyRequest->id,
            'status' => 'rejected',
        ]);
    }

    public function test_admin_cannot_approve_already_approved_request(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $province = Province::factory()->create(['name' => 'Colombo']);
        $district = District::factory()->create(['province_id' => $province->id, 'name' => 'Colombo District']);

        $propertyRequest = PropertyRequest::factory()->create([
            'status' => 'approved',
            'province_id' => $province->id,
            'district_id' => $district->id,
        ]);

        $response = $this->post('/admin/property-requests/' . $propertyRequest->id . '/approve');

        $response->assertRedirect('/admin/property-requests');
        $response->assertSessionHas('error');
    }

    public function test_admin_can_delete_property_request(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $province = Province::factory()->create(['name' => 'Colombo']);
        $district = District::factory()->create(['province_id' => $province->id, 'name' => 'Colombo District']);

        $propertyRequest = PropertyRequest::factory()->create([
            'province_id' => $province->id,
            'district_id' => $district->id,
        ]);

        $response = $this->delete('/admin/property-requests/' . $propertyRequest->id);

        $response->assertRedirect('/admin/property-requests');
        $this->assertDatabaseMissing('property_requests', ['id' => $propertyRequest->id]);
    }

    public function test_unauthenticated_user_cannot_access_property_requests(): void
    {
        $response = $this->get('/admin/property-requests');

        $response->assertRedirect('/admin/login');
    }
}
