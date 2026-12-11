@extends('layouts.app')

@section('meta')
<meta name="description" content="Commercial laundry equipment selected around your operation — selected Electrolux Professional washers, dryers, ironers and more, with supply, commissioning and aftercare from Irish Laundry Systems.">
@endsection

@section('content')

<!-- 1. HERO -->
<style>
@keyframes eqHeroFadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
}
.eq-hero-title { animation: eqHeroFadeUp 0.7s ease forwards; }
.eq-hero-desc  { animation: eqHeroFadeUp 0.7s ease 0.2s forwards; opacity: 0; }
.eq-hero-btns  { animation: eqHeroFadeUp 0.7s ease 0.4s forwards; opacity: 0; }
@media (prefers-reduced-motion: reduce) {
    .eq-hero-title, .eq-hero-desc, .eq-hero-btns { animation: none; opacity: 1; transform: none; }
}
</style>

<section class="mobile-photo-hero relative overflow-hidden h-auto min-h-[520px] lg:h-[720px]" style="background-color:#011E41;">

    <img src="/images/pages/home/HOMEHERO2.webp" alt="Irish Laundry Systems engineering team on site"
         loading="eager" decoding="async"
         class="mobile-photo-hero__image absolute inset-0 w-full h-full object-cover scale-125"
         style="object-position: center 72%; --mobile-photo-position: center 72%;">

    {{-- Gradient overlay — same fade as the Repairs & Call-Outs hero --}}
    <div class="mobile-photo-hero__overlay absolute inset-0" style="background: linear-gradient(90deg, rgba(1,30,65,1.00) 0%, rgba(1,30,65,0.92) 30%, rgba(1,30,65,0.50) 50%, rgba(1,30,65,0.10) 65%, transparent 75%);"></div>

    <div class="mobile-photo-hero__content relative z-10 h-full flex items-center w-full py-16 lg:py-0">
        <div class="max-w-7xl 2xl:max-w-[1600px] mx-auto w-full px-4 sm:px-6 lg:px-8 2xl:px-16">
            <div style="max-width: 820px;">

                <p class="eq-hero-title font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-4">Equipment Guidance</p>

                <h1 class="eq-hero-title font-heading font-bold text-white leading-tight tracking-tight mb-6 text-2xl sm:text-4xl lg:text-5xl text-balance">
                    Commercial laundry equipment<br class="hidden lg:block"> <span class="text-[#148af4]">supplied, installed and&nbsp;supported</span>
                </h1>

                <p class="eq-hero-desc font-body text-white leading-relaxed mb-8 text-base max-w-3xl text-pretty">
                    Irish Laundry Systems supports commercial laundry sites with equipment selection,<br class="hidden lg:block"> quotation, supply, installation, rental advice and aftercare, including<br class="hidden lg:block"> Electrolux Professional laundry equipment options.
                </p>

                <div class="eq-hero-btns flex flex-col sm:flex-row gap-4">
                    <a href="#equipment-quote"
                       class="mobile-hero-cta inline-flex items-center justify-center gap-2 bg-[#148af4] hover:bg-[#0e79d8] text-white font-body font-bold px-7 py-4 rounded-md text-base transition-colors duration-200 whitespace-nowrap">
                        Request Equipment Quote
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="{{ route('contact') }}"
                       class="mobile-hero-cta inline-flex items-center justify-center gap-2 border border-white/50 hover:border-white text-white font-body font-bold px-7 py-4 rounded-md text-base transition-colors duration-200 hover:bg-white/10 whitespace-nowrap">
                        Ask About Purchase or Rental
                    </a>
                </div>

            </div>
        </div>
    </div>

</section>

<!-- 2. THIN ELECTROLUX TRUST STRIP -->
@include('components.partner-strip')

<!-- 3. INTRO / BRIDGE -->
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3 reveal reveal-left">Choosing Equipment</p>
        <div class="grid grid-cols-1 xl:grid-cols-[max-content_minmax(0,1fr)] [&_p]:text-pretty gap-8 xl:gap-8 items-center">

            <div class="reveal reveal-left">
                <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight">
                    <span class="lg:block">Choose equipment around</span> <span class="text-[#148af4] lg:block">how your laundry works</span> <span class="text-[#148af4] lg:block">and the workload it handles</span>
                </h2>
            </div>

            <div class="reveal reveal-right">
                <p class="font-body text-gray-500 text-base leading-relaxed">
                    <span class="lg:block">Irish Laundry Systems looks at the room, workload and workflow</span>
                    <span class="lg:block">before guiding the next equipment decision for your site.</span>
                    <span class="lg:block">From purchase or rental to installation, commissioning and follow-up care,</span>
                    <span class="lg:block">each step is considered around what the operation actually needs.</span>
                </p>
            </div>

        </div>
    </div>
</section>

