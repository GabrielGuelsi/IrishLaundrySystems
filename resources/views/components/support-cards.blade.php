{{--
    The four service cards (repairs, maintenance, rental, aftercare) on the sector and equipment pages:
    a photo with the title and button; the text slides up on hover.

    cards       title, text, cta, route, img, pos (object-position of the photo)
    height      classes for the card height; without it the card is 400px high
    button      alignment of the button's text and arrow
--}}
@props(['cards', 'height' => null, 'button' => 'items-center'])
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
    @foreach($cards as $card)
    <a href="{{ $card['route'] }}"
       class="mobile-support-card group relative overflow-hidden rounded-2xl block{{ $height ? ' '.$height : '' }}"
       @unless ($height) style="height:400px;" @endunless>
        <img src="{{ $card['img'] }}" alt="{{ strip_tags(html_entity_decode($card['title'])) }}"
             class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
             style="object-position: {{ $card['pos'] }};" loading="lazy" decoding="async">
        <div class="absolute inset-0 transition-opacity duration-300 group-hover:opacity-0"
             style="background: linear-gradient(to top, rgba(1,30,65,0.92) 0%, rgba(1,30,65,0.4) 45%, rgba(1,30,65,0.05) 75%, transparent 100%);"></div>
        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
             style="background: rgba(1,30,65,0.88);"></div>
        <div class="absolute inset-0 p-6 flex flex-col justify-end z-10">
            {{-- Description (slides up on hover) --}}
            <div class="max-h-0 overflow-hidden opacity-0 group-hover:max-h-40 group-hover:opacity-100 transition-all duration-500 mb-4">
                <p class="font-body text-white/80 text-sm leading-relaxed">{!! $card['text'] !!}</p>
            </div>
            <h3 class="font-heading font-bold text-white text-xl leading-tight mb-4">{!! $card['title'] !!}</h3>
            <div class="flex justify-end">
                <span class="inline-flex {{ $button }} gap-2 bg-white/15 group-hover:bg-orange border border-white/30 group-hover:border-orange text-white font-body font-bold text-xs uppercase tracking-wide px-4 py-2.5 rounded-full transition-colors duration-200">
                    {!! $card['cta'] !!}
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </span>
            </div>
        </div>
    </a>
    @endforeach
</div>
