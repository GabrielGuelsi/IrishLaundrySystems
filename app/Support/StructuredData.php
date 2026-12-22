<?php

namespace App\Support;

/** Structured data (JSON-LD) the layout prints on every page. */
class StructuredData
{
    private const SITE = 'https://irishlaundrysystems.com';

    /** Prints an array as a JSON-LD script tag. */
    public static function script(array $data): string
    {
        return '<script type="application/ld+json">'.json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG).'</script>';
    }

    public static function business(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => ['Organization', 'LocalBusiness'],
            '@id' => self::SITE.'/#organization',
            'name' => 'Irish Laundry Systems',
            'legalName' => 'D.S.B. Electrical (Templeogue) Limited',
            'url' => self::SITE,
            'logo' => self::SITE.'/email/logo-ils.png',
            'image' => self::SITE.'/images/pages/home/HOMEHERO1.webp',
            'description' => 'Engineering-led commercial laundry specialist serving the Republic of Ireland since 1987 — preventive maintenance, repairs and call-outs, equipment supply and rental, and aftercare. Authorised Electrolux Professional Partner.',
            'foundingDate' => '1987',
            'telephone' => '+353-1-491-0402',
            'email' => 'contact@irishlaundrysystems.com',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => '95 Ranelagh Village, Ranelagh',
                'addressLocality' => 'Dublin 6',
                'postalCode' => 'D06 V1W5',
                'addressRegion' => 'Dublin',
                'addressCountry' => 'IE',
            ],
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '08:00',
                'closes' => '17:00',
            ]],
            'areaServed' => ['@type' => 'Country', 'name' => 'Ireland'],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+353-1-491-0402',
                'email' => 'contact@irishlaundrysystems.com',
                'contactType' => 'customer service',
                'areaServed' => 'IE',
                'availableLanguage' => 'English',
            ],
            'brand' => ['@type' => 'Brand', 'name' => 'Electrolux Professional'],
            'knowsAbout' => ['Commercial laundry equipment', 'Preventive maintenance', 'Equipment rental', 'Laundry repairs and call-outs', 'Electrolux Professional laundry'],
        ];
    }

    /**
     * Breadcrumbs from the URL path: every parent path is a real page on this site.
     * $current names the last crumb when the URL does not (a product or post).
     */
    public static function breadcrumbs(string $path, ?string $current = null): ?array
    {
        $segments = array_values(array_filter(explode('/', $path), fn ($s) => $s !== ''));
        if (! $segments) {
            return null;
        }

        $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => self::SITE.'/']];
        $path = '';
        foreach ($segments as $i => $segment) {
            $path .= '/'.$segment;
            $name = $i === count($segments) - 1 ? $current : null;
            $items[] = [
                '@type' => 'ListItem',
                'position' => $i + 2,
                'name' => $name ?: (config('seo.pages')[$path]['crumb'] ?? ucwords(str_replace('-', ' ', $segment))),
                'item' => self::SITE.$path,
            ];
        }

        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }
}
