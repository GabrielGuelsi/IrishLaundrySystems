<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Response;

/**
 * /sitemap.xml — the pages in config/seo.php that have a 'sitemap' entry, plus every
 * active product and published post, read from the database.
 */
class SitemapController extends Controller
{
    public function index(): Response
    {
        $base = 'https://irishlaundrysystems.com';

        $urls = [];
        foreach (config('seo.pages') as $path => $page) {
            if (isset($page['sitemap'])) {
                $urls[] = ['loc' => $base.$path, 'changefreq' => $page['sitemap'][0], 'priority' => $page['sitemap'][1]];
            }
        }

        Equipment::where('is_active', true)
            ->orderBy('category')->orderBy('sort_order')->orderBy('slug')
            ->get(['category', 'slug', 'updated_at'])
            ->each(function ($item) use (&$urls, $base) {
                $urls[] = [
                    'loc' => $base.'/equipment/'.rawurlencode($item->category).'/'.rawurlencode($item->slug),
                    'lastmod' => $item->updated_at?->toDateString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.5',
                ];
            });

        // Published articles and guides (Admin → Resources & Blog).
        foreach (['guide', 'article'] as $type) {
            foreach (Post::listing($type) as $post) {
                $urls[] = [
                    'loc' => $base.'/resources/'.rawurlencode($post->slug),
                    'lastmod' => $post->updated_at?->toDateString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.5',
                ];
            }
        }

        // Topic pages, once there is something in them.
        foreach (PostCategory::inUse() as $category) {
            $urls[] = ['loc' => $base.'/resources/topics/'.rawurlencode($category->slug), 'changefreq' => 'monthly', 'priority' => '0.4'];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>'.e($u['loc']).'</loc>'
                .(! empty($u['lastmod']) ? '<lastmod>'.$u['lastmod'].'</lastmod>' : '')
                .'<changefreq>'.$u['changefreq'].'</changefreq><priority>'.$u['priority'].'</priority></url>'."\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
