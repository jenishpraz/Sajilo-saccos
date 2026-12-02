<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\LoanService;
use App\Models\MembershipApplication;
use App\Models\Notice;
use App\Models\Person;
use App\Models\User;
use App\Services\MediaService;
use App\Support\AdminResources;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin', 'is_active' => true, 'must_change_password' => false]);
    }

    public function test_public_pages_render(): void
    {
        foreach (['home', 'about', 'people.board', 'people.employees', 'people.former-committee', 'people.former-employees',
            'saving.index', 'loans.index', 'calculators', 'gallery.photos', 'gallery.videos', 'events.index', 'calendar',
            'branches', 'downloads', 'notices.index', 'notices.auction', 'contact', 'membership.create', 'sitemap', 'robots'] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_detail_pages_and_404(): void
    {
        $loan = LoanService::first();
        $this->get(route('loans.show', $loan->slug))->assertOk()->assertSee($loan->name_en);
        $this->get(route('notices.show', Notice::first()->slug))->assertOk();
        $this->get('/services/loan-services/does-not-exist')->assertNotFound();
    }

    public function test_home_shows_only_current_active_website_notice_as_popup(): void
    {
        $this->travelTo(now()->setTime(12, 0));
        Notice::query()->update(['is_published' => false]);
        Notice::create([
            'type' => Notice::GENERAL,
            'title_en' => 'General notice stays in the notice section',
            'is_published' => true,
        ]);

        $this->get(route('home'))->assertOk()->assertDontSee('data-notice-popup');

        $notice = Notice::create([
            'type' => Notice::WEBSITE,
            'title_en' => 'Popup schedule test',
            'body_en' => 'Popup schedule description',
            'published_at' => now()->addDay(),
            'is_published' => true,
        ]);
        $this->get(route('home'))->assertDontSee('data-notice-popup');

        $notice->update([
            'published_at' => now()->subDay(),
            'expires_at' => now()->subHour(),
        ]);
        $this->get(route('home'))->assertDontSee('data-notice-popup');

        $notice->update(['expires_at' => null]);
        $this->get(route('home'))->assertOk()
            ->assertSee('data-notice-popup')
            ->assertSee('Popup schedule test')
            ->assertSee('Popup schedule description')
            ->assertDontSee(route('notices.show', $notice->slug));
        $this->get(route('notices.show', $notice->slug))->assertNotFound();
        $this->get(route('sitemap'))->assertDontSee(route('notices.show', $notice->slug), false);
    }

    public function test_home_shows_only_the_latest_published_website_notice(): void
    {
        Notice::create([
            'type' => Notice::WEBSITE,
            'title_en' => 'Older published notice',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
        Notice::create([
            'type' => Notice::WEBSITE,
            'title_en' => 'Latest published notice',
            'body_en' => 'Latest message <script>alert("x")</script>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Latest published notice')
            ->assertDontSee('Older published notice')
            ->assertSee('data-notice-template')
            ->assertSee('व्यवस्थापक')
            ->assertSee('Saving together, growing together')
            ->assertSee('&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>', false);

        $this->get('http://172.0.0.1/')
            ->assertDontSee('>172.0.0.1</p>', false);
    }

    public function test_committee_is_seeded_from_pdf(): void
    {
        $this->assertSame(42, Person::where('group', 'board')->count());
        $this->assertTrue(Person::where('name_ne', 'बालमुकुन्द प्रजापति')->where('designation_ne', 'संचालक समिति अध्यक्ष')->exists());
    }

    public function test_language_switch_persists(): void
    {
        $this->get(route('locale', 'ne'))->assertRedirect();
        $this->get(route('home'))->assertSee('हाम्रो बारेमा');
        $this->get(route('locale', 'en'));
        $this->get(route('home'))->assertSee('About Us');
    }

    public function test_membership_application_is_stored(): void
    {
        $response = $this->post(route('membership.store'), [
            'full_name' => 'Test Member', 'date_of_birth' => '1990-01-01', 'gender' => 'female', 'phone' => '9800000000',
            'permanent_address' => 'Somewhere', 'consent' => '1',
            'document' => UploadedFile::fake()->create('id.pdf', 100, 'application/pdf'),
        ]);
        $response->assertRedirect(route('membership.thanks'));
        $app = MembershipApplication::firstOrFail();
        $this->assertMatchesRegularExpression('/^SB-\d{4}-[A-Z0-9]{6}$/', $app->reference_no);
        $this->assertTrue(File::isFile(MediaService::absolutePath($app->document)));
        $this->followRedirects($response)->assertSee($app->reference_no);
    }

    public function test_membership_validation(): void
    {
        $this->post(route('membership.store'), [])->assertSessionHasErrors(['full_name', 'date_of_birth', 'gender', 'phone', 'permanent_address', 'consent']);
        $this->post(route('membership.store'), ['website' => 'spam'])->assertSessionHasErrors('website');
    }

    public function test_contact_form_is_stored(): void
    {
        $this->post(route('contact.store'), ['name' => 'A B', 'email' => 'a@b.com', 'subject' => 'Hello there', 'message' => 'This is a test message.'])
            ->assertRedirect(route('contact'));
        $this->assertDatabaseHas('contact_messages', ['email' => 'a@b.com']);
    }

    public function test_admin_requires_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.resource.index', 'banners'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.resource.index', 'website_notice'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_and_forced_password_change(): void
    {
        $user = User::factory()->create(['email' => 'boss@example.com', 'password' => 'Secret#12345', 'role' => 'super_admin', 'must_change_password' => true]);
        $this->post(route('admin.login.attempt'), ['email' => 'boss@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post(route('admin.login.attempt'), ['email' => 'boss@example.com', 'password' => 'Secret#12345'])->assertRedirect();
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.password.edit'));
        $this->put(route('admin.password.update'), ['current_password' => 'Secret#12345', 'password' => 'NewSecret#9876', 'password_confirmation' => 'NewSecret#9876'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_every_admin_module_lists_and_opens_create_form(): void
    {
        $this->actingAs($this->admin());
        foreach (array_keys(AdminResources::all()) as $key) {
            $this->get(route('admin.resource.index', $key))->assertOk();
            if ($key !== 'about') {
                $this->get(route('admin.resource.create', $key))->assertOk();
            }
        }
        foreach (['general', 'logo', 'contact', 'footer', 'seo'] as $s) {
            $this->get(route('admin.settings.edit', $s))->assertOk();
        }
        foreach (['admin.applications.index', 'admin.messages.index', 'admin.users.index', 'admin.translations.index', 'admin.password.edit'] as $r) {
            $this->get(route($r))->assertOk();
        }
    }

    public function test_website_notice_editor_shows_nepali_fields_and_the_live_template_preview(): void
    {
        $this->actingAs($this->admin());

        $this->get(route('admin.resource.create', 'website_notice'))
            ->assertOk()
            ->assertSee('Notice title (Nepali)')
            ->assertSee('Notice content (Nepali)')
            ->assertSee('Notice cooperative name (optional)')
            ->assertSee('Notice tagline (optional)')
            ->assertSee('Header label')
            ->assertSee('Footer text (optional)')
            ->assertSee('Notice address (optional)')
            ->assertSee('Notice phone (optional)')
            ->assertSee('Notice email (optional)')
            ->assertSee('Notice website (optional)')
            ->assertSee('Notice logo (optional)')
            ->assertSee('data-notice-editor')
            ->assertSee('data-notice-template')
            ->assertSee('Live notice preview')
            ->assertSee('placeholder="Saving together, growing together"', false)
            ->assertSee('Publish this notice on the website')
            ->assertSee('Save as draft');
    }

    public function test_website_notice_edit_preserves_and_updates_existing_nepali_content(): void
    {
        $this->actingAs($this->admin());
        $notice = Notice::create([
            'type' => Notice::WEBSITE,
            'title_en' => 'Legacy English title',
            'title_ne' => 'पुरानो नेपाली शीर्षक',
            'body_en' => 'Legacy English body',
            'body_ne' => 'पुरानो नेपाली सामग्री',
            'is_published' => false,
        ]);

        $this->get(route('admin.resource.edit', ['website_notice', $notice->id]))
            ->assertOk()
            ->assertSee('value="पुरानो नेपाली शीर्षक"', false)
            ->assertSee('पुरानो नेपाली सामग्री', false);

        $this->put(route('admin.resource.update', ['website_notice', $notice->id]), [
            'title_en' => 'नयाँ नेपाली शीर्षक',
            'body_en' => 'नयाँ नेपाली सामग्री',
            'is_published' => '0',
        ])->assertRedirect(route('admin.resource.index', 'website_notice'));

        $this->assertSame('नयाँ नेपाली शीर्षक', $notice->fresh()->title_ne);
        $this->assertSame('नयाँ नेपाली शीर्षक', $notice->fresh()->title_en);
        $this->assertSame('नयाँ नेपाली सामग्री', $notice->fresh()->body_ne);
        $this->assertSame('नयाँ नेपाली सामग्री', $notice->fresh()->body_en);
    }

    public function test_admin_cannot_publish_a_website_notice_after_its_end_date(): void
    {
        $this->travelTo(now()->setTime(12, 0));
        $this->actingAs($this->admin());
        $notice = Notice::create([
            'type' => Notice::WEBSITE,
            'title_en' => 'Expired website notice',
            'published_at' => now()->subDay(),
            'expires_at' => now()->subHour(),
            'is_published' => false,
        ]);

        $this->put(route('admin.resource.update', ['website_notice', $notice->id]), [
            'title_en' => 'Expired website notice',
            'published_at' => now()->subDay()->format('Y-m-d\TH:i'),
            'expires_at' => now()->subHour()->format('Y-m-d\TH:i'),
            'is_published' => '1',
        ])->assertInvalid(['expires_at' => 'after or equal to']);

        $this->assertFalse($notice->fresh()->is_published);
    }

    public function test_admin_crud_with_image_upload_and_cleanup(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.resource.store', 'banners'), [
            'title_en' => 'Hello', 'title_ne' => 'नमस्ते', 'is_active' => '1', 'sort_order' => 1,
            'image' => UploadedFile::fake()->image('b.jpg', 1200, 600),
        ])->assertRedirect(route('admin.resource.index', 'banners'));

        $banner = Banner::firstOrFail();
        $this->assertTrue(File::isFile(MediaService::absolutePath($banner->image)));
        $this->get(route('home'))->assertSee('Hello');

        $this->put(route('admin.resource.update', ['banners', $banner->id]), ['title_en' => 'Changed', 'is_active' => '1'])->assertRedirect();
        $this->assertSame('Changed', $banner->fresh()->title_en);
        $this->assertTrue(File::isFile(MediaService::absolutePath($banner->image))); // kept when no new upload

        $path = $banner->image;
        $this->post(route('admin.resource.toggle', ['banners', $banner->id]))->assertRedirect();
        $this->assertFalse($banner->fresh()->is_active);

        $this->delete(route('admin.resource.destroy', ['banners', $banner->id]))->assertRedirect();
        $this->assertFalse(File::exists(MediaService::absolutePath($path))); // no orphaned file
    }

    public function test_admin_can_upload_banner_images_larger_than_five_megabytes_in_all_banner_flows(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.resource.store', 'banners'), [
            'title_en' => 'Banner to update',
            'image' => UploadedFile::fake()->image('banner.jpg', 1200, 600),
        ])->assertRedirect(route('admin.resource.index', 'banners'));

        $banner = Banner::where('title_en', 'Banner to update')->firstOrFail();

        $this->put(route('admin.resource.update', ['banners', $banner->id]), [
            'title_en' => 'Large banner',
            'image' => UploadedFile::fake()->image('banner.jpg', 1200, 600)->size(5121),
            'extra_images' => [
                UploadedFile::fake()->image('extra.png', 1200, 600)->size(5121),
            ],
        ])->assertRedirect();

        $this->assertTrue(File::isFile(MediaService::absolutePath($banner->fresh()->image)));
        $extraImagePath = $banner->fresh()->extra_images[0];
        $this->assertTrue(File::isFile(MediaService::absolutePath($extraImagePath)));

        $this->post(route('admin.banners.bulk.store'), [
            'images' => [
                UploadedFile::fake()->image('bulk.webp', 1200, 600)->size(5121),
            ],
        ])->assertRedirect(route('admin.resource.index', 'banners'));

        $bulkBanner = Banner::where('title_en', 'Bulk')->firstOrFail();
        $this->assertTrue(File::isFile(MediaService::absolutePath($bulkBanner->image)));
    }

    public function test_admin_rejects_non_image_banner_uploads(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.resource.store', 'banners'), [
            'title_en' => 'Invalid banner',
            'image' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
        ])->assertInvalid(['image' => 'image']);

        $this->assertDatabaseMissing('banners', ['title_en' => 'Invalid banner']);
    }

    public function test_admin_can_create_update_toggle_and_delete_popup_notice_image(): void
    {
        $this->actingAs($this->admin());

        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSeeInOrder(['Homepage Banners', 'Website Notice', 'About Us, Vision & Mission']);

        $this->post(route('admin.resource.store', 'website_notice'), [
            'title_en' => 'Popup upload test',
            'body_en' => 'Popup upload description',
            'signature_name' => 'परीक्षण व्यवस्थापक',
            'signature_designation' => 'व्यवस्थापक',
            'cooperative_name' => 'सजिलो सूचना सहकारी',
            'cooperative_tagline' => 'समृद्धिको आधार',
            'header_text' => 'विशेष सूचना',
            'footer_text' => 'थप जानकारीका लागि सम्पर्क गर्नुहोस्',
            'contact_address' => 'काठमाडौं, नेपाल',
            'contact_phone' => '9800000000',
            'contact_email' => 'notice@sajilo.example',
            'contact_website' => 'sajilo.example',
            'expires_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'is_published' => '1',
            'image' => UploadedFile::fake()->image('notice.png', 800, 600),
            'notice_logo' => UploadedFile::fake()->image('notice-logo.png', 300, 300),
        ])->assertRedirect(route('admin.resource.index', 'website_notice'));

        $notice = Notice::where('title_en', 'Popup upload test')->firstOrFail();
        $this->assertSame(Notice::WEBSITE, $notice->type);
        $this->assertSame('Popup upload test', $notice->title_ne);
        $this->assertSame('Popup upload description', $notice->body_ne);
        $this->assertSame('परीक्षण व्यवस्थापक', $notice->signature_name);
        $this->assertSame('व्यवस्थापक', $notice->signature_designation);
        $this->assertSame('सजिलो सूचना सहकारी', $notice->cooperative_name);
        $this->assertSame('समृद्धिको आधार', $notice->cooperative_tagline);
        $this->assertSame('विशेष सूचना', $notice->header_text);
        $this->assertSame('थप जानकारीका लागि सम्पर्क गर्नुहोस्', $notice->footer_text);
        $this->assertSame('काठमाडौं, नेपाल', $notice->contact_address);
        $this->assertSame('9800000000', $notice->contact_phone);
        $this->assertSame('notice@sajilo.example', $notice->contact_email);
        $this->assertSame('sajilo.example', $notice->contact_website);
        $this->get(route('admin.dashboard'))->assertSee('Website notice')
            ->assertSee(route('admin.resource.edit', ['website_notice', $notice->id]));
        $originalImage = $notice->image;
        $originalLogo = $notice->notice_logo;
        $this->assertNotEmpty($originalImage);
        $this->assertTrue(File::isFile(MediaService::absolutePath($originalImage)));
        $this->assertNotEmpty($originalLogo);
        $this->assertTrue(File::isFile(MediaService::absolutePath($originalLogo)));
        $this->get(route('admin.resource.index', 'website_notice'))
            ->assertSee('Deactivate')
            ->assertSee('Active');
        $this->get(route('admin.resource.index', 'notices'))->assertDontSee('Popup upload test');
        $this->get(route('home'))
            ->assertSee('Popup upload test')
            ->assertSee($originalImage)
            ->assertSee('data-notice-popup-close')
            ->assertDontSee('data-storage-key')
            ->assertDontSee('localStorage')
            ->assertSee('परीक्षण व्यवस्थापक')
            ->assertSee('व्यवस्थापक')
            ->assertSee('सजिलो सूचना सहकारी')
            ->assertSee('समृद्धिको आधार')
            ->assertSee('विशेष सूचना')
            ->assertSee('थप जानकारीका लागि सम्पर्क गर्नुहोस्')
            ->assertSee('काठमाडौं, नेपाल')
            ->assertSee('9800000000')
            ->assertSee('notice@sajilo.example')
            ->assertSee('sajilo.example')
            ->assertSee($originalLogo);

        $this->put(route('admin.resource.update', ['website_notice', $notice->id]), [
            'title_en' => 'Popup upload test updated',
            'body_en' => 'Updated popup description',
            'signature_name' => 'अपडेट गरिएको हस्ताक्षर',
            'signature_designation' => 'प्रबन्धक',
            'cooperative_name' => 'सजिलो अपडेट सहकारी',
            'cooperative_tagline' => 'नयाँ नारा',
            'header_text' => 'अद्यावधिक सूचना',
            'footer_text' => 'नयाँ फुटर सन्देश',
            'contact_address' => 'ललितपुर, नेपाल',
            'contact_phone' => '9811111111',
            'contact_email' => 'updated@sajilo.example',
            'contact_website' => 'updated.sajilo.example',
            'expires_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'is_published' => '1',
            'image' => UploadedFile::fake()->image('replacement.png', 900, 600),
        ])->assertRedirect(route('admin.resource.index', 'website_notice'));

        $this->assertSame('Popup upload test updated', $notice->fresh()->title_ne);
        $this->assertSame('Updated popup description', $notice->fresh()->body_ne);
        $this->assertSame('अपडेट गरिएको हस्ताक्षर', $notice->fresh()->signature_name);
        $this->assertSame('प्रबन्धक', $notice->fresh()->signature_designation);
        $this->assertSame('सजिलो अपडेट सहकारी', $notice->fresh()->cooperative_name);
        $this->assertSame('updated@sajilo.example', $notice->fresh()->contact_email);
        $replacementImage = $notice->fresh()->image;
        $this->assertNotSame($originalImage, $replacementImage);
        $this->assertFalse(File::exists(MediaService::absolutePath($originalImage)));
        $this->assertTrue(File::isFile(MediaService::absolutePath($replacementImage)));

        $this->post(route('admin.resource.toggle', ['website_notice', $notice->id]))->assertRedirect();
        $this->assertFalse($notice->fresh()->is_published);
        $this->get(route('admin.resource.index', 'website_notice'))->assertSee('Activate');
        $this->get(route('home'))->assertDontSee('data-notice-popup');

        $this->post(route('admin.resource.toggle', ['website_notice', $notice->id]))->assertRedirect();
        $this->assertTrue($notice->fresh()->is_published);
        $this->get(route('home'))->assertSee('Popup upload test');

        $this->delete(route('admin.resource.destroy', ['website_notice', $notice->id]))->assertRedirect();
        $this->assertFalse(File::exists(MediaService::absolutePath($replacementImage)));
        $this->assertFalse(File::exists(MediaService::absolutePath($originalLogo)));
    }

    public function test_notice_with_pdf_and_publish_rules(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.resource.store', 'notices'), [
            'title_en' => 'Auction test', 'is_published' => '1', 'published_at' => now()->subDay()->format('Y-m-d\TH:i'),
            'attachment' => UploadedFile::fake()->create('n.pdf', 50, 'application/pdf'),
        ])->assertRedirect();
        $notice = Notice::where('title_en', 'Auction test')->firstOrFail();
        $this->assertSame('general', $notice->type);
        $this->get(route('notices.show', $notice->slug))->assertOk();

        $notice->update(['is_published' => false]);
        $this->get(route('notices.show', $notice->slug))->assertNotFound();
    }

    public function test_editor_cannot_manage_users(): void
    {
        $editor = User::factory()->create(['role' => 'editor', 'is_active' => true, 'must_change_password' => false]);
        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_dangerous_uploads_are_rejected(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.resource.store', 'banners'), [
            'title_en' => 'x', 'image' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('image');
    }
}
