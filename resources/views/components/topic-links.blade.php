{{-- Links to the category pages. current: the slug being viewed, or '' for "All". --}}
@props(['categories', 'current' => false])
@if ($categories->isNotEmpty())
@php $chip = fn ($on) => 'inline-flex items-center font-body font-bold text-sm px-4 py-2 rounded-lg border transition-colors '.($on ? 'bg-navy border-navy text-white' : 'border-gray-300 text-navy hover:border-navy'); @endphp
<nav aria-label="Topics" {{ $attributes->class('flex flex-wrap gap-2.5') }}>
    <a href="{{ route('resources.topics') }}" class="{{ $chip($current === '') }}" @if ($current === '') aria-current="page" @endif>All</a>
    @foreach ($categories as $c)
    <a href="{{ $c->url }}" class="{{ $chip($current === $c->slug) }}" @if ($current === $c->slug) aria-current="page" @endif>{{ $c->name }}</a>
    @endforeach
</nav>
@endif
