<?php

namespace Tests\Feature;

use App\Mail\GuideLink;
use App\Mail\NewLead;
use App\Models\ContactSubmission;
use App\Models\Lead;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Setting;
use App\Support\HtmlSanitizer;
use App\Support\HubSpotForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Categories, article images and CTAs, guide downloads, newsletter, HubSpot, Tag Manager and cookies. */
class BlogAndHubSpotTest extends TestCase
{
    use RefreshDatabase;

    private const ID = '0a1b2c3d-1111-2222-3333-444455556666';
    private const NEW_EMBED = '<script src="https://js-eu1.hsforms.net/forms/embed/12345678.js" defer></script>
        <div class="hs-form-frame" data-region="eu1" data-form-id="'.self::ID.'" data-portal-id="12345678"></div>';
    private const OLD_EMBED = '<script charset="utf-8" src="//js.hsforms.net/forms/embed/v2.js"></script>
        <script>hbspt.forms.create({ portalId: "12345678", formId: "'.self::ID.'", region: "na1" });</script>';

    private function asAdmin(): static
    {
        return $this->withSession(['admin_logged_in' => true, 'admin_email' => 'admin@example.com']);
    }

    private function guide(array $data = []): Post
    {
        Storage::fake('public');
        Storage::disk('public')->put('posts/files/buying.pdf', '%PDF-1.4 test');

        return Post::create($data + ['type' => 'guide', 'title' => 'Buying Guide', 'slug' => 'buying-guide', 'file_path' => 'posts/files/buying.pdf', 'is_published' => true, 'is_gated' => true]);
    }

    public function test_categories_are_managed_and_filter_the_topics_pages(): void
    {
        $this->get('/resources/topics')->assertNotFound(); // nothing published yet
        $this->asAdmin()->post('/admin/categories', ['name' => 'Equipment Advice', 'meta_title' => 'Own title'])->assertSessionHasNoErrors();
        $this->post('/admin/categories', ['name' => 'Equipment advice'])->assertSessionHasErrorsIn('category', 'slug');
        $category = PostCategory::sole();
        $this->assertSame('equipment-advice', $category->slug);

        $this->post('/admin/posts', ['type' => 'article', 'title' => 'Load planning', 'is_published' => '1', 'post_category_id' => $category->id])->assertSessionHasNoErrors();
        $this->post('/admin/posts', ['type' => 'article', 'title' => 'Other article', 'is_published' => '1'])->assertSessionHasNoErrors();

        $this->get('/resources/topics/equipment-advice')->assertOk()->assertSee('<title>Own title</title>', false)->assertSee('Load planning')->assertDontSee('Other article');
        $this->get('/resources/topics')->assertOk()->assertSee('Load planning')->assertSee('Other article');
        $this->get('/resources')->assertSee('/resources/topics/equipment-advice');
        $this->get('/resources/load-planning')->assertSee('Equipment Advice');
        $this->assertContains('/resources/topics/equipment-advice', $this->sitemapPaths());

        $this->put("/admin/categories/{$category->id}", ['name' => 'Advice', 'slug' => 'advice'])->assertSessionHasNoErrors();
        $this->get('/resources/topics/advice')->assertOk();
        $this->delete("/admin/categories/{$category->id}");
        $this->assertNull(Post::where('slug', 'load-planning')->sole()->post_category_id);
        $this->get('/resources/topics/advice')->assertNotFound();
        $this->post('/admin/posts', ['type' => 'article', 'title' => 'T', 'slug' => 'topics'])->assertSessionHasErrors('slug');
    }

    public function test_pictures_in_the_text_keep_their_description(): void
    {
        Storage::fake('public');
        $this->asAdmin()->post('/admin/posts/images', ['image' => UploadedFile::fake()->create('a.php', 5, 'text/x-php')])->assertSessionHasErrors('image');
        $url = $this->post('/admin/posts/images', ['image' => UploadedFile::fake()->create('a.png', 5, 'image/png')])->assertOk()->json('url');
        Storage::disk('public')->assertExists(substr($url, strlen('/storage/')));

        $trix = '<div>Before<figure data-trix-attachment="{}" data-trix-attributes="'.e('{"caption":"A \"big\" washer"}').'" class="attachment"><img src="'.$url.'" onerror="x()"><figcaption>A big washer</figcaption></figure>After</div>';
        $clean = HtmlSanitizer::clean($trix);
        $this->assertSame('<p>Before<img src="'.$url.'" alt=\'A "big" washer\' loading="lazy">After</p>', str_replace('&quot;', '"', preg_replace('/alt="(.*)" loading/', "alt='$1' loading", $clean)));
        $this->assertSame('<p>Text.</p><p><img src="/a.webp" alt="" loading="lazy"></p>', HtmlSanitizer::clean('<div>Text.<br><br><br></div><div><br><figure><img src="/a.webp"></figure></div>'));
        // Quotes and symbols in the description survive opening and saving again.
        foreach (['Engineer "planning" a laundry', "The engineer's plan", 'Load > 10 kg & "more" than it\'s rated'] as $alt) {
            $saved = HtmlSanitizer::clean('<div><figure data-trix-attributes="'.e(json_encode(['caption' => $alt])).'"><img src="/a.webp"></figure></div>');
            $this->assertSame($saved, HtmlSanitizer::clean(HtmlSanitizer::forEditor($saved)));
            $this->assertStringContainsString(e(json_encode($alt, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)), HtmlSanitizer::forEditor($saved));
        }
        // Opening and saving again changes nothing.
        $this->assertSame($clean, HtmlSanitizer::clean(HtmlSanitizer::forEditor($clean)));
    }

