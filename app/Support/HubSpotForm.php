<?php

namespace App\Support;

/**
 * A HubSpot form chosen in the admin. The embed code HubSpot gives is pasted there, but only the
 * identifiers in it are kept, as "region/portal/form/kind"; the pasted code itself never reaches a page.
 *
 * kind "new" is the current form editor (<div class="hs-form-frame">), "v2" the older hbspt.forms.create.
 */
class HubSpotForm
{
    private const UUID = '[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}';

    public function __construct(
        public readonly string $region,
        public readonly string $portal,
        public readonly string $form,
        public readonly string $kind,
    ) {
    }

    /** Reads an embed code, or the short form saved in the database. Null if it is neither. */
    public static function parse(?string $code): ?self
    {
        $code = trim((string) $code);

        if (preg_match('#^([a-z]{2}\d)/(\d{3,12})/('.self::UUID.')/(new|v2)$#i', $code, $m)) {
            return new self(strtolower($m[1]), $m[2], strtolower($m[3]), strtolower($m[4]));
        }

        $read = fn (string $name, string $value) => preg_match('/(?:data-)?'.$name.'["\']?\s*[:=]\s*["\']?('.$value.')["\'\s,>}]/i', $code, $m) ? $m[1] : null;
        $portal = $read('portal-?id', '\d{3,12}');
        $form = $read('form-?id', self::UUID);
        if (! $portal || ! $form) {
            return null;
        }

        return new self(
            strtolower($read('region', '[a-z]{2}\d') ?? 'na1'),
            $portal,
            strtolower($form),
            str_contains($code, 'hs-form-frame') ? 'new' : 'v2',
        );
    }

    public function __toString(): string
    {
        return "{$this->region}/{$this->portal}/{$this->form}/{$this->kind}";
    }

    public function scriptUrl(): string
    {
        return 'https://'.self::host('js', $this->region).'.hsforms.net/forms/embed/'.($this->kind === 'new' ? $this->portal : 'v2').'.js';
    }

    public static function trackingUrl(string $portal, string $region): string
    {
        return 'https://'.self::host('js', $region).".hs-scripts.com/$portal.js";
    }

    private static function host(string $name, string $region): string
    {
        return $region === 'na1' ? $name : "$name-$region";
    }
}
