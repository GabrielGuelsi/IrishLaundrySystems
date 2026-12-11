@extends('layouts.app')

{{-- One article or guide from Admin → Resources & Blog. $post, $related from PostController@show. --}}
@section('pageTitle', $post->seo_title)
@section('metaDescription', $post->seo_description)
@section('breadcrumbName', $post->title)
@if ($post->cover_url)
@section('ogImage', $post->cover_url)
@endif

@section('meta')
@php
    $articleSchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => \Illuminate\Support\Str::limit($post->title, 110, ''),
        'description' => $post->seo_description,
        'image' => $post->cover_url ? url($post->cover_url) : null,
        'datePublished' => $post->published_at?->toIso8601String(),
        'dateModified' => $post->updated_at?->toIso8601String(),
        'author' => ['@type' => 'Organization', 'name' => 'Irish Laundry Systems', 'url' => 'https://irishlaundrysystems.com'],
        'publisher' => ['@id' => 'https://irishlaundrysystems.com/#organization'],
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url()->current()],
        'url' => url()->current(),
        'inLanguage' => 'en-IE',
        'associatedMedia' => $post->file_url ? ['@type' => 'MediaObject', 'contentUrl' => url($post->file_url), 'encodingFormat' => 'application/pdf'] : null,
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')

{{-- ============ HEADER ============ --}}
<section class="bg-white pt-10 lg:pt-14 pb-10 lg:pb-14">
    <div class="max-w-4xl mx-auto px-6 sm:px-10 lg:px-8">

        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap mb-8 font-body text-sm">
            <a href="{{ route('home') }}" class="text-gray-400 hover:text-navy transition-colors">Home</a>
            <svg class="w-3 h-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <a href="{{ route('resources') }}" class="text-gray-400 hover:text-navy transition-colors">Resources</a>
            <svg class="w-3 h-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <span class="text-navy font-semibold">{{ $post->title }}</span>
        </nav>

        <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">{{ $post->type === 'guide' ? 'Irish Laundry Systems Guide' : 'Article' }}</p>
        <h1 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight text-balance mb-6">{{ $post->title }}</h1>

        @if ($post->excerpt)
        <p class="font-body text-navy/70 text-lg leading-relaxed mb-6">{{ $post->excerpt }}</p>
        @endif

        <div class="flex flex-wrap items-center gap-4">
            @if ($post->published_at)
            <time datetime="{{ $post->published_at->toDateString() }}" class="font-body text-sm text-gray-400">{{ $post->published_at->format('j F Y') }}</time>
            @endif
            @if ($post->file_url)
            <a href="{{ $post->file_url }}" target="_blank" rel="noopener" download
               class="inline-flex items-center gap-2 bg-navy hover:bg-navy/90 text-white font-body font-bold text-sm px-6 py-3.5 rounded-lg transition-colors"
               data-ga-cta="resource_pdf_{{ $post->slug }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                Download the PDF guide
            </a>
            @endif
        </div>
    </div>
</section>

@if ($post->cover_url)
<div class="max-w-5xl mx-auto px-6 sm:px-10 lg:px-8">
    <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" class="w-full h-auto max-h-[560px] object-cover rounded-2xl">
</div>
@endif

