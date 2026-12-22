{{-- Card of an article or guide, as in "Latest articles" on the Resources page. --}}
@props(['post'])
<a href="{{ $post->url }}" class="group rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-lg transition-shadow duration-300 flex flex-col bg-white">
    @if ($post->cover_url)
    <div class="relative overflow-hidden" style="aspect-ratio:16/9;">
        <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
    </div>
    @endif
    <div class="p-6 flex flex-col flex-1">
        <span class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-2">{{ $post->category->name ?? \App\Models\Post::TYPES[$post->type] }}</span>
        <h2 class="font-heading font-bold text-navy text-xl leading-snug mb-2 group-hover:underline">{{ $post->title }}</h2>
        @if ($post->excerpt)
        <p class="font-body text-gray-500 text-sm leading-relaxed mb-4 flex-1">{{ \Illuminate\Support\Str::limit($post->excerpt, 160) }}</p>
        @endif
        @if ($post->published_at)
        <time datetime="{{ $post->published_at->toDateString() }}" class="font-body text-xs text-gray-400 mt-auto">{{ $post->published_at->format('j F Y') }}</time>
        @endif
    </div>
</a>
