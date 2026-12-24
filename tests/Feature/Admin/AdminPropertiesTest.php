<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Property;
use App\Models\Province;
use App\Models\District;
use App\Models\PropertyFeature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPropertiesTest extends TestCase
{
    use RefreshDatabase;

    public function test_properties_index_is_accessible(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $response = $this->get('/admin/properties');

        $response->assertStatus(200);
        $response->assertViewIs('admin.properties.index');
    }

    public function test_properties_create_is_accessible(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        Province::factory()->create(['name' => 'Colombo']);
        PropertyFeature::factory()->create(['name' => 'Parking']);

        $response = $this->get('/admin/properties/create');

        $response->assertStatus(200);
        $response->assertViewIs('admin.properties.create');
    }

    public function test_admin_can_store_property(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $province = Province::factory()->create(['name' => 'Colombo']);
        $district = District::factory()->create(['province_id' => $province->id, 'name' => 'Colombo District']);
        $feature = PropertyFeature::factory()->create(['name' => 'Parking']);

        $response = $this->post('/admin/properties', [
            'title' => 'Test Property',
            'description' => 'A beautiful test property',
            'category' => 'house',
            'listing_type' => 'sale',
            'price' => '50000000',
            'province_id' => $province->id,
            'district_id' => $district->id,
            'city' => 'Colombo',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'status' => 'published',
            'is_featured' => '1',
            'features' => [$feature->id],
        ]);

        $response->assertRedirect('/admin/properties');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('properties', [
            'title' => 'Test Property',
            'category' => 'house',
            'purpose' => 'sale',
        ]);
    }

    public function test_admin_can_update_property(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $province = Province::factory()->create(['name' => 'Colombo']);
        $district = District::factory()->create(['province_id' => $province->id, 'name' => 'Colombo District']);

        $property = Property::factory()->create([
            'title' => 'Original Title',
            'province_id' => $province->id,
            'district_id' => $district->id,
            'user_id' => $user->id,
        ]);

        $response = $this->put('/admin/properties/' . $property->id, [
            'title' => 'Updated Title',
            'description' => 'Updated description',
            'category' => 'house',
            'listing_type' => 'sale',
            'price' => '60000000',
            'province_id' => $province->id,
            'district_id' => $district->id,
            'status' => 'published',
        ]);

        $response->assertRedirect('/admin/properties');

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'title' => 'Updated Title',
            'purpose' => 'sale',
        ]);
    }

    public function test_admin_can_delete_property(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $province = Province::factory()->create(['name' => 'Colombo']);
        $district = District::factory()->create(['province_id' => $province->id, 'name' => 'Colombo District']);

        $property = Property::factory()->create([
            'province_id' => $province->id,
            'district_id' => $district->id,
            'user_id' => $user->id,
        ]);

        $response = $this->delete('/admin/properties/' . $property->id);

        $response->assertRedirect('/admin/properties');
        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
    }

    public function test_unauthenticated_user_cannot_access_properties(): void
    {
        $response = $this->get('/admin/properties');

        $response->assertRedirect('/admin/login');
    }
}
