<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Province;
use App\Models\District;
use App\Models\City;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLocationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_locations_index_is_accessible(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $response = $this->get('/admin/locations');

        $response->assertStatus(200);
        $response->assertViewIs('admin.locations.index');
    }

    public function test_admin_can_store_province(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $response = $this->post('/admin/locations/provinces', [
            'name' => 'Western Province',
        ]);

        $response->assertRedirect('/admin/locations');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('provinces', [
            'name' => 'Western Province',
        ]);
    }

    public function test_admin_can_store_district(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $province = Province::factory()->create([
            'name' => 'Western Province',
            'code' => 'WP',
        ]);

        $response = $this->post('/admin/locations/districts', [
            'province_id' => $province->id,
            'name' => 'Colombo',
        ]);

        $response->assertRedirect('/admin/locations');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('districts', [
            'name' => 'Colombo',
            'province_id' => $province->id,
        ]);
    }

    public function test_admin_can_store_city(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $province = Province::factory()->create([
            'name' => 'Western Province',
            'code' => 'WP',
        ]);
        $district = District::factory()->create(['province_id' => $province->id, 'name' => 'Colombo']);

        $response = $this->post('/admin/locations/cities', [
            'district_id' => $district->id,
            'name' => 'Colombo City',
        ]);

        $response->assertRedirect('/admin/locations');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('cities', [
            'name' => 'Colombo City',
            'district_id' => $district->id,
        ]);
    }

    public function test_admin_can_delete_province(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $province = Province::factory()->create([
            'name' => 'Western Province',
            'code' => 'WP',
        ]);

        $response = $this->delete('/admin/locations/provinces/' . $province->id);

        $response->assertRedirect('/admin/locations');
        $this->assertDatabaseMissing('provinces', ['id' => $province->id]);
    }

    public function test_unauthenticated_user_cannot_access_locations(): void
    {
        $response = $this->get('/admin/locations');

        $response->assertRedirect('/admin/login');
    }
}