<!-- 4. ELECTROLUX SOLUTION TEASERS -->
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">

        <div class="mb-8 reveal">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Electrolux Professional Lines</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight text-balance mb-3">
                Explore equipment lines built for <span style="color:#148af4;">different laundry needs</span>
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed max-w-none">
                <span class="sm:block">The available Electrolux Professional range includes options for high-use laundry rooms, smaller professional sites and specialist textile care.</span>
                <span class="sm:block">Irish Laundry Systems helps match the right option to the site and the next step.</span>
            </p>
        </div>
    </div>

    <div>

        @php
        // Copy and order follow the client's Equipment Hub preview (Dec 2026):
        // Generation 7000, Line 6000, myPRO Edge, Go & XL, lagoon.
        $teasers = [
            [
                'eyebrow'  => 'Electrolux Professional Lines',
                'headline' => 'Generation 7000 —<br> The Compact Power',
                'alt'      => 'Generation 7000 — The Compact Power',
                'subline'  => 'Professional laundry performance in less space.',
                'cta'      => 'Explore Compact Washers &amp; Dryers',
                'route'    => route('equipment.category', 'compact-washers-dryers'),
                // TODO: campaign artwork extracted from the client's Hub preview (963x1360) — swap for the authorised full-resolution original when ILS supplies it.
                'img'      => '/images/pages/equipment/generation-7000-compact-power-banner.webp',
                // Desktop: artwork pinned right (640px tall → ~453px wide), its left edge feathered into a matching backdrop.
                'imgClass' => 'object-contain object-center lg:object-right lg:[mask-image:linear-gradient(to_right,transparent_calc(100%-453px),#000_calc(100%-300px))]',
                // Backdrop matches the artwork's left-edge colours so the portrait image blends into the wide banner.
                'imgStyle' => 'background: linear-gradient(to bottom, #9098a0 0%, #909aa0 19%, #a1a9b0 31%, #afb7be 44%, #acb4ba 56%, #9ca4aa 69%, #939da5 75%, #9199a2 81%, #babbbf 88%, #919598 100%);',
            ],
            [
                'eyebrow'  => 'Electrolux Professional Lines',
                'headline' => 'Line 6000',
                'subline'  => 'Energy-saving options for professional laundry',
                'cta'      => 'Explore Commercial Washers',
                'route'    => route('equipment.category', 'commercial-washers'),
                'img'      => '/images/shared/Line 6000 solutions products_72dpi.webp',
                'imgClass' => 'object-[50%_90%]',
            ],
            [
                'eyebrow'  => 'Electrolux Professional Lines',
                'headline' => 'myPRO Edge, Go &amp; XL',
                'subline'  => 'Laundry equipment for regular business use, shared facilities and larger daily loads.',
                'cta'      => 'Explore myPRO Options',
                'route'    => route('equipment.category', 'semi-professional'),
                // TODO: preview uses the official myPRO Edge side-by-side artwork (not available locally) — existing myPRO family image kept until supplied.
                'img'      => '/images/pages/equipment/mypro-family.webp',
                'imgClass' => 'object-[50%_80%]',
            ],
            [
                'eyebrow'  => 'Electrolux Professional Lines',
                'headline' => 'lagoon Advanced Care',
                'subline'  => 'Specialist textile care where the fabric needs more.',
                'cta'      => 'Explore Wet Cleaning',
                'route'    => route('equipment.category', 'wet-cleaning'),
                'img'      => '/images/pages/wet-cleaning/lagoon-advanced-care-internal.webp',
            ],
        ];
        @endphp

        <div
            x-data="{
                active: 0,
                count: {{ count($teasers) }},
                timer: null,
                next()  { this.active = (this.active + 1) % this.count; this.restart(); },
                prev()  { this.active = (this.active - 1 + this.count) % this.count; this.restart(); },
                go(i)   { this.active = i; this.restart(); },
                restart() { clearInterval(this.timer); this.timer = setInterval(() => this.next(), 6000); },
            }"
            x-init="timer = setInterval(() => next(), 6000)"
            class="relative"
        >
            <div class="grid [&>*]:[grid-area:1/1] overflow-hidden">
                @foreach($teasers as $i => $t)
                <div
                    class="transition-opacity duration-500"
                    :class="active === {{ $i }} ? 'opacity-100' : 'opacity-0 pointer-events-none'"
                    @isset($t['imgStyle']) style="{{ $t['imgStyle'] }}" @endisset
                >
                    <div class="mobile-equipment-teaser relative" style="min-height:640px;">
                        <img src="{{ $t['img'] }}" alt="{{ $t['alt'] ?? strip_tags(html_entity_decode($t['headline'])) }}"
                             class="absolute inset-0 w-full h-full {{ isset($t['imgStyle']) ? '' : 'object-cover' }} {{ $t['imgClass'] ?? 'object-center' }}"
                             @isset($t['imgStyle']) style="{{ $t['imgStyle'] }}" @endisset>
                        <div class="absolute inset-0" style="background: linear-gradient(to right, rgba(1,30,65,0.92) 0%, rgba(1,30,65,0.8) 25%, rgba(1,30,65,0.55) 45%, rgba(1,30,65,0.25) 65%, rgba(1,30,65,0.06) 85%, transparent 100%);"></div>
                        <div class="relative z-10 flex items-end" style="min-height:640px;">
                            <div class="p-8 lg:p-14 max-w-2xl">
                                <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">{{ $t['eyebrow'] }}</p>
                                <h3 class="font-heading font-bold text-white text-2xl sm:text-3xl lg:text-4xl leading-tight mb-4">{!! $t['headline'] !!}</h3>
                                <p class="font-body text-white/80 text-base leading-relaxed mb-7 max-w-xl">{{ $t['subline'] }}</p>
                                <a href="{{ $t['route'] }}"
                                   class="inline-flex items-center gap-2 bg-white text-navy font-heading font-bold text-sm px-6 py-3 rounded-lg hover:bg-white/90 transition-colors tracking-wide">
                                    {!! $t['cta'] !!}
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                {{-- Prev / Next circular arrows, bottom-right --}}
                <div class="mobile-equipment-teaser-controls self-end justify-self-end z-20 flex gap-2 p-6">
                    <button @click="prev()"
                            class="w-11 h-11 rounded-full bg-white/90 hover:bg-white text-navy shadow flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </button>
                    <button @click="next()"
                            class="w-11 h-11 rounded-full bg-white/90 hover:bg-white text-navy shadow flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </button>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- 5. HIGHLIGHTED EQUIPMENT -->
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <div class="mb-10 reveal">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Highlighted Equipment</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight text-balance mb-3">
                Equipment options <span style="color:#148af4;">worth a closer look</span>
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed xl:whitespace-nowrap">
                These equipment options can help sites handle common laundry demands around output, drying performance, space and professional-grade use.
            </p>
        </div>
        @php
        $highlighted = [
            [
                'title' => 'Compact Washers &amp; Dryers',
                'text'  => 'Professional washing and drying equipment designed for frequent use in smaller laundry spaces.',
                'cta'   => 'Discover more',
                'route' => route('equipment.category', 'compact-washers-dryers'),
                // TODO: Generation 7000 washer + dryer pair extracted from the client's Hub preview (602x325) — swap for the authorised original when supplied.
                'img'   => '/images/pages/equipment/compact-washers-dryers-pair.webp',
            ],
            [
                'title' => 'High Spin Commercial Washers',
                'text'  => 'For sites that need stronger wash performance, better load handling and more control around daily laundry output.',
                'cta'   => 'View Washer Options',
                'route' => route('equipment.category', 'commercial-washers'),
                'img'   => '/images/pages/commercial-washers/WH6-27.webp',
            ],
            [
                'title' => 'Heat Pump Dryers',
                'text'  => 'For sites looking to manage drying energy use while keeping drying performance strong.',
                'cta'   => 'View Dryer Options',
                'route' => route('equipment.category', 'tumble-dryers'),
                'img'   => '/images/pages/dryers/TD6-14.webp',
            ],
            [
                'title' => 'myPRO Washers &amp; Dryers',
                'text'  => 'For regular business use, shared facilities and larger daily loads.',
                'cta'   => 'View myPRO Options',
                'route' => route('equipment.category', 'semi-professional'),
                'img'   => '/images/pages/semi-professional/mypro-hp-front.webp',
            ],
        ];
        @endphp

        <div
            x-data="{
                active: 0,
                count: {{ count($highlighted) }},
                perView: 2,
                timer: null,
                get maxIndex() { return Math.max(0, this.count - this.perView); },
                next()  { this.active = this.active >= this.maxIndex ? 0 : this.active + 1; this.restart(); },
                prev()  { this.active = this.active <= 0 ? this.maxIndex : this.active - 1; this.restart(); },
                go(i)   { this.active = Math.min(i, this.maxIndex); this.restart(); },
                restart() { clearInterval(this.timer); this.timer = setInterval(() => this.next(), 6000); },
                init() {
                    this.perView = window.innerWidth < 1024 ? 1 : 2;
                    window.addEventListener('resize', () => {
                        this.perView = window.innerWidth < 1024 ? 1 : 2;
                        if (this.active > this.maxIndex) this.active = this.maxIndex;
                    });
                    this.timer = setInterval(() => this.next(), 6000);
                },
            }"
            class="relative"
        >
            {{-- Track --}}
            <div class="overflow-hidden">
                <div class="flex transition-transform duration-500 ease-out -mx-3"
                     :style="`transform: translateX(-${active * (100 / perView)}%)`">
                    @foreach($highlighted as $i => $card)
                    <div class="flex-shrink-0 w-full lg:w-1/2 px-3">
                        <div class="grid grid-cols-1 sm:grid-cols-[160px_1fr] lg:grid-cols-[180px_1fr] gap-4 lg:gap-6 items-center bg-white border border-gray-200 rounded-xl p-6 lg:p-8 h-full" style="min-height:300px;">
                            <div class="flex items-center justify-center">
                                <img src="{{ $card['img'] }}" alt="{{ strip_tags($card['title']) }}" class="w-full {{ $card['imgClass'] ?? 'h-44 lg:h-52' }} object-contain">
                            </div>
                            <div class="flex flex-col">
                                <h3 class="font-heading font-bold text-navy text-xl leading-tight mb-3">{!! $card['title'] !!}</h3>
                                <p class="font-body text-gray-500 text-sm leading-relaxed mb-6">{{ $card['text'] }}</p>
                                <a href="{{ $card['route'] }}" class="inline-flex items-center justify-center gap-2 bg-navy hover:bg-navy/90 text-white font-body font-bold px-7 py-3 rounded-full text-sm transition-colors duration-200 w-fit">
                                    Discover more
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Dots centered + arrows bottom-right --}}
            <div class="relative mt-8 flex items-center justify-center">
                <div class="flex items-center gap-2">
                    @foreach($highlighted as $i => $card)
                    <button @click="go({{ $i }})"
                            x-show="{{ $i }} <= maxIndex"
                            :class="active === {{ $i }} ? 'bg-navy w-2.5 h-2.5' : 'bg-navy/25 hover:bg-navy/50 w-2.5 h-2.5'"
                            class="rounded-full transition-all duration-300"></button>
                    @endforeach
                </div>
                <div class="absolute right-0 flex gap-2">
                    <button @click="prev()"
                            class="w-11 h-11 rounded-full bg-gray-200 text-navy hover:bg-navy hover:text-white transition-colors flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </button>
                    <button @click="next()"
                            class="w-11 h-11 rounded-full bg-navy text-white hover:bg-navy/90 transition-colors flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. EQUIPMENT CATEGORIES -->