    public function test_each_article_can_have_its_own_call_to_action(): void
    {
        $data = ['type' => 'article', 'title' => 'With CTA', 'is_published' => '1', 'body' => '<p>Text</p>'];
        $this->asAdmin()->post('/admin/posts', $data + ['cta_heading' => 'Heading only'])->assertSessionHasErrors(['cta_label']);
        $this->post('/admin/posts', $data + ['cta_label' => 'Go', 'cta_url' => 'javascript:alert(1)'])->assertSessionHasErrors('cta_url');
        $this->post('/admin/posts', $data + ['cta_heading' => 'New laundry room?', 'cta_label' => 'Book a visit', 'cta_url' => '/request-assessment'])->assertSessionHasNoErrors();
        $this->get('/resources/with-cta')->assertSee('New laundry room?')->assertSee('Book a visit')->assertSee('data-ga-cta="post_cta_with-cta"', false);
    }

    public function test_a_guide_can_ask_for_details_and_records_which_one_was_requested(): void
    {
        Mail::fake();
        $guide = $this->guide();

        foreach (['/resources', '/resources/buying-guide'] as $page) { // the file address is not given away
            $this->get($page)->assertOk()->assertDontSee('posts/files/buying.pdf')->assertSee('#download', false);
        }
        $this->get('/resources/buying-guide/download')->assertForbidden();

        $form = ['name' => 'Ann', 'email' => 'ann@example.com', 'gdpr_consent' => '1', 'utm_campaign' => 'spring', 'page_source' => '/resources/buying-guide'];
        $this->post('/resources/buying-guide/download', ['gdpr_consent' => ''] + $form)->assertSessionHasErrorsIn('download', 'gdpr_consent');
        $this->post('/resources/buying-guide/download', ['website' => 'spam'] + $form)->assertSessionMissing('lead');
        $this->assertSame(0, Lead::count());

        $this->post('/resources/buying-guide/download', $form)->assertRedirect($guide->url.'#download');
        $lead = Lead::sole();
        $this->assertSame(['download', 'Buying Guide', 'buying-guide', 'spring', false], [$lead->type, $lead->resource_title, $lead->resource_slug, $lead->utm_campaign, $lead->marketing_consent]);
        $this->assertSame('Buying Guide', session('lead.resource'));
        Mail::assertSent(NewLead::class, 1);
        Mail::assertSent(GuideLink::class, fn ($mail) => $mail->hasTo('ann@example.com') && str_contains($mail->render(), '/resources/buying-guide/download'));

        $link = session('download_done');
        $this->get('/resources/buying-guide')->assertSee('Your guide is ready');
        $this->get($link)->assertOk()->assertDownload('buying-guide.pdf');
        $this->get($link.'x')->assertForbidden();
        $this->travel(31)->days();
        $this->get($link)->assertForbidden();
    }

    public function test_a_guide_without_the_option_downloads_directly_as_before(): void
    {
        $this->guide(['is_gated' => false]);
        $this->get('/resources/buying-guide')->assertSee('posts/files/buying.pdf')->assertDontSee('id="download"', false);
        $this->post('/resources/buying-guide/download', ['name' => 'A', 'email' => 'a@example.com', 'gdpr_consent' => '1'])->assertNotFound();
    }

    public function test_newsletter_needs_marketing_consent_and_keeps_one_row_per_email(): void
    {
        Mail::fake();
        $this->get('/resources')->assertSee('id="newsletter"', false);
        $data = ['email' => 'Ann@Example.com', 'gdpr_consent' => '1', 'marketing_consent' => '1'];

        $this->post('/newsletter', ['marketing_consent' => ''] + $data)->assertSessionHasErrorsIn('newsletter', 'marketing_consent');
        $this->post('/newsletter', $data)->assertSessionHasNoErrors();
        $this->post('/newsletter', $data)->assertSessionHasNoErrors();
        $lead = Lead::sole();
        $this->assertSame(['ann@example.com', Lead::MARKETING_TEXT, null], [$lead->email, $lead->consent_text, $lead->resource_title]);
        Mail::assertSent(NewLead::class, 1);
        $this->get('/resources')->assertSee('Thank you for signing up.');
    }

    public function test_leads_are_exported_safely(): void
    {
        Lead::create(['type' => 'download', 'email' => 'a@example.com', 'name' => '=HYPERLINK("x")', 'resource_title' => 'Guía']);
        Lead::create(['type' => 'newsletter', 'email' => 'b@example.com', 'marketing_consent' => true]);
        $this->asAdmin()->get('/admin/leads')->assertOk()->assertSee('a@example.com');

        $csv = $this->get('/admin/leads/export?type=download')->assertOk()->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringContainsString('Guía', $csv);
        $this->assertStringNotContainsString('b@example.com', $csv);
    }

