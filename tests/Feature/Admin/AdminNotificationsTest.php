<?php

namespace Tests\Feature\Admin;

use App\Models\Property;
use App\Models\District;
use App\Models\Inquiry;
use App\Models\Province;
use App\Models\User;
use App\Support\AdminNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_notifications_and_unread_count(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        AdminNotifier::notifyAdmins(
            'inquiry',
            'New customer inquiry',
            'A customer sent an inquiry.',
            route('admin.dashboard')
        );

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('admin-notifications-toggle')
            ->assertSee('1 unread')
            ->assertSee('A customer sent an inquiry.');
    }

    public function test_dashboard_activity_chart_uses_the_selected_period_and_activity_counts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $property = Property::factory()->create(['created_at' => now()->subDays(2)]);
        Inquiry::factory()->create([
            'property_id' => $property->id,
            'created_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['period' => 7]))
            ->assertOk()
            ->assertViewHas('period', 7)
            ->assertViewHas('chartData', function ($chartData) {
                return $chartData->count() === 7
                    && $chartData->sum('properties') === 1
                    && $chartData->sum('inquiries') === 1;
            })
            ->assertViewHas('chartHasActivity', true);
    }

    public function test_opening_a_notification_marks_only_the_current_admins_notification_as_read(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $anotherAdmin = User::factory()->create(['role' => 'admin']);
        AdminNotifier::notifyAdmins(
            'property_change',
            'Property updated',
            'Property details were updated.',
            route('admin.dashboard')
        );

        $notification = $admin->notifications()->firstOrFail();
        $otherNotification = $anotherAdmin->notifications()->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.notifications.open', $notification->id))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertNotNull($admin->notifications()->findOrFail($notification->id)->read_at);
        $this->assertNull($anotherAdmin->notifications()->findOrFail($otherNotification->id)->read_at);
    }

    public function test_new_inquiry_notifies_admins(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $property = Property::factory()->create();

        $this->post(route('inquiries.store', $property), [
            'customer_name' => 'Taylor Buyer',
            'customer_email' => 'buyer@example.com',
            'customer_phone' => '0771234567',
            'message' => 'I would like to know more about this property.',
        ])->assertRedirect();

        $notification = $admin->unreadNotifications()->firstOrFail();
        $this->assertSame('inquiry', $notification->data['event']);
        $this->assertSame('New customer inquiry', $notification->data['title']);
    }

    public function test_new_property_submission_notifies_admins(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post(route('property-requests.store'), [
            'seller_name' => 'Jordan Seller',
            'seller_email' => 'seller@example.com',
            'seller_phone' => '0771234567',
            'property_title' => 'House for sale',
            'category' => 'house',
            'purpose' => 'sale',
            'price' => 25000000,
            'description' => 'A family home in a quiet neighborhood.',
            'city' => 'Colombo',
            'terms' => '1',
            'main_image' => UploadedFile::fake()->image('house.jpg'),
        ])->assertRedirect(route('home'));

        $notification = $admin->unreadNotifications()->firstOrFail();
        $this->assertSame('property_request', $notification->data['event']);
        $this->assertSame('New property submission', $notification->data['title']);
    }

    public function test_property_status_changes_notify_admins(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $property = Property::factory()->create(['user_id' => $admin->id]);

        $this->actingAs($admin)
            ->post(route('admin.properties.mark-sold', $property))
            ->assertRedirect();

        $notification = $admin->unreadNotifications()->firstOrFail();
        $this->assertSame('property_change', $notification->data['event']);
        $this->assertSame('Property status changed', $notification->data['title']);
    }

    public function test_admin_property_creation_and_edits_create_notifications(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $province = Province::factory()->create();
        $district = District::factory()->create(['province_id' => $province->id]);
        $propertyData = [
            'title' => 'New admin listing',
            'description' => 'A property listing created by the admin.',
            'category' => 'house',
            'listing_type' => 'sale',
            'price' => 18000000,
            'province_id' => $province->id,
            'district_id' => $district->id,
            'city' => 'Colombo',
            'status' => 'published',
        ];

        $this->actingAs($admin)
            ->post(route('admin.properties.store'), $propertyData)
            ->assertRedirect(route('admin.properties.index'));

        $property = Property::where('title', 'New admin listing')->firstOrFail();
        $updateData = array_merge($propertyData, ['title' => 'Updated admin listing']);
        $this->put(route('admin.properties.update', $property), $updateData)
            ->assertRedirect(route('admin.properties.index'));

        $this->assertSame(2, $admin->notifications()->count());
        $this->assertEqualsCanonicalizing(
            ['Property created', 'Property updated'],
            $admin->notifications()->get()->map(fn ($notification) => $notification->data['title'])->all()
        );
    }
}
