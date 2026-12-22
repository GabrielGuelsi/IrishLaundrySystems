<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Key/value settings edited in Admin → Integrations. Nothing is set by default. */
class Setting extends Model
{
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    private const CACHE = 'ils.settings'; // kept for one request

    public static function value(string $key, ?string $default = null): ?string
    {
        if (! app()->bound(self::CACHE)) {
            try {
                $all = static::pluck('value', 'key')->all();
            } catch (\Illuminate\Database\QueryException $e) { // table not migrated yet
                $all = [];
            }
            app()->instance(self::CACHE, $all);
        }

        return (app(self::CACHE)[$key] ?? '') !== '' ? app(self::CACHE)[$key] : $default;
    }

    public static function store(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        app()->forgetInstance(self::CACHE);
    }

    /** Portal ID, only when the tracking code is switched on. */
    public static function hubspotTracking(): ?string
    {
        return self::value('hubspot_tracking') === '1' ? self::value('hubspot_portal_id') : null;
    }

    /** Tools that need the visitor's marketing consent (the cookie banner then asks for it separately). */
    public static function usesMarketingCookies(): bool
    {
        return self::hubspotTracking() !== null || self::value('gtm_container_id') !== null;
    }
}
