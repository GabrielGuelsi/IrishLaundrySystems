<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A topic for articles and guides. Public page: /resources/topics/{slug}. */
class PostCategory extends Model
{
    protected $fillable = ['name', 'slug', 'meta_title', 'meta_description', 'sort_order'];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function getUrlAttribute(): string
    {
        return route('resources.topics', $this->slug);
    }

    /** Categories with at least one published post. Empty while the tables do not exist yet. */
    public static function inUse(): Collection
    {
        try {
            return static::whereHas('posts', fn ($q) => $q->published())->orderBy('sort_order')->orderBy('name')->get();
        } catch (\Illuminate\Database\QueryException $e) {
            return new Collection();
        }
    }
}
