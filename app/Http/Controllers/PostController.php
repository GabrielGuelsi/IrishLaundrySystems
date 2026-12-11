<?php

namespace App\Http\Controllers;

use App\Models\Post;

/**
 * Public article / guide page: /resources/{slug}. Drafts and scheduled posts are 404.
 */
class PostController extends Controller
{
    public function show(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        $related = Post::published()
            ->whereKeyNot($post->id)
            ->orderByRaw('type = ? desc', [$post->type])
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('pages.resource-post', compact('post', 'related') + [
            'seoTitle' => $post->seo_title,
            'seoDescription' => $post->seo_description,
            'breadcrumb' => $post->title,
            'ogImage' => $post->cover_url ?: null,
        ]);
    }
}