<section id="equipment-categories" class="py-20 lg:py-28 bg-white">
    <div class="max-w-[1560px] mx-auto px-6 sm:px-10 lg:px-20">
        <div class="mb-12 reveal">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Equipment Categories</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight text-balance mb-3">
                Browse commercial laundry equipment <span style="color:#148af4;">by category</span>
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed xl:whitespace-nowrap">
                Browse commercial laundry equipment available for quotation, supply, installation, rental discussion and ongoing support through Irish Laundry Systems.
            </p>
        </div>
        {{-- Compact Washers & Dryers first and two columns wide: 2 + 8 tiles = two full rows of 5 on desktop,
             three rows of 3 (single-width) on lg, five rows of 2 on mobile. --}}
        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">

            @foreach([
                // TODO: Generation 7000 washer + dryer pair extracted from the client's Hub preview — swap for the authorised original when supplied.
                ['title' => 'Compact Washers &amp; Dryers', 'route' => route('equipment.category', 'compact-washers-dryers'), 'img' => '/images/pages/equipment/compact-washers-dryers-pair.webp', 'double' => true],
                ['title' => 'Commercial Washers',          'route' => route('equipment.category', 'commercial-washers'),          'img' => '/images/pages/equipment/commercialwasherscard.webp'],
                ['title' => 'Barrier Washers',              'route' => route('equipment.category', 'barrier-washers'),  'img' => '/images/pages/equipment/barrierwashercards.webp'],
                ['title' => 'Tumble Dryers',                'route' => route('equipment.category', 'tumble-dryers'),    'img' => '/images/pages/equipment/tumbledryerscard.webp'],
                ['title' => 'Drying Cabinets',              'route' => route('equipment.category', 'drying-cabinets'),  'img' => '/images/shared/drying_cabinetscards.jpg'],
                ['title' => 'Hot Cylinder Ironers',         'route' => route('equipment.category', 'ironers'),          'img' => '/images/pages/equipment/hot_ciliders_ironerscards.jpg'],
                ['title' => 'Wet Cleaning',                 'route' => route('equipment.category', 'wet-cleaning'),     'img' => '/images/pages/equipment/wetcleaningcards.webp', 'pad' => 'p-0 scale-[1.15]'],
                ['title' => 'Semi-Professional',            'route' => route('equipment.category', 'semi-professional'),'img' => '/images/pages/equipment/semiprofessionalcards.webp'],
                ['title' => 'Accessories &amp; Consumables','route' => route('equipment.category', 'accessories'),      'img' => '/images/pages/equipment/accessoriesandconsumablescardimage.webp'],
            ] as $cat)
            <a href="{{ $cat['route'] }}" class="group relative rounded-xl overflow-hidden block border border-gray-100 bg-white {{ !empty($cat['double']) ? 'col-span-2 aspect-[2/1] lg:col-span-1 lg:aspect-square xl:col-span-2 xl:aspect-auto' : 'aspect-square' }}">
                <img src="{{ $cat['img'] }}" alt="{{ strip_tags($cat['title']) }}"
                     class="absolute inset-0 w-full h-full object-contain {{ $cat['pad'] ?? 'p-6' }} transition-transform duration-500 group-hover:scale-105">
                <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(1,30,65,0.90) 0%, rgba(1,30,65,0.74) 11%, rgba(1,30,65,0.52) 21%, rgba(1,30,65,0.32) 31%, rgba(1,30,65,0.18) 41%, rgba(1,30,65,0.09) 51%, rgba(1,30,65,0.04) 61%, rgba(1,30,65,0.015) 71%, transparent 80%);"></div>
                <div class="absolute inset-x-0 bottom-0 p-3 sm:p-5 xl:px-2 2xl:px-5 z-10 text-center">
                    <h3 class="font-heading font-bold text-white text-base sm:text-xl xl:text-[17px] 2xl:text-xl leading-snug">{!! $cat['title'] !!}</h3>
                </div>
            </a>
            @endforeach

        </div>
    </div>