    public function test_marketing_consent_of_enquiries_is_shown_in_the_admin(): void
    {
        $sub = ContactSubmission::create(['name' => 'Ann', 'company' => 'Hotel', 'email' => 'a@example.com', 'phone' => '1', 'location' => 'Dublin', 'sector' => 'other', 'request_type' => 'other', 'urgency' => 'planning', 'gdpr_consent' => true, 'marketing_consent' => true]);
        $this->asAdmin()->get("/admin/submissions/{$sub->id}")->assertSee('Yes, agreed');
    }

    public function test_hubspot_embed_codes_are_read_and_nothing_else_is(): void
    {
        $this->assertSame('eu1/12345678/'.self::ID.'/new', (string) HubSpotForm::parse(self::NEW_EMBED));
        $this->assertSame('na1/12345678/'.self::ID.'/v2', (string) HubSpotForm::parse(self::OLD_EMBED));
        $this->assertSame('https://js-eu1.hsforms.net/forms/embed/12345678.js', HubSpotForm::parse(self::NEW_EMBED)->scriptUrl());
        $this->assertSame('https://js.hsforms.net/forms/embed/v2.js', HubSpotForm::parse(self::OLD_EMBED)->scriptUrl());
        foreach ([null, '', '<script>alert(1)</script>', 'portalId: "1"', self::ID] as $bad) {
            $this->assertNull(HubSpotForm::parse($bad));
        }
    }

    public function test_hubspot_forms_replace_the_own_forms(): void
    {
        $guide = $this->guide();
        $this->asAdmin()->put('/admin/integrations', ['hubspot_newsletter_form' => '<iframe src="https://evil.example"></iframe>'])->assertSessionHasErrors('hubspot_newsletter_form');
        $this->put('/admin/integrations', ['hubspot_newsletter_form' => self::NEW_EMBED, 'hubspot_download_form' => self::OLD_EMBED])->assertSessionHasNoErrors();

        $this->get('/resources')->assertSee('data-hubspot-form', false)->assertDontSee('action="'.route('leads.newsletter').'"', false);
        $dom = $this->dom($this->get('/resources/buying-guide')->assertOk()->getContent());
        $config = json_decode($dom->evaluate('string(//*[@data-hubspot-form]/@data-hubspot-form)'), true);
        $this->assertSame(['v2', 'Buying Guide', 'resource_requested'], [$config['kind'], $config['resource'], $config['resourceField']]);
        $this->get($dom->evaluate('string(//*[@data-hs-done]/a/@href)'))->assertOk()->assertDownload();

        // A form of its own wins over the default one, and also works on an article without a file.
        $this->put("/admin/posts/{$guide->id}", ['type' => 'article', 'title' => 'A', 'slug' => 'buying-guide', 'is_published' => '1', 'remove_file' => '1', 'hubspot_form' => self::NEW_EMBED])->assertSessionHasNoErrors();
        $this->get('/resources/buying-guide')->assertSee('id="page-form"', false)->assertSee('js-eu1.hsforms.net');
    }

    public function test_tracking_is_off_until_set_and_then_asks_for_marketing_consent(): void
    {
        config(['services.google_analytics.measurement_id' => 'G-TEST']);
        $this->get('/')->assertDontSee('hs-scripts')->assertDontSee('gtm.js')->assertDontSee('ilsConsent')->assertDontSee('data-cookie-settings', false)->assertSee('data-consent="accept"', false);

        $this->asAdmin()->put('/admin/integrations', ['hubspot_tracking' => '1'])->assertSessionHasErrors('hubspot_portal_id');
        $this->put('/admin/integrations', ['gtm_container_id' => 'GTM-X"><script>'])->assertSessionHasErrors('gtm_container_id');
        $this->put('/admin/integrations', ['hubspot_tracking' => '1', 'hubspot_portal_id' => '12345678', 'hubspot_region' => 'eu1', 'gtm_container_id' => 'GTM-ABC1234'])->assertSessionHasNoErrors();

        $html = $this->get('/')->assertSee('data-choice="marketing"', false)->assertSee('data-cookie-settings', false)->getContent();
        $this->assertStringContainsString('js-eu1.hs-scripts.com', $html);
        $this->assertStringNotContainsString('<script src="https://js-eu1', $html); // only added by script, after consent
        $this->get('/privacy-policy')->assertSee('HubSpot');

        $this->put('/admin/integrations', ['hubspot_portal_id' => '12345678'])->assertSessionHasNoErrors();
        $this->assertFalse(Setting::usesMarketingCookies());
    }

    public function test_public_pages_work_before_the_migration_runs(): void
    {
        foreach (['settings', 'leads', 'post_categories', 'posts'] as $table) {
            Schema::drop($table);
        }
        foreach (['/', '/resources', '/privacy-policy', '/sitemap.xml'] as $path) {
            $this->get($path)->assertOk();
        }
    }
}
