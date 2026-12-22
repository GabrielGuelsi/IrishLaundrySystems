{{--
    One product card of <x-finder>. $card holds:
    name, slug (or route, for a link outside the category), img, fit (the description), badges,
    topLine (blue line above the name), and optionally note (grey, after topLine), alt, and
    widths (the sizes listed on the ironer cards).
--}}
@props(['card', 'category', 'form', 'image', 'advice', 'details', 'heading'])
@php
    $url = $card['route'] ?? route('equipment.product', ['category' => $category, 'product' => $card['slug']]);
    $badges = $card['badges'] ?? [];
    $widths = $card['widths'] ?? [];
@endphp
<div {{ $attributes->class('flex flex-col') }} @if (! empty($card['extra'])) style="display:none" @endif>
    <a href="{{ $url }}" class="flex items-center justify-center {{ $image }} mb-5">
        @if ($card['img'])
        @php $cropped = \App\Support\MachinePhoto::cropped($card['img']); @endphp
        <img src="{{ $cropped ?? $card['img'] }}" alt="{{ $card['alt'] ?? $card['name'] }}" loading="lazy" decoding="async" class="{{ $cropped ? 'h-[96%] max-w-full' : 'max-h-full' }} w-auto object-contain transition-transform duration-300 hover:-translate-y-1.5">
        @else
        <img src="{{ \App\Support\EquipmentCards::FINISHING_PLACEHOLDER }}" alt="Electrolux Professional" title="Product image coming soon" class="max-w-[160px] w-auto object-contain opacity-25 transition-transform duration-300 hover:-translate-y-1.5">
        @endif
    </a>
    <p class="font-body text-xs mb-1.5"><span class="font-bold text-[#148af4]">{{ $card['topLine'] }}</span>@if (! empty($card['note']))<span class="text-gray-400"> &middot; {{ $card['note'] }}</span>@endif</p>
    <{{ $heading }} class="font-heading font-bold text-navy text-lg leading-snug {{ $widths ? 'mb-3' : 'mb-2' }}"><a href="{{ $url }}" class="hover:text-[#148af4] transition-colors">{{ $card['name'] }}</a></{{ $heading }}>
    @if ($card['fit'])
    <p class="font-body text-gray-500 text-sm leading-relaxed {{ $badges || $widths ? 'mb-4' : 'mb-5' }}">{{ $card['fit'] }}</p>
    @endif
    @if ($badges)
    <div class="flex flex-wrap gap-1.5 mb-5">
        @foreach ($badges as $badge)
        <span class="font-body text-[10px] font-bold uppercase tracking-wide text-[#148af4] bg-[#148af4]/10 px-2 py-1 rounded">{{ $badge }}</span>
        @endforeach
    </div>
    @endif
    @if ($widths)
    <p class="font-body font-bold text-navy text-xs uppercase tracking-[0.16em] mb-2">Available sizes</p>
    <div class="flex flex-wrap gap-1.5 mb-5">
        @foreach ($widths as $width)
        <span class="font-body text-[11px] font-bold text-navy bg-gray-100 px-2.5 py-1 rounded">{{ $width['w'] }} <span class="text-gray-400 font-normal">· {{ $width['m'] }}</span></span>
        @endforeach
    </div>
    @endif
    <div class="mt-auto flex flex-col gap-2.5">
        <a href="{{ $form }}" data-product-cta class="inline-flex items-center justify-center gap-2 bg-navy hover:bg-navy/90 text-white font-body font-bold px-5 py-2.5 rounded-lg text-sm transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
            {{ $advice }}
        </a>
        @if ($details)
        <a href="{{ $url }}" class="inline-flex items-center justify-center gap-2 border border-gray-300 text-navy hover:border-navy font-body font-bold px-5 py-2.5 rounded-lg text-sm transition-colors">
            View Details
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
        </a>
        @endif
    </div>
</div>