</section>

{{-- Finishing Equipment — own section (after Categories, before Access) for full breathing room --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <div class="rounded-2xl border border-gray-200 bg-[#f7f9fc] overflow-hidden reveal">
            <div class="grid grid-cols-1 lg:grid-cols-12">

                {{-- LEFT: copy (~40%) --}}
                <div class="lg:col-span-5 p-8 lg:p-10 flex flex-col justify-center">
                    <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Finishing Equipment</p>
                    <h2 class="font-heading font-bold text-navy text-xl sm:text-2xl lg:text-3xl leading-tight text-balance mb-3">
                        Add <span style="color:#148af4;">professional finishing support</span> for daily linen and garment presentation
                    </h2>
                    <p class="font-body text-gray-500 text-sm lg:text-base leading-relaxed mb-5">
                        For care homes, nursing homes, hospitality sites and small-scale operations that need ironing tables, steam irons or hand-finishing support for linen, garments, uniforms and everyday presentation.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('equipment.category', 'finishing-equipment') }}"
                           class="inline-flex items-center justify-center gap-2 bg-[#148af4] hover:bg-blue-600 text-white font-body font-bold px-5 py-3 rounded-lg text-sm transition-colors duration-200">
                            View Finishing Equipment
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </a>
                        <a href="{{ route('contact') }}"
                           class="inline-flex items-center justify-center gap-2 border border-navy/20 hover:border-navy text-navy font-body font-bold px-5 py-3 rounded-lg text-sm transition-all duration-200">
                            Ask About Ironing Tables
                        </a>
                    </div>
                </div>

                {{-- RIGHT: finishing route cards (~60%) — TODO swap icon placeholders for real product photos --}}
                <div class="lg:col-span-7 bg-white p-6 lg:p-8 lg:border-l border-gray-200">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 h-full">
                        @foreach([
                            ['t' => 'Ironing Tables',                'b' => 'Professional ironing table support for everyday linen, garments, uniforms and smaller items that need a cleaner final finish.', 'cta' => 'View Ironing Tables',      'href' => route('equipment.category', 'finishing-equipment'), 'img' => 'FIT1.jpg'],
                            ['t' => 'Steam Irons',                   'b' => 'Flexible hand-finishing support for touch-ups, resident clothing, guest garments, uniforms and daily presentation work.',          'cta' => 'Ask About Steam Irons',    'href' => route('contact'),                       'img' => 'FSU1.jpg'],
                            ['t' => 'Presses &amp; Form Finishers',  'b' => 'Selected finishing options for shirts, garments and presentation-led laundry where a stronger, more consistent finish is needed.',  'cta' => 'Explore Finishing Options', 'href' => route('equipment.category', 'finishing-equipment'), 'img' => 'FF1.jpg'],
                        ] as $fc)
                        <div class="rounded-xl border border-gray-200 bg-white p-4 flex flex-col">
                            <div class="rounded-lg bg-white border border-gray-100 overflow-hidden h-44 mb-3 flex items-center justify-center">
                                <img src="/images/pages/finishing-equipment/{{ $fc['img'] }}" alt="{{ strip_tags($fc['t']) }}" class="w-full h-full object-contain p-1">
                            </div>
                            <h3 class="font-heading font-bold text-navy text-sm leading-snug mb-1">{!! $fc['t'] !!}</h3>
                            <p class="font-body text-gray-500 text-xs leading-snug mb-2">{{ $fc['b'] }}</p>
                            <a href="{{ $fc['href'] }}" class="inline-flex items-center gap-1 text-[#148af4] font-body font-bold text-xs hover:gap-2 transition-all">
                                {{ $fc['cta'] }}
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- 7. EQUIPMENT ACCESS & VALUE STRIP -->
<section class="relative overflow-hidden" style="background-color:#148af4; min-height:340px;">
    <div class="absolute inset-y-0 right-0 hidden lg:block" style="width:40%;">
        <img src="/images/shared/equipment-access-strip.webp" alt="ILS laundry equipment supply"
             class="w-full h-full object-cover" style="object-position: center 30%;">
        <div class="absolute inset-0" style="background: linear-gradient(to right, #148af4 0%, rgba(20,138,244,0.82) 8%, rgba(20,138,244,0.45) 28%, rgba(20,138,244,0.18) 48%, transparent 65%);"></div>
    </div>
    <div class="relative z-10 px-6 sm:px-10 lg:px-16 py-12 lg:py-16 w-full max-w-full lg:max-w-[60%]">
        <p class="font-body font-bold text-white/70 text-xs uppercase tracking-[0.22em] mb-3">Equipment Access</p>
        <h2 class="font-heading font-bold leading-tight text-balance mb-4">
            <span class="text-white text-2xl sm:text-4xl lg:text-5xl">Choose whether to</span>
            <span class="text-2xl sm:text-4xl lg:text-5xl whitespace-nowrap" style="color:#011E41;">purchase or rent</span>
            <span class="text-white text-2xl sm:text-4xl lg:text-5xl">equipment</span>
        </h2>
        <p class="font-body text-white text-base leading-relaxed mb-6 max-w-2xl">
            Whether the right decision is purchase or rental, Irish Laundry Systems can guide your site toward the equipment option that fits the room, workload, budget and support needs.
        </p>
        <div class="flex items-center flex-wrap 2xl:flex-nowrap gap-x-4 gap-y-2 mb-8">
            @foreach([
                ['src' => '/images/icons/207.png', 'style' => 'transform:scale(1.07);', 'label' => 'Outright<br>purchase'],
                ['src' => '/images/icons/home-planning-fit.png', 'style' => 'transform:scale(1.06);', 'label' => 'Rent<br>Equipment'],
                ['src' => '/images/icons/208.png', 'style' => 'transform:scale(0.75);', 'label' => 'Plan the<br>Setup'],
            ] as $feat)
            <span class="flex items-center gap-2 flex-shrink-0">
                <img src="{{ $feat['src'] }}" class="h-14 w-14 object-contain" style="{{ $feat['style'] ?? '' }}" alt="">
                <span class="font-body text-white text-sm font-bold leading-tight">{!! $feat['label'] !!}</span>
            </span>
            @endforeach
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="#equipment-quote"
               class="inline-flex items-center gap-2 bg-white text-navy font-heading font-bold text-sm px-6 py-3 rounded-lg hover:bg-white/90 transition-colors tracking-wide">
                Request Equipment Quote
            </a>
            <a href="{{ route('rental') }}"
               class="inline-flex items-center gap-2 border border-white/60 text-white font-heading font-bold text-sm px-6 py-3 rounded-lg hover:bg-white/10 transition-colors tracking-wide">
                Ask About Equipment Rental
            </a>
        </div>
    </div>
