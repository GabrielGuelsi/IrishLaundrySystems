<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * An article or a guide on the Resources page, managed in the admin (Resources & Blog).
 * Public URL: /resources/{slug}. Guides can carry a PDF (file_path).
 */
class Post extends Model
{
    public const TYPES = [
        'article' => 'Article',
        'guide'   => 'Guide',
    ];

    protected $fillable = [
        'type',
        'title',
        'slug',
        'excerpt',
        'body',
        'cover_image',
        'file_path',
        'related_equipment',
        'meta_title',
        'meta_description',
        'is_published',
        'published_at',
        'sort_order',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'sort_order'   => 'integer',
        'related_equipment' => 'array',
    ];

    /** Published and not scheduled for later. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Published posts of one type for the public pages, in admin order.
     * Returns an empty list if the posts table does not exist yet (code deployed
     * before `php artisan migrate`), so the Resources page and sitemap never break.
     */
    public static function listing(string $type, ?int $limit = null): Collection
    {
        try {
            return static::published()->ofType($type)
                ->orderBy('sort_order')->orderByDesc('published_at')->orderByDesc('id')
                ->when($limit, fn ($q) => $q->limit($limit))
                ->get();
        } catch (\Illuminate\Database\QueryException $e) {
            return new Collection();
        }
    }

    /** Max related products marketing can attach to one post. */
    public const MAX_RELATED = 4;

    /**
     * The active equipment picked in the admin, in the order it was picked.
     * Inactive or deleted products are skipped.
     */
    public function relatedEquipmentItems(): \Illuminate\Support\Collection
    {
        $slugs = array_values(array_filter((array) $this->related_equipment));
        if (! $slugs) {
            return collect();
        }

        return Equipment::where('is_active', true)->whereIn('slug', $slugs)->get()
            ->sortBy(fn ($e) => array_search($e->slug, $slugs, true))
            ->values();
    }

    public function getIsLiveAttribute(): bool
    {
        return $this->is_published && (! $this->published_at || $this->published_at->lte(now()));
    }

    public function getUrlAttribute(): string
    {
        return route('resources.show', $this->slug);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return self::publicUrl($this->cover_image);
    }

    public function getFileUrlAttribute(): ?string
    {
        return self::publicUrl($this->file_path);
    }

    public function getHasBodyAttribute(): bool
    {
        return trim(strip_tags((string) $this->body, '<img>')) !== '';
    }

    public function getSeoTitleAttribute(): string
    {
        return $this->meta_title ?: $this->title.' | Irish Laundry Systems';
    }

    public function getSeoDescriptionAttribute(): string
    {
        $text = $this->meta_description ?: $this->excerpt ?: strip_tags((string) $this->body);

        return Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode($text, ENT_QUOTES))), 160, '…');
    }

    /**
     * Usable URL for a stored path:
     * - files under public/ (e.g. "images/..." or "docs/...") are served directly
     * - admin uploads live on the public disk (e.g. "posts/x.webp" → /storage/posts/x.webp)
     */
    public static function publicUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }
        if (Str::startsWith($path, ['images/', 'docs/', 'pdfs/'])) {
            return asset(str_replace(' ', '%20', $path));
        }

        return Storage::disk('public')->url($path);
    }

    /** A slug that no other post uses. */
    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'post';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
