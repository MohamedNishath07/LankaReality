<?php

namespace Tests\Feature\Admin;

use App\Models\District;
use App\Models\PropertyRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyRequestEditorTest extends TestCase
{
    use RefreshDatabase;

    public function test_request_editor_displays_and_saves_the_listing_fields(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $district = District::factory()->create();
        $listing = PropertyRequest::factory()->create([
            'province_id' => $district->province_id,
            'district_id' => $district->id,
        ]);
        $path = route('admin.property-requests.update', $listing);
        $this->get($path.'/edit')->assertOk()->assertSee($listing->property_title)->assertSee($district->name);
        $data = $listing->only(['seller_name', 'seller_email', 'seller_phone', 'category', 'price', 'description', 'province_id', 'district_id']);
        $data['property_title'] = 'Garden house';
        $data['purpose'] = 'rent';
        $this->put($path, $data)->assertSessionHasNoErrors()->assertRedirect($path);
        $this->assertSame('rent', $listing->refresh()->purpose);
        $this->get($path)->assertOk()->assertSee('Garden house');
        $this->get('/admin/property-requests')->assertOk()->assertSee('Garden house')->assertSee('data-label="Actions"', false);
        $data['district_id'] = District::factory()->create()->id;
        $this->put($path, $data)->assertSessionHasErrors('district_id');
    }
}