</section>

<!-- 8. INSTALLATION, COMMISSIONING & HANDOVER -->
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <div class="mb-12 reveal">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3 text-center">Installation &amp; Handover</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight text-balance mb-3 text-center">
                Prepare new laundry equipment for <span style="color:#148af4;">daily use with less disruption</span>
            </h2>
            <p class="font-body text-gray-500 text-base mb-2 leading-relaxed text-center mx-auto xl:whitespace-nowrap">
                Irish Laundry Systems supports site review, installation, commissioning and handover,<br class="hidden lg:block"> so selected equipment is ready for your team and daily operation.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-20">
            @foreach([
                ['title' => 'Review the site',          'text' => 'Look at the room, access, utilities, workload, staff flow and current laundry demand.',                 'ic' => '126'],
                ['title' => 'Confirm the equipment',    'text' => 'Match the equipment category, capacity and purchase or rental fit to the site and laundry demand.',     'ic' => '125'],
                ['title' => 'Supply and commission',    'text' => 'Arrange equipment supply, positioning, installation, commissioning and test cycles.',    'ic' => '209'],
                ['title' => 'Handover and next steps',  'text' => 'Give the site clearer guidance on use, support options and follow-up care.',               'ic' => '128'],
            ] as $i => $step)
            <div class="flex flex-col items-center text-center relative">
                @if($i < 3)
                <div class="hidden lg:block absolute -right-[3.125rem] top-[3.375rem] text-[#148af4]">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </div>
                @endif
                <div class="w-full flex justify-center items-center mb-4" style="height:8rem;">
                    <img src="/images/icons/{{ $step['ic'] }}.png" alt=""
                         style="width:7rem;height:7rem;filter:brightness(0) saturate(100%) invert(35%) sepia(96%) saturate(1500%) hue-rotate(196deg) brightness(103%);">
                </div>
                <h3 class="font-heading font-bold text-navy text-sm lg:text-base mb-1">{{ $step['title'] }}</h3>
                <p class="font-body text-gray-500 text-sm leading-relaxed">{{ $step['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 9. SUPPORT AFTER INSTALLATION -->
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">

        <div class="mb-8">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">After Installation</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight text-balance mb-3">
                Keep the <span style="color:#148af4;">next support step clear</span> after installation
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed xl:whitespace-nowrap">
                Once equipment is in place, Irish Laundry Systems can help your site choose the right follow-up support, from planned maintenance to call-out support and aftercare.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">

            @foreach([
                [
                    'title'  => 'Repairs &amp; Call-Outs',
                    'text'   => 'Engineering support when faults or breakdowns put laundry output, linen availability or daily routines under pressure.',
                    'cta'    => 'Request Call-Out',
                    'route'  => route('repairs'),
                    'img'    => '/images/shared/repairs-callouts.webp',
                    'pos'    => 'center 40%',
                ],
                [
                    'title'  => 'Preventive Maintenance',
                    'text'   => 'For sites that need planned visits, fewer reactive maintenance decisions and better control around essential laundry equipment.',
                    'cta'    => 'View Contracts',
                    'route'  => route('service-contracts'),
                    'img'    => '/images/shared/service-contracts-hero.webp',
                    'pos'    => '88% 35%',
                ],
                [
                    'title'  => 'Equipment Rental',
                    'text'   => 'For selected equipment where lower upfront cost and included support make sense.',
                    'cta'    => 'See Equipment Rental',
                    'route'  => route('rental'),
                    'img'    => '/images/shared/td6-11-multihousing-room-front.webp',
                    'pos'    => '66% center',
                ],
                [
                    'title'  => 'Support &amp; Aftercare',
                    'text'   => 'For service history, genuine parts access where applicable and clearer repair, rental or replacement decisions after installation or inspection.',
                    'cta'    => 'Explore Support Options',
                    'route'  => route('parts-aftercare'),
                    'img'    => '/images/shared/services-overview-hero-portrait.jpg',
                    'pos'    => 'center center',
                ],
            ] as $card)
            <a href="{{ $card['route'] }}"
               class="mobile-support-card group relative overflow-hidden rounded-2xl block"
               style="height:400px;">
                <img src="{{ $card['img'] }}" alt="{{ strip_tags($card['title']) }}"
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                     style="object-position: {{ $card['pos'] }};">
                {{-- Default gradient --}}
                <div class="absolute inset-0 transition-opacity duration-300 group-hover:opacity-0"
                     style="background: linear-gradient(to top, rgba(1,30,65,0.92) 0%, rgba(1,30,65,0.4) 45%, rgba(1,30,65,0.05) 75%, transparent 100%);"></div>
                {{-- Hover overlay --}}
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                     style="background: rgba(1,30,65,0.88);"></div>
                {{-- Content --}}
                <div class="absolute inset-0 p-6 flex flex-col justify-end z-10">
                    <div class="max-h-0 overflow-hidden opacity-0 group-hover:max-h-40 group-hover:opacity-100 transition-all duration-500 mb-4">
                        <p class="font-body text-white/80 text-sm leading-relaxed">{!! $card['text'] !!}</p>
                    </div>
                    <h3 class="font-heading font-bold text-white text-xl leading-tight mb-4">{!! $card['title'] !!}</h3>
                    <div class="flex justify-end">
                        <span class="inline-flex items-center gap-2 bg-white/15 group-hover:bg-orange border border-white/30 group-hover:border-orange text-white font-body font-bold text-xs uppercase tracking-wide px-4 py-2.5 rounded-full transition-colors duration-200">
                            {!! $card['cta'] !!}
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </span>
                    </div>
                </div>
            </a>
            @endforeach

        </div>
    </div>
</section>

<!-- 10. EQUIPMENT FOR DIFFERENT LAUNDRY ENVIRONMENTS -->
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">

        <div class="text-center mb-10 reveal">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Site Fit</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight text-balance mb-3">
                Match equipment to the way <span style="color:#148af4;">each laundry room works</span>
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed max-w-4xl mx-auto">
                <span class="lg:block">A hotel, care facility, healthcare site, commercial laundry and shared-use laundry room may each need</span>
                <span class="lg:block">a different balance of capacity, hygiene flow, drying performance, finishing, space and support.</span>
            </p>
        </div>

        @php
        $environments = [
            ['env' => 'Healthcare',                      'route' => route('sectors.healthcare'),   'img' => '/images/pages/sectors/healthcarehero.webp',                'pos' => '75% center'],
            ['env' => 'Care Facilities',                 'route' => route('sectors.care'),         'img' => '/images/pages/sectors/carefacilitiesheroimage.webp',   'pos' => '75% center'],
            ['env' => 'Hospitality',                     'route' => route('sectors.hospitality'),  'img' => '/images/pages/sectors/hospitallityhero.webp',           'pos' => '75% center'],
            ['env' => 'Commercial &amp; Industrial',     'route' => route('sectors.commercial'),   'img' => '/images/pages/sectors/Heavy-DutyandHigh-volume.webp'],
            ['env' => 'Multi Housing',                   'route' => route('sectors'),              'img' => '/images/pages/sectors/selfservice.webp'],
        ];
        @endphp

        <div
            x-data="{
                active: 0,
                count: {{ count($environments) }},
                perView: 4,
                timer: null,
                get maxIndex() { return Math.max(0, this.count - this.perView); },
                next()  { this.active = this.active >= this.maxIndex ? 0 : this.active + 1; this.restart(); },
                prev()  { this.active = this.active <= 0 ? this.maxIndex : this.active - 1; this.restart(); },
                go(i)   { this.active = Math.min(i, this.maxIndex); this.restart(); },
                restart() { clearInterval(this.timer); this.timer = setInterval(() => this.next(), 6000); },
                init() {
                    const calc = () => { this.perView = window.innerWidth < 640 ? 1 : (window.innerWidth < 1280 ? 2 : 4); if (this.active > this.maxIndex) this.active = this.maxIndex; };
                    calc();
                    window.addEventListener('resize', calc);
                    this.timer = setInterval(() => this.next(), 6000);
                },
            }"
            class="relative"
        >
            <div class="overflow-hidden">
                <div class="flex transition-transform duration-500 ease-out -mx-3"
                     :style="`transform: translateX(-${active * (100 / perView)}%)`">
                    @foreach($environments as $i => $env)
                    <div class="flex-shrink-0 w-full sm:w-1/2 xl:w-1/4 px-3">
                        <div class="flex flex-col items-center text-center">
                            <a href="{{ $env['route'] }}" class="block w-full overflow-hidden rounded-sm mb-5">
                                <img src="{{ $env['img'] }}" alt="{{ strip_tags($env['env']) }}"
                                     class="mobile-sector-carousel-image w-full object-cover transition-transform duration-500 hover:scale-105" style="height:320px; object-position: {{ $env['pos'] ?? 'center' }};">
                            </a>
                            <h3 class="font-heading font-bold text-navy text-xl mb-4">{!! $env['env'] !!}</h3>
                            <a href="{{ $env['route'] }}"
                               class="inline-flex items-center justify-center bg-navy hover:bg-navy/90 text-white font-body font-bold px-7 py-3 rounded-full text-sm transition-colors duration-200">
                                Discover more
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Dots centered + arrows bottom-right --}}
            <div class="relative mt-10 flex items-center justify-center">
                <div class="flex items-center gap-2">
                    <template x-for="i in (maxIndex + 1)" :key="i">
                        <button @click="go(i - 1)"
                                :class="active === (i - 1) ? 'bg-navy w-2.5 h-2.5' : 'bg-navy/25 hover:bg-navy/50 w-2.5 h-2.5'"
                                class="rounded-full transition-all duration-300"></button>
                    </template>
                </div>
                <div class="absolute right-0 flex gap-2">
                    <button @click="prev()"
                            class="w-11 h-11 rounded-full bg-navy text-white hover:bg-navy/90 transition-colors flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </button>
                    <button @click="next()"
                            class="w-11 h-11 rounded-full bg-navy text-white hover:bg-navy/90 transition-colors flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </button>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 11. TRUSTED BY / CLIENT LOGO STRIP -->
