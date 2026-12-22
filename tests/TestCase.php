<?php

namespace Tests;

use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function dom(string $html): DOMXPath
    {
        $doc = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($doc);
    }

    /** Every public URL, as listed in the sitemap. */
    protected function sitemapPaths(): array
    {
        preg_match_all('#<loc>https://irishlaundrysystems\.com([^<]*)</loc>#', $this->get('/sitemap.xml')->assertOk()->getContent(), $m);

        return $m[1];
    }
}
