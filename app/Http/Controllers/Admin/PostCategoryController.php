<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Admin → Categories: the topics articles and guides are filed under. */
class PostCategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => PostCategory::withCount('posts')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        return $this->save($request, new PostCategory(), 'created');
    }

    public function update(Request $request, PostCategory $category)
    {
        return $this->save($request, $category, 'saved');
    }

    public function destroy(PostCategory $category)
    {
        $category->posts()->update(['post_category_id' => null]);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', '"'.$category->name.'" deleted. Its articles were kept, without a category.');
    }

    private function save(Request $request, PostCategory $category, string $done)
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: (string) $request->input('name'))]);
        $category->fill($request->validateWithBag('category'.$category->id, [
            'name' => 'required|string|max:100',
            'slug' => ['required', 'string', 'max:120', Rule::unique('post_categories', 'slug')->ignore($category->id)],
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ], ['slug.unique' => 'Another category already uses this name or URL.']));
        $category->sort_order ??= 0;
        $category->save();

        return redirect()->route('admin.categories.index')->with('success', '"'.$category->name.'" '.$done.'.');
    }
}