@include('components.proof-bar')

<!-- 12. EQUIPMENT FAQs -->
@include('components.faq', [
    'eyebrow' => 'Equipment FAQs',
    'heading' => 'Questions before choosing <span style="color:#148af4;">commercial laundry equipment</span>',
    'faqs' => [
        ['question' => 'What equipment categories do you supply?',           'answer' => 'Irish Laundry Systems supplies selected Electrolux Professional commercial laundry equipment, including compact washers and dryers, commercial washers, barrier washers, tumble dryers, drying cabinets, hot cylinder ironers, wet cleaning equipment, semi-professional equipment and accessories or consumables where suitable.'],
        ['question' => 'Can you help choose the right equipment size?',       'answer' => 'Yes. Irish Laundry Systems can review the room, workload, daily laundry demand, access, utilities and support needs before recommending the right equipment option.'],
        ['question' => 'Do you only supply Electrolux Professional equipment?', 'answer' => 'Irish Laundry Systems supplies selected Electrolux Professional equipment. The team can also review existing mixed-brand laundry rooms where service, maintenance or support is needed.'],
        ['question' => 'Is installation included with equipment supply?',     'answer' => 'Equipment proposals can include delivery, installation and commissioning. Irish Laundry Systems will confirm the agreed scope in the quote, including any additional site works that may need to be handled separately.'],
        ['question' => 'Can new equipment be rented?',                        'answer' => 'Rental may be available where the selected Electrolux Professional equipment range, site requirements and agreement terms are a good fit. Rental has a minimum term of 3 years.'],
        ['question' => 'Can equipment be purchased outright?',                'answer' => 'Yes. Outright purchase is available for sites that want full ownership of the equipment from day one.'],
        ['question' => 'Do new machines include warranty?',                   'answer' => 'New equipment purchases include a 12-month parts warranty. Service, maintenance or follow-up support can be discussed separately.'],
        ['question' => 'Can you support the equipment after installation?',   'answer' => 'Yes. Irish Laundry Systems can discuss Preventive Maintenance Contracts, Repairs & Call-Outs and Support & Aftercare options depending on the equipment and site needs.'],
        ['question' => 'Can you review an existing laundry room?',            'answer' => 'Yes. Irish Laundry Systems can review an existing laundry room and advise whether replacement equipment, rental, maintenance or service support is the right next step.'],
        ['question' => 'What is the best next step?',                         'answer' => 'Request an Equipment Quote or Talk to Our Team. Share the site type, equipment need, current laundry setup and whether you are considering purchase or rental.'],
    ],
])

<!-- 13. FINAL EQUIPMENT QUOTE FORM -->
<div id="equipment-quote"></div>
@include('components.cta-downtime-form', [
    'pageSource'  => 'equipment_cta',
    'eyebrow'     => 'Request Equipment Advice',
    'heading'     => 'Talk to the team before<br class="hidden lg:block"> you <span style="color:#148af4;">buy or rent</span><br class="hidden lg:block"> laundry equipment',
    'body'        => 'Tell us about your site, workload, room and budget pressure. Irish Laundry Systems will guide you toward the right equipment quote, purchase option, rental discussion or aftercare support.',
    'formTitle'   => 'Request Equipment Advice',
    'formIntro'   => 'Share the details that help direct the enquiry properly.',
    'buttonText'  => 'Request Equipment Advice',
])

@endsection