{{-- ============ BODY ============ --}}
@if ($post->has_body)
<article class="bg-white py-12 lg:py-16">
    <div class="max-w-4xl mx-auto px-6 sm:px-10 lg:px-8
                font-body text-navy/80 text-base sm:text-lg leading-relaxed
                [&_p]:mb-5
                [&_h2]:font-heading [&_h2]:font-bold [&_h2]:text-navy [&_h2]:text-2xl [&_h2]:sm:text-3xl [&_h2]:leading-tight [&_h2]:mt-12 [&_h2]:mb-4
                [&_h3]:font-heading [&_h3]:font-bold [&_h3]:text-navy [&_h3]:text-xl [&_h3]:leading-snug [&_h3]:mt-8 [&_h3]:mb-3
                [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:mb-5 [&_ol]:list-decimal [&_ol]:pl-6 [&_ol]:mb-5 [&_li]:mb-2
                [&_strong]:font-bold [&_strong]:text-navy
                [&_a]:text-[#148af4] [&_a]:font-bold [&_a:hover]:underline
                [&_blockquote]:border-l-4 [&_blockquote]:border-[#148af4] [&_blockquote]:pl-5 [&_blockquote]:my-8 [&_blockquote]:italic [&_blockquote]:text-navy
                [&_img]:rounded-2xl [&_img]:my-8 [&_img]:w-full [&_img]:h-auto">
        {!! $post->body !!}
    </div>
</article>
@endif

@if ($post->file_url)
<section class="bg-gray-50 border-t border-gray-100 py-12">
    <div class="max-w-4xl mx-auto px-6 sm:px-10 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div>
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-2">PDF</p>
            <p class="font-heading font-bold text-navy text-xl leading-snug">{{ $post->title }}</p>
        </div>
        <a href="{{ $post->file_url }}" target="_blank" rel="noopener" download
           class="inline-flex items-center justify-center gap-2 bg-[#148af4] hover:bg-blue-600 text-white font-body font-bold text-sm px-7 py-3.5 rounded-lg transition-colors flex-shrink-0"
           data-ga-cta="resource_pdf_{{ $post->slug }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
            Download PDF
        </a>
    </div>
</section>
@endif

{{-- ============ MORE RESOURCES ============ --}}
@if ($related->isNotEmpty())
<section class="bg-white border-t border-gray-100 py-16 lg:py-20">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <div class="flex items-end justify-between gap-6 mb-8">
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-3xl leading-tight">More resources</h2>
            <a href="{{ route('resources') }}" class="font-body font-bold text-sm text-[#148af4] hover:underline">All resources</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($related as $r)
            <a href="{{ $r->url }}" class="group rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-lg transition-shadow duration-300 flex flex-col bg-white">
                @if ($r->cover_url)
                <div class="relative overflow-hidden" style="aspect-ratio:16/9;">
                    <img src="{{ $r->cover_url }}" alt="{{ $r->title }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
                </div>
                @endif
                <div class="p-6 flex flex-col flex-1">
                    <span class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-2">{{ $r->type === 'guide' ? 'Guide' : 'Article' }}</span>
                    <h3 class="font-heading font-bold text-navy text-lg leading-snug mb-2 group-hover:underline">{{ $r->title }}</h3>
                    @if ($r->excerpt)
                    <p class="font-body text-gray-500 text-sm leading-relaxed">{{ \Illuminate\Support\Str::limit($r->excerpt, 140) }}</p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ RELATED EQUIPMENT (picked in the admin; only active products) ============ --}}
@php $relatedEquipment = $post->relatedEquipmentItems(); @endphp
@if ($relatedEquipment->isNotEmpty())
<section id="related-equipment" class="bg-white border-t border-gray-100 py-16 lg:py-20">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <h2 class="font-heading font-bold text-navy text-2xl sm:text-3xl leading-tight mb-10">Related equipment</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 {{ [3 => "xl:grid-cols-3", 4 => "xl:grid-cols-4"][$relatedEquipment->count()] ?? "" }} gap-x-6 gap-y-10">
            @foreach ($relatedEquipment as $eq)
            @php $eqUrl = route("equipment.product", ["category" => $eq->category, "product" => $eq->slug]); @endphp
            {{-- x-show: lets the layout script find this card title to prefill the form message --}}
            <div x-show="true" class="flex flex-col">
                <a href="{{ $eqUrl }}" class="flex items-center justify-center h-44 lg:h-48 mb-5">
                    @if ($eq->image_url)
                    <img src="{{ $eq->image_url }}" alt="{{ $eq->name }}" loading="lazy" class="max-h-full w-auto object-contain transition-transform duration-300 hover:-translate-y-1.5">
                    @endif
                </a>
                @if (isset(\App\Models\Equipment::CATEGORIES[$eq->category]))
                <p class="font-body text-xs mb-1.5"><span class="font-bold text-[#148af4]">{{ \App\Models\Equipment::CATEGORIES[$eq->category] }}</span>@if ($eq->capacity)<span class="text-gray-400"> &middot; {{ $eq->capacity }}</span>@endif</p>
                @endif
                <h3 class="font-heading font-bold text-navy text-lg leading-snug mb-2"><a href="{{ $eqUrl }}" class="hover:text-[#148af4] transition-colors">{{ $eq->name }}</a></h3>
                @if ($eq->summary)
                <p class="font-body text-gray-500 text-sm leading-relaxed mb-5">{{ \Illuminate\Support\Str::limit(strip_tags($eq->summary), 140) }}</p>
                @endif
                <div class="mt-auto flex flex-col gap-2.5">
                    <a href="#post-form" data-product-cta class="inline-flex items-center justify-center gap-2 bg-navy hover:bg-navy/90 text-white font-body font-bold px-5 py-2.5 rounded-lg text-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                        Request Advice
                    </a>
                    <a href="{{ $eqUrl }}" class="inline-flex items-center justify-center gap-2 border border-gray-300 text-navy hover:border-navy font-body font-bold px-5 py-2.5 rounded-lg text-sm transition-colors">
                        View Details
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ ENQUIRY FORM (same component and copy as the About page) ============ --}}
<div id="post-form"></div>
@include("components.cta-downtime-form", [
    "pageSource" => "resource_".$post->type."_cta",
    "eyebrow"    => "Talk to Irish Laundry Systems",
    "heading"    => "Tell us what your laundry<br class=\"hidden lg:block\">operation needs from<br class=\"hidden lg:block\"> <span class=\"text-[#148af4]\">equipment to aftercare</span>",
    "body"       => "Share the main details about your site and what you need help with.<br class=\"hidden lg:block\"> Our team will review the enquiry and contact you directly.",
    "formTitle"  => "Equipment & Service Enquiry",
    "formIntro"  => "Provide the main details below. We aim to respond within 24 hours.",
    "buttonText" => "Request an Assessment",
])

@endsection
