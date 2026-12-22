<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Allow-list HTML cleaner for article bodies written in the admin.
 * Keeps p, h2, h3, ul, ol, li, strong, em, a[href], img[src,alt], blockquote and br;
 * removes script/style/iframe/etc. with their content, unwraps every other tag (keeps
 * its text) and drops every attribute that is not on the list (on*, style, class...).
 */
class HtmlSanitizer
{
    private const ALLOWED = [
        'p' => [], 'h2' => [], 'h3' => [], 'ul' => [], 'ol' => [], 'li' => [],
        'strong' => [], 'em' => [], 'blockquote' => [], 'br' => [],
        'a' => ['href'], 'img' => ['src', 'alt'],
    ];

    /** Equivalent tags renamed rather than unwrapped (the Trix editor writes div/h1). */
    private const RENAME = ['b' => 'strong', 'i' => 'em', 'h1' => 'h2', 'h4' => 'h3', 'h5' => 'h3', 'h6' => 'h3', 'div' => 'p'];

    /** Removed together with everything inside them. */
    private const DROP = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'svg', 'math', 'template', 'noscript', 'head', 'title', 'video', 'audio', 'source'];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementById('__root');
        if (! $root) {
            return '';
        }

        self::cleanChildren($root, $doc);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        // Line breaks at the start or end of a paragraph: the editor adds one before a picture on every save.
        $out = preg_replace(['#(?:<br>|\s|&nbsp;)+</p>#i', '#<p>(?:<br>|\s|&nbsp;)+#i'], ['</p>', '<p>'], $out);
        // Empty paragraphs left by the editor.
        $out = preg_replace('#<p>(\s|&nbsp;|<br>)*</p>#i', '', $out);

        return trim($out);
    }

    /** The saved body as the editor expects it, so the alt text of each picture shows as its caption. */
    public static function forEditor(?string $html): string
    {
        return preg_replace_callback('/<img\b(?:"[^"]*"|\'[^\']*\'|[^>"\'])*>/i', function ($m) {
            $read = fn ($name) => preg_match('/\s'.$name.'=(["\'])(.*?)\1/is', $m[0], $v) ? html_entity_decode($v[2], ENT_QUOTES) : '';
            $data = fn (array $a) => e(json_encode($a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

            return '<figure data-trix-attachment="'.$data(['contentType' => 'image', 'url' => $read('src')])
                .'" data-trix-attributes="'.$data(array_filter(['caption' => $read('alt'), 'presentation' => 'gallery'])).'">'.$m[0].'</figure>';
        }, (string) $html);
    }

    private static function cleanChildren(DOMNode $parent, DOMDocument $doc): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node->nodeType === XML_TEXT_NODE) {
                continue;
            }
            if (! $node instanceof DOMElement) { // comments, processing instructions, CDATA
                $parent->removeChild($node);
                continue;
            }

            $tag = strtolower($node->nodeName);

            if (in_array($tag, self::DROP, true)) {
                $parent->removeChild($node);
                continue;
            }

            // The editor wraps a picture in <figure>: keep the picture, with its caption as the alt text.
            if ($tag === 'figure' && ($img = $node->getElementsByTagName('img')->item(0))) {
                $attributes = json_decode($node->getAttribute('data-trix-attributes'), true);
                $caption = $attributes['caption'] ?? $node->getElementsByTagName('figcaption')->item(0)?->textContent;
                if (trim((string) $caption) !== '') {
                    $img->setAttribute('alt', trim((string) $caption));
                }
                $parent->replaceChild($img, $node);
                $node = $img;
                $tag = 'img';
            }

            if (isset(self::RENAME[$tag])) {
                $node = self::rename($node, self::RENAME[$tag], $doc);
                $tag = self::RENAME[$tag];
            }

            if (! isset(self::ALLOWED[$tag])) {
                // Unwrap: clean the children, then move them up in place of the tag.
                self::cleanChildren($node, $doc);
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);
                continue;
            }

            foreach (iterator_to_array($node->attributes) as $attr) {
                if (! in_array(strtolower($attr->nodeName), self::ALLOWED[$tag], true)) {
                    $node->removeAttribute($attr->nodeName);
                }
            }

            if ($tag === 'a') {
                $href = trim($node->getAttribute('href'));
                if ($href === '' || ! self::safeUrl($href, true)) {
                    $node->removeAttribute('href');
                } elseif (preg_match('#^https?://#i', $href) && ! str_contains($href, 'irishlaundrysystems.com')) {
                    $node->setAttribute('rel', 'noopener');
                }
            }

            if ($tag === 'img') {
                $src = trim($node->getAttribute('src'));
                if ($src === '' || ! self::safeUrl($src, false)) {
                    $parent->removeChild($node);
                    continue;
                }
                $node->setAttribute('alt', $node->getAttribute('alt'));
                $node->setAttribute('loading', 'lazy');
            }

            self::cleanChildren($node, $doc);
        }
    }

    private static function rename(DOMElement $node, string $to, DOMDocument $doc): DOMElement
    {
        $new = $doc->createElement($to);
        foreach (iterator_to_array($node->attributes) as $attr) {
            $new->setAttribute($attr->nodeName, $attr->nodeValue);
        }
        while ($node->firstChild) {
            $new->appendChild($node->firstChild);
        }
        $node->parentNode->replaceChild($new, $node);

        return $new;
    }

    /** http(s), site-relative paths and anchors; links may also be mailto:/tel:. */
    private static function safeUrl(string $url, bool $isLink): bool
    {
        $url = preg_replace('/[\x00-\x20]+/', '', $url);

        if (preg_match('#^(https?://|/(?!/)|\#)#i', $url)) {
            return true;
        }

        return $isLink && preg_match('#^(mailto:|tel:)#i', $url) === 1;
    }
}
