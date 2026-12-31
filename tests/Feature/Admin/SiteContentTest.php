<?php

namespace Tests\Feature\Admin;

use App\Models\HomepageSection;
use App\Models\Inquiry;
use App\Models\User;
use App\Models\WebsiteSetting;
use Database\Seeders\HomepageSectionSeeder;
use Database\Seeders\WebsiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteContentTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_homepage_fields_visibility_and_order(): void
    {
        Storage::fake('public');
        $this->seed(HomepageSectionSeeder::class);
        $this->actingAs($this->admin())->get('/admin/homepage')->assertOk()->assertSee('Image caption');
        $ids = HomepageSection::pluck('id', 'name');
        $this->put('/admin/homepage', [
            'sections' => [
                $ids['hero'] => ['title' => 'Hero test', 'description' => 'Hero introduction', 'is_visible' => 1, 'sort_order' => 7],
                $ids['search'] => ['title' => 'Search test', 'is_visible' => 1, 'sort_order' => 1],
                $ids['latest'] => ['title' => 'Hidden latest'],
            ],
            'section_image_'.$ids['hero'] => UploadedFile::fake()->image('building.png'),
            'hero_caption' => 'Hill country',
            'hero_search_url' => '/properties?type=house',
            'hero_search_label' => 'Find houses',
            'featured_count' => 4,
            'why_1_title' => 'Local service',
            'cta_label' => 'Send listing',
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->get('/')->assertOk()->assertSeeInOrder(['Search test', 'Hero test', 'Hero introduction', 'Find houses', 'Hill country'])
            ->assertSee('Local service')->assertSee('Send listing')->assertDontSee('Hidden latest');
        $this->put('/admin/homepage', ['featured_count' => 0, 'hero_search_url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors(['featured_count', 'hero_search_url']);
        $this->assertEquals(4, WebsiteSetting::get('featured_count'));
    }

    public function test_homepage_hero_image_upload_limit_is_5mb(): void
    {
        $disk = Storage::fake('public');
        $this->seed(HomepageSectionSeeder::class);
        $this->actingAs($this->admin());
        $hero = HomepageSection::where('name', 'hero')->firstOrFail();
        $field = 'section_image_'.$hero->id;
        $sections = ['sections' => [$hero->id => ['title' => $hero->title]]];

        $this->put('/admin/homepage', $sections + [
            $field => UploadedFile::fake()->image('five-mb-hero.png')->size(5120),
        ])->assertSessionHasNoErrors();
        $disk->assertExists($hero->fresh()->image_path);

        $this->put('/admin/homepage', $sections + [
            $field => UploadedFile::fake()->image('over-five-mb-hero.png')->size(5121),
        ])->assertSessionHasErrors($field);
    }

    public function test_website_branding_links_seo_and_slide_order(): void
    {
        $disk = Storage::fake('public');
        $this->seed(WebsiteSettingSeeder::class);
        $this->actingAs($this->admin())->get('/admin/settings')->assertOk()->assertSee('Website logo');
        $this->put('/admin/settings', [
            'website_name' => 'Hill Homes',
            'logo' => UploadedFile::fake()->image('brand.png'),
            'favicon' => UploadedFile::fake()->image('icon.png'),
            'navigation_1_label' => 'Start here',
            'navigation_1_url' => '/start',
            'quick_links_2_label' => 'Our homes',
            'quick_links_2_url' => 'https://example.org/homes',
            'seo_title' => 'New title',
            'seo_description' => 'New description',
            'offers_heading' => 'Offers test',
            'offers_subheading' => 'Offers intro',
            'slides' => ['enabled' => 1, 'seconds' => 4, 'add' => [
                UploadedFile::fake()->image('one.jpg'), UploadedFile::fake()->image('two.jpg'),
            ]],
        ])->assertSessionHasNoErrors();
        $slides = WebsiteSetting::slideshow();
        $images = $slides['images'];
        [$first, $second] = array_values($images);
        $this->put('/admin/settings', ['slides' => [
            'enabled' => 1, 'seconds' => 4, 'order' => array_reverse(array_keys($images)),
        ]])->assertSessionHasNoErrors();
        $this->get('/')->assertOk()->assertSee('Hill Homes New title')->assertSee('New description')
            ->assertSee('Start here')->assertSee('href="/start"', false)->assertSee('Our homes')
            ->assertSeeInOrder(['Offers test', 'Offers intro', $second, $first])
            ->assertSee(WebsiteSetting::get('logo'))->assertSee(WebsiteSetting::get('favicon'));
        $this->get('/admin/settings')->assertOk()->assertSee('Move down');
        $logo = WebsiteSetting::get('logo');
        $disk->assertExists($logo);
        $this->put('/admin/settings', ['remove_logo' => 1])->assertSessionHasNoErrors();
        $disk->assertMissing($logo);
    }

    public function test_page_editor_and_public_pages(): void
    {
        Storage::fake('public');
        $this->get('/admin/pages')->assertRedirect();
        $this->actingAs($this->admin())->get('/admin/pages')->assertOk()->assertSee('About image');
        WebsiteSetting::set('website_name', 'Island Realty');
        $this->put('/admin/pages', [
            'about_heading' => 'Welcome to {site}',
            'about_image' => UploadedFile::fake()->image('office.jpg'),
            'about_body' => 'Our history',
            'contact_intro' => 'Talk to our agents',
        ])->assertSessionHasNoErrors()->assertRedirect('/admin/pages');
        $this->get('/about')->assertOk()->assertSee('Welcome to Island Realty')->assertSee('Our history')
            ->assertSee(WebsiteSetting::get('about_image'));
        $this->get('/contact')->assertOk()->assertSee('Talk to our agents');
    }

    public function test_complete_editor_forms_round_trip_without_losing_existing_content(): void
    {
        $this->seed([WebsiteSettingSeeder::class, HomepageSectionSeeder::class]);
        $this->actingAs($this->admin());
        $before = WebsiteSetting::allSettings();
        foreach (['homepage', 'settings', 'pages'] as $editor) {
            $path = '/admin/'.$editor;
            $html = $this->get($path)->assertOk()->getContent();
            $document = new \DOMDocument;
            @$document->loadHTML($html);
            $xpath = new \DOMXPath($document);
            $pairs = [];
            foreach ($xpath->query('//form[@enctype="multipart/form-data"]//*[self::input or self::textarea][@name]') as $input) {
                $type = $input->getAttribute('type');
                if ($type === 'file' || ($type === 'checkbox' && ! $input->hasAttribute('checked'))) {
                    continue;
                }
                $value = $input->nodeName === 'textarea' ? $input->textContent : $input->getAttribute('value');
                $pairs[] = urlencode($input->getAttribute('name')).'='.urlencode($value);
            }
            $this->assertGreaterThan(6, count($pairs));
            parse_str(implode('&', $pairs), $post);
            $this->put($path, $post)->assertSessionHasNoErrors()->assertRedirect($path);
        }
        $this->assertEquals($before, WebsiteSetting::allSettings());
        $this->assertSame(9, HomepageSection::visible()->count());
    }

    public function test_contact_message_reaches_the_inbox(): void
    {
        $user = $this->admin();
        $this->post('/contact', ['email' => 'bad'])->assertSessionHasErrors(['email', 'message', 'name']);
        $this->post('/contact', [
            'name' => 'Guest test', 'email' => 'guest@example.org',
            'subject' => 'Office hours', 'message' => 'Are you open on Saturday?',
        ])->assertRedirect('/contact')->assertSessionHas('success');
        $inquiry = Inquiry::sole();
        $this->assertNull($inquiry->property_id);
        $this->assertFalse($inquiry->is_read);
        $this->assertCount(1, $user->notifications);
        $this->actingAs($user)->get('/admin/inquiries?status=unread')->assertOk()->assertSee('Guest test')->assertSee('Office hours');
        $this->get('/admin/inquiries/'.$inquiry->id)->assertOk()->assertSee('Mark unread')->assertSee('mailto:guest@example.org');
        $this->assertTrue($inquiry->refresh()->is_read);
        $this->get('/admin/inquiries?status=read')->assertOk()->assertSee('Guest test');
        $this->patch('/admin/inquiries/'.$inquiry->id.'/unread')->assertRedirect('/admin/inquiries');
        $this->assertFalse($inquiry->refresh()->is_read);
    }
}
