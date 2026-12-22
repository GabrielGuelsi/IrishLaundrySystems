@extends('layouts.app')

{{-- All published articles and guides, or those of one category. Data from PostController@topics. --}}

@section('content')
<section class="bg-white pt-10 lg:pt-14 pb-20 lg:pb-28">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap mb-8 font-body text-sm">
            <a href="{{ route('home') }}" class="text-gray-400 hover:text-navy transition-colors">Home</a>
            <span class="text-gray-300" aria-hidden="true">›</span>
            <a href="{{ route('resources') }}" class="text-gray-400 hover:text-navy transition-colors">Resources</a>
            <span class="text-gray-300" aria-hidden="true">›</span>
            <span class="text-navy font-semibold">{{ $name }}</span>
        </nav>

        <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Resources</p>
        <h1 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight text-balance mb-8">{{ $name }}</h1>

        <x-topic-links :categories="$categories" :current="$category->slug ?? ''" class="mb-10" />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
            <x-post-card :post="$post" />
            @endforeach
        </div>

        @if ($posts->hasPages())
        <nav aria-label="Pages" class="flex items-center justify-between gap-4 mt-12 font-body font-bold text-sm text-[#148af4]">
            <span>@if ($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}" class="hover:underline">Newer</a>@endif</span>
            <span class="text-gray-400">Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
            <span>@if ($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}" class="hover:underline">Older</a>@endif</span>
        </nav>
        @endif
    </div>
</section>
@endsection
