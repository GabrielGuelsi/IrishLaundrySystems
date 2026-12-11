<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Admin → Resources & Blog: articles and guides shown on /resources and /resources/{slug}.
 */
class PostController extends Controller
{
    public function index(Request $request)
    {
        $type = in_array($request->query('type'), array_keys(Post::TYPES), true) ? $request->query('type') : null;

        $posts = Post::query()
            ->when($type, fn ($q) => $q->where('type', $type))
            ->orderBy('type')->orderBy('sort_order')->orderByDesc('published_at')->orderByDesc('id')
            ->get();

        return view('admin.posts.index', compact('posts', 'type'));
    }

    public function create(Request $request)
    {
        $post = new Post([
            'type' => $request->query('type') === 'guide' ? 'guide' : 'article',
            'is_published' => false,
            'sort_order' => 0,
        ]);

        return view('admin.posts.create', compact('post'));
    }

    public function store(Request $request)
    {
        $post = new Post();
        $this->save($request, $post);

        return redirect()->route('admin.posts.edit', $post)
            ->with('success', ucfirst($post->type).' created'.($post->is_published ? ' and published.' : ' as a draft.'));
    }

    public function show(Post $post)
    {
        return redirect()->route('admin.posts.edit', $post);
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $this->save($request, $post);

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Changes saved.');
    }

    public function destroy(Post $post)
    {
        $this->deleteFile($post->cover_image);
        $this->deleteFile($post->file_path);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', '"'.$post->title.'" deleted.');
    }

    public function togglePublished(Post $post)
    {
        $post->is_published = ! $post->is_published;
        if ($post->is_published && ! $post->published_at) {
            $post->published_at = now();
        }
        $post->save();

        return back()->with('success', '"'.$post->title.'" is now '.($post->is_published ? 'published.' : 'a draft (hidden from the site).'));
    }

    private function save(Request $request, Post $post): void
    {
        $validated = $request->validate([
            'type'             => ['required', Rule::in(array_keys(Post::TYPES))],
            'title'            => 'required|string|max:255',
            'slug'             => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('posts', 'slug')->ignore($post->id)],
            'excerpt'          => 'nullable|string|max:1000',
            'body'             => 'nullable|string|max:200000',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'published_at'     => 'nullable|date',
            'sort_order'       => 'nullable|integer|min:0|max:9999',
            'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'file'             => 'nullable|file|mimes:pdf|mimetypes:application/pdf|max:20480',
            'remove_cover'     => 'nullable|boolean',
            'remove_file'      => 'nullable|boolean',
            'related_equipment'   => 'nullable|array|max:'.Post::MAX_RELATED,
            'related_equipment.*' => 'string|distinct|exists:equipment,slug',
        ], [
            'related_equipment.max' => 'Pick up to '.Post::MAX_RELATED.' related products.',
            'slug.regex'      => 'The URL may only contain lowercase letters, numbers and hyphens.',
            'file.mimes'      => 'The guide file must be a PDF.',
            'file.mimetypes'  => 'The guide file must be a PDF.',
            'file.max'        => 'The PDF may not be larger than 20 MB.',
            'cover_image.max' => 'The cover image may not be larger than 4 MB.',
        ]);

        $post->fill([
            'type'             => $validated['type'],
            'title'            => $validated['title'],
            'slug'             => ($validated['slug'] ?? null) ?: Post::uniqueSlug($validated['title'], $post->id),
            'excerpt'          => $validated['excerpt'] ?? null,
            'body'             => HtmlSanitizer::clean($validated['body'] ?? '') ?: null,
            'meta_title'       => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_published'     => $request->boolean('is_published'),
            'published_at'     => $validated['published_at'] ?? null,
            'sort_order'       => $validated['sort_order'] ?? 0,
            'related_equipment' => array_values($validated['related_equipment'] ?? []) ?: null,
        ]);

        if ($post->is_published && ! $post->published_at) {
            $post->published_at = now();
        }

        if ($request->hasFile('cover_image')) {
            $this->deleteFile($post->cover_image);
            $post->cover_image = $request->file('cover_image')->store('posts', 'public');
        } elseif ($request->boolean('remove_cover')) {
            $this->deleteFile($post->cover_image);
            $post->cover_image = null;
        }

        if ($request->hasFile('file')) {
            $this->deleteFile($post->file_path);
            $post->file_path = $request->file('file')->storeAs(
                'posts/files',
                $post->slug.'-'.now()->format('YmdHis').'-'.strtolower(Str::random(4)).'.pdf',
                'public'
            );
        } elseif ($request->boolean('remove_file')) {
            $this->deleteFile($post->file_path);
            $post->file_path = null;
        }

        $post->save();
    }

    /** Only uploads on the public disk are deleted; files shipped under public/ are left alone. */
    private function deleteFile(?string $path): void
    {
        if ($path && ! str_starts_with($path, '/') && ! preg_match('#^(https?://|images/|docs/|pdfs/)#', $path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
