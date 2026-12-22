<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Post;
use App\Support\EquipmentCards;
use Database\Seeders\EquipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Every public page opens, with its title, one H1 and no broken internal link or image. */
class PagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EquipmentSeeder::class);
    }

    public function test_every_page_in_the_sitemap_is_healthy(): void
    {
        $paths = $this->sitemapPaths();
        $this->assertGreaterThan(100, count($paths));

        $problems = [];
        $links = [];
        foreach ($paths as $path) {
            $response = $this->get($path);
            if ($response->status() !== 200) {
                $problems[] = "$path returned {$response->status()}";
                continue;
            }
            $dom = $this->dom($response->getContent());

            if (trim($dom->evaluate('string(//title)')) === '' || $dom->evaluate('string(//meta[@name="description"]/@content)') === '') {
                $problems[] = "$path has no title or description";
            }
            if (($count = $dom->query('//h1')->length) !== 1) {
                $problems[] = "$path has $count H1s";
            }
            foreach ($dom->query('//img/@src') as $src) {
                $file = rawurldecode((string) parse_url($src->value, PHP_URL_PATH));
                if (str_starts_with($file, '/') && ! str_starts_with($file, '/storage/') && ! is_file(public_path($file))) {
                    $problems[] = "$path: missing image $file";
                }
            }
            foreach ($dom->query('//a/@href') as $href) {
                $url = parse_url($href->value);
                $host = $url['host'] ?? null;
                if (isset($url['path']) && in_array($host, [null, 'localhost'], true) && ! in_array($url['scheme'] ?? 'http', ['tel', 'mailto'], true)) {
                    $links[$url['path']] ??= $path;
                }
            }
            foreach ($dom->query('//a[starts-with(@href, "#") and string-length(@href) > 1]/@href') as $anchor) {
                $id = substr($anchor->value, 1);
                if ($dom->query("//*[@id='$id']")->length === 0) {
                    $problems[] = "$path: link to missing anchor #$id";
                }
            }
        }

        foreach (array_diff_key($links, array_flip($paths)) as $link => $from) {
            if (! is_file(public_path(rawurldecode($link))) && $this->get($link)->status() >= 400) {
                $problems[] = "$from: broken link $link";
            }
        }

        $this->assertSame([], array_values(array_unique($problems)));
    }

    public function test_approved_titles_and_descriptions_are_used(): void
    {
        foreach (config('seo.pages') as $path => $seo) {
            $response = $this->get($path);
            if ($response->status() !== 200) {
                continue; // product without a record in this database
            }
            $dom = $this->dom($response->getContent());
            $this->assertSame($seo['title'], $dom->evaluate('string(//title)'), $path);
            $this->assertSame($seo['description'], $dom->evaluate('string(//meta[@name="description"]/@content)'), $path);
        }
    }

    public function test_every_category_opens_and_its_cards_lead_somewhere(): void
    {
        foreach (array_keys(Equipment::CATEGORIES) as $category) {
            $this->get("/equipment/$category")->assertOk();

            foreach (EquipmentCards::cardsFor($category) as $card) {
                $this->assertLessThan(400, $this->get("/equipment/$category/{$card['slug']}")->status(), "$category/{$card['slug']}");
            }
        }
    }

    public function test_old_urls_redirect(): void
    {
        foreach ([
            '/solutions' => '/services', '/service-contracts' => '/preventive-maintenance', '/rental' => '/equipment-rental',
            '/parts-aftercare' => '/support-aftercare', '/brand-protection' => '/', '/about.html' => '/about',
            '/equipment/washers' => '/equipment/commercial-washers', '/equipment/washers/ws6' => '/equipment/commercial-washers/ws6',
            '/equipment/commercial-washers/not-a-product' => '/equipment/commercial-washers',
            '/equipment/semi-professional/not-a-product' => '/equipment/semi-professional',
            '/equipment/compact-washers-dryers/not-a-product' => '/equipment/compact-washers-dryers',
        ] as $old => $new) {
            $this->get($old)->assertStatus(301)->assertRedirect($new);
        }
    }

    public function test_unknown_pages_return_404(): void
    {
        foreach (['/not-a-page', '/equipment/not-a-category', '/equipment/not-a-category/x', '/equipment/remanufactured-laundry-equipment/x', '/resources/not-a-post'] as $path) {
            $this->get($path)->assertNotFound();
        }
    }

    public function test_an_inactive_product_is_hidden(): void
    {
        $item = Equipment::where('category', 'commercial-washers')->firstOrFail();
        $path = "/equipment/commercial-washers/{$item->slug}";
        $this->assertContains($path, $this->sitemapPaths());

        $item->update(['is_active' => false]);
        $this->get($path)->assertRedirect('/equipment/commercial-washers');
        $this->assertNotContains($path, $this->sitemapPaths());
    }

    public function test_only_published_posts_are_public(): void
    {
        $post = Post::create(['type' => 'article', 'title' => 'Load planning', 'slug' => 'load-planning', 'body' => '<p>Text</p>', 'is_published' => false]);
        $this->get('/resources/load-planning')->assertNotFound();

        $post->update(['is_published' => true, 'published_at' => now()->addDay()]);
        $this->get('/resources/load-planning')->assertNotFound();

        $post->update(['published_at' => now()->subDay()]);
        $this->get('/resources/load-planning')->assertOk()->assertSee('Load planning');
        $this->get('/resources')->assertSee('Load planning');
        $this->assertContains('/resources/load-planning', $this->sitemapPaths());
    }
}
