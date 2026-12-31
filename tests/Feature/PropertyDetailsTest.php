<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\PropertyRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_land_submission_discards_irrelevant_fields_and_converts_perches(): void
    {
        Storage::fake('public');
        $this->post('/add-property', [
            'seller_name' => 'Seller', 'seller_email' => 'seller@example.com', 'seller_phone' => '0771234567',
            'property_title' => 'Land for sale', 'category' => 'land', 'purpose' => 'sale',
            'price' => 100000, 'description' => 'Near town', 'city' => 'Kandy',
            'bedrooms' => -5, 'bathrooms' => 2, 'building_size' => 300,
            'land_size' => 10, 'land_size_unit' => 'perches',
            'terms' => 1, 'main_image' => UploadedFile::fake()->image('plot.jpg'),
        ])->assertSessionHasNoErrors()->assertRedirect();
        $listing = PropertyRequest::sole();
        $this->assertSame('2722.50', $listing->land_size);
        $this->assertNull($listing->bedrooms);
        $this->assertNull($listing->bathrooms);
        $this->assertNull($listing->building_size);
    }

    public function test_changing_categories_removes_stale_data_and_validates_visible_fields(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $listing = Property::factory()->create(['category' => 'house', 'land_size' => 950, 'bedrooms' => 3]);
        $path = route('admin.properties.update', $listing);
        $data = $listing->only(['title', 'price', 'description', 'province_id', 'district_id']) + [
            'category' => 'apartment', 'listing_type' => 'sale', 'status' => 'published',
            'land_size' => 950, 'building_size' => 100, 'building_size_unit' => 'sqm',
            'bedrooms' => 2, 'bathrooms' => 1,
        ];
        $this->put($path, $data)->assertSessionHasNoErrors();
        $this->assertNull($listing->refresh()->land_size);
        $this->assertSame('1076.39', $listing->building_size);
        $this->assertSame(2, $listing->bedrooms);
        $data['category'] = 'commercial';
        $data['bathrooms'] = -1;
        $this->put($path, $data)->assertSessionHasErrors('bathrooms');
        $data['bathrooms'] = 2;
        $this->put($path, $data)->assertSessionHasNoErrors();
        $this->assertNull($listing->refresh()->bedrooms);
        $this->assertSame(2, $listing->bathrooms);
    }
}
