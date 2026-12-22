<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Support\Facades\Storage;

/**
 * Public article / guide page: /resources/{slug}. Drafts and scheduled posts are 404.
 */
class PostController extends Controller
{
    /** /resources/topics (everything published) and /resources/topics/{category}. */
    public function topics(?string $slug = null)
    {
        $category = $slug === null ? null : PostCategory::where('slug', $slug)->firstOrFail();

        $posts = Post::published()->with('category')
            ->when($category, fn ($q) => $q->where('post_category_id', $category->id))
            ->orderByDesc('published_at')->orderByDesc('id')
            ->paginate(12);
        abort_if($posts->isEmpty(), 404);

        $name = $category->name ?? 'All guides and articles';
        $page = $posts->currentPage() > 1 ? ' (page '.$posts->currentPage().')' : '';

        return view('pages.resource-topics', compact('category', 'posts', 'name') + [
            'categories' => PostCategory::inUse(),
            'seoTitle' => ($category?->meta_title ?: $name.' | Irish Laundry Systems').$page,
            'seoDescription' => ($category?->meta_description ?: ($category
                ? "Guides and articles about {$category->name} from Irish Laundry Systems, commercial laundry engineers in Ireland since 1987."
                : 'Guides and articles about commercial laundry equipment, rental and maintenance from Irish Laundry Systems.')).$page,
            'breadcrumb' => $name,
        ]);
    }

    /** The PDF of a guide that asks for details: only with the signed link given after the form. */
    public function download(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        abort_unless((bool) $post->file_path, 404);

        $disk = Storage::disk('public');

        return $disk->exists($post->file_path)
            ? $disk->download($post->file_path, $post->slug.'.pdf', ['X-Robots-Tag' => 'noindex'])
            : redirect($post->file_url);
    }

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
