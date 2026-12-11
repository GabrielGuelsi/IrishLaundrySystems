@extends('layouts.app')

@section('pageTitle', 'Compact Commercial Washers & Dryers Ireland | ILS')

@section('meta')
<meta name="description" content="Compact commercial washing machines and tumble dryers from Electrolux Professional Generation 7000. Explore under-counter options, installation and support in Ireland.">
@endsection

@section('content')

@php
    $img = '/images/pages/compact-washers-dryers/';
@endphp

{{-- 1. HERO --}}
<section class="mobile-photo-hero relative overflow-hidden flex flex-col lg:!h-[720px]" style="--mobile-photo-position: center 62%; height:auto; min-height:560px; background-color:#011E41;">
    {{-- TODO: replace with ILS original — Compact Power campaign image extracted from the 04 Dec 2026 design-review HTML; confirm the authorised full-resolution file. --}}
    <img src="{{ $img }}compact-power-hero-stacked.webp" alt="Electrolux Professional Compact Power stacked washer and dryer"
         class="mobile-photo-hero__image absolute inset-y-0 right-0 w-full lg:w-[54%] h-full object-cover" style="object-position: center 58%;">
    <div class="mobile-photo-hero__overlay absolute inset-0" style="background: linear-gradient(90deg, #011E41 0%, #011E41 46%, rgba(1,30,65,0.7) 52%, rgba(1,30,65,0.25) 62%, transparent 74%);"></div>
    <div class="relative z-10 flex-1 flex items-center w-full">
        <div class="mobile-photo-hero__content w-full max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20 py-16 sm:py-20 lg:py-32">
            <div class="flex-1 reveal reveal-left max-w-3xl lg:max-w-[62%]">
                <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Electrolux Professional · Generation 7000</p>
                <h1 class="font-heading font-bold text-white text-2xl sm:text-4xl lg:text-[2rem] xl:text-[2.1rem] 2xl:text-[2.5rem] leading-tight mb-6">
                    <span class="sm:block">Compact commercial washers &amp; dryers</span>
                    <span class="sm:block" style="color:#148af4;">for smaller spaces</span>
                </h1>
                <p class="font-body text-white/80 text-base leading-relaxed mb-8 max-w-2xl text-pretty">
                    Explore The Compact Power range from Electrolux Professional, with professional washing and drying performance in a compact footprint. Supplied, installed and supported by Irish Laundry Systems.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#compact-form"
                       class="inline-flex items-center justify-center gap-2 bg-[#148af4] hover:bg-blue-600 text-white font-body font-bold px-8 py-4 rounded-lg text-base transition-colors duration-200">
                        Request Equipment Advice
                    </a>
                    <a href="#compact-range"
                       class="inline-flex items-center justify-center gap-2 border-2 border-white hover:border-white/70 text-white font-body font-bold px-8 py-4 rounded-lg text-base transition-colors duration-200 hover:bg-white/10">
                        View Equipment Range
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. UNIVERSAL THIN ELECTROLUX TRUST STRIP --}}
@include('components.partner-strip')

{{-- 3. INTRO / BRIDGE --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3 reveal reveal-left">Compact Washers &amp; Dryers</p>
        <div class="grid grid-cols-1 xl:grid-cols-[max-content_minmax(0,1fr)] [&_p]:text-pretty gap-8 xl:gap-8 items-center">

            <div class="reveal reveal-left">
                <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight">
                    <span class="sm:block">Choose your laundry setup</span>
                    <span class="sm:block" style="color:#148af4;">around daily loads</span>
                    <span class="sm:block" style="color:#148af4;">and available space</span>
                </h2>
            </div>

            <div class="reveal reveal-right">
                <p class="font-body text-gray-500 text-base leading-relaxed">
                    Start with what needs washing and drying each day. Load sizes, room layout and utility connections help determine the right combination of professional equipment for your site.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- 4. LIFE-CYCLE COST + FINANCIAL PERFORMANCE --}}
<section class="py-20 lg:py-28 bg-white border-t border-gray-100 overflow-x-hidden">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">

        <div class="reveal mb-12 lg:mb-14">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Life-Cycle Cost</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight mb-5">
                Compare purchase price with <span style="color:#148af4;">lifetime operating cost</span>
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed">
                Water, energy and detergent use shape the cost of running washers and dryers over time.
            </p>
        </div>

        {{-- Washer image + iceberg infographic --}}
        <div class="reveal grid grid-cols-1 lg:grid-cols-[380px_1fr] gap-10 lg:gap-12 items-center">

            <div class="flex items-center justify-center" style="height: 420px;">
                <img src="{{ $img }}WP7-washer.webp" alt="Compact Power washer, manufacturer range illustration" class="max-h-full w-auto object-contain" loading="lazy" decoding="async">
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] gap-y-10 gap-x-5 items-center">

                <div class="order-2 lg:order-1 flex flex-col lg:text-right lg:items-end gap-8">
                    <div class="bg-[#eaf4fc] rounded-lg p-6 lg:max-w-[250px]">
                        <h3 class="font-heading font-bold text-navy text-xl leading-tight mb-3">A smaller lifetime cost profile</h3>
                        <p class="font-body text-navy/70 text-sm leading-relaxed">
                            Daily resource use matters over the working life of equipment. Choose the wash and dry combination around your site.
                        </p>
                    </div>
                </div>

                <div class="order-1 lg:order-2 flex justify-center">
                    <img src="{{ $img }}compact-power-iceberg.webp" alt="Official Electrolux Compact Power iceberg illustration" class="w-48 sm:w-56 h-auto lg:h-[440px] lg:w-auto" loading="lazy" decoding="async">
                </div>

                <div class="order-3 lg:order-3 flex flex-col gap-8">
                    <div>
                        <div class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-none">10%</div>
                        <div class="font-body font-semibold text-navy text-sm mt-1">Purchase price</div>
                    </div>
                    <div class="border border-dotted border-gray-400 rounded-lg p-6 lg:max-w-[300px]">
                        <div class="font-heading font-bold text-navy text-4xl sm:text-5xl lg:text-6xl leading-none">90%</div>
                        <div class="font-body font-semibold text-navy text-sm mt-1 mb-3">Illustrative operating costs</div>
                        <p class="font-body font-semibold text-navy text-sm mb-3">Water · Energy · Detergent</p>
                        <p class="font-body text-navy/60 text-xs leading-relaxed">Manufacturer illustration, not a site-specific forecast. Actual costs depend on usage, tariffs, maintenance and configuration.</p>
                    </div>
                </div>

            </div>
        </div>

        {{-- Financial Performance — five cards (manufacturer-reported figures) --}}
        <h3 class="font-heading font-bold text-navy text-xl lg:text-2xl leading-snug mt-16 lg:mt-20 mb-6 reveal">
            Financial Performance — <span style="color:#148af4;">savings across washing and drying</span>
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-5 reveal">
            @foreach([
                ['scope' => 'Washer',          'qual' => 'Up to',          'stat' => '10 litres',      'title' => 'Water Savings',             'body' => 'Less water per wash through optimised wash design.',     'note' => 'Compared with Line 6000.', 'd' => 'M12 2C9 7 5 10 5 15a7 7 0 0 0 14 0c0-5-4-8-7-13Z M8 15a4 4 0 0 0 4 4'],
                ['scope' => 'Washer → Dryer',  'qual' => 'Up to',          'stat' => '15%',            'title' => 'Lower Drying Energy',       'body' => 'Better extraction can reduce energy needed in drying.',  'note' => 'Compared with Line 6000.', 'd' => 'm13 2-9 12h7l-1 8 10-12h-7l1-8Z'],
                ['scope' => 'Dryer',           'qual' => 'Up to',          'stat' => '65%',            'title' => 'Heat Pump Energy Savings',  'body' => 'Lower drying energy use with a heat pump dryer.',        'note' => 'Compared with vented dryers.', 'd' => 'M12 3v18M4 8l16 8M4 16l16-8M9 5l3 3 3-3M9 19l3-3 3 3'],
                ['scope' => 'Dryer',           'qual' => 'Up to',          'stat' => '8%',             'title' => 'Additional Energy Savings', 'body' => 'Load Intelligence and EcoProgram optimise drying.',      'note' => 'Heat pump dryer, with Load Intelligence and EcoProgram.', 'd' => 'M12 4a8 8 0 1 0 0 16a8 8 0 1 0 0-16Z m0 3 0 5 4 2M4 4l3 1M20 20l-3-1'],
                ['scope' => 'Range',           'qual' => 'Engineered for', 'stat' => '40,000 cycles',  'title' => 'Long-Term Investment',      'body' => 'Professional design built for frequent use.',            'note' => 'Design target, not a lifetime or warranty guarantee.', 'd' => 'M20 11a8 8 0 1 1-3-6M20 3v6h-6 m-5 3 2 2 4-5'],
            ] as $m)
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm flex flex-col {{ $loop->last ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                <div class="flex items-center gap-3 mb-4">
                    <span class="flex items-center justify-center w-11 h-11 rounded-xl bg-[#148af4]/10 flex-shrink-0">
                        <svg class="w-6 h-6 text-[#148af4]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $m['d'] }}"/></svg>
                    </span>
                    <span class="font-body font-bold text-[10px] uppercase tracking-[0.12em] text-navy/60">{{ $m['scope'] }}</span>
                </div>
                <span class="font-body font-bold text-navy text-sm leading-none mb-1">{{ $m['qual'] }}</span>
                <div class="font-heading font-bold text-[#148af4] {{ strlen($m['stat']) > 9 ? 'text-[1.6rem] xl:text-[1.4rem] 2xl:text-[1.8rem]' : 'text-[1.8225rem] xl:text-[2.1rem]' }} leading-none tracking-tight whitespace-nowrap mb-3">{{ $m['stat'] }}</div>
                <h4 class="font-heading font-bold text-navy text-base leading-snug mb-1.5">{{ $m['title'] }}</h4>
                <p class="font-body text-gray-500 text-sm leading-relaxed">{{ $m['body'] }}</p>
                <p class="font-body text-gray-400 text-xs leading-snug mt-auto pt-3">{{ $m['note'] }}</p>
            </div>
            @endforeach
        </div>

        <p class="font-body text-gray-400 text-xs leading-relaxed mt-6 max-w-5xl">
            Manufacturer-reported figures, not guaranteed site savings. The comparisons use different baselines and must not be added together. Actual results vary by load, programme and configuration. 40,000 cycles is a design-life claim, not a warranty.
        </p>
    </div>
</section>

{{-- 5. OnE CONNECTED (range-level) --}}
@include('components.one-connected-strip', ['ctaLabel' => 'Ask About Connected Equipment', 'ctaHref' => '#compact-form'])

{{-- 6. TECHNICAL INFORMATION — five cards + Operator Comfort --}}
<section class="py-20 lg:py-28 bg-gray-50">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">

        <div class="mb-10 reveal">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Technical Information</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight mb-3">
                Technology that supports <span style="color:#148af4;">efficient daily use</span>
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed max-w-4xl">
                Adaptive Cycle Process adjusts resources to the wash load; intelligent drying controls help optimise the drying cycle.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            @foreach([
                // TODO: replace with ILS original 0O3A9746_rit.webp (current file is the PREVIEW montage crop).
                ['img' => $img.'PREVIEW_0O3A9746_rit.webp', 'fit' => 'object-cover', 'alt' => 'Hand operating the patented dual door handle of a Generation 7000 washer', 'scope' => 'Washers', 'title' => 'Patented Dual Door Handle', 'sub' => 'Easier access. Less effort.', 'copy' => 'Designed for comfortable use by both left- and right-handed operators, the patented door handle makes everyday loading and unloading easier.'],
                // TODO: replace with ILS-confirmed official washer drum photograph (current image is illustrative, extracted from the design-review HTML).
                ['img' => $img.'flowdrum-drum-detail.webp', 'fit' => 'object-cover', 'alt' => 'Electrolux Professional laundry drum detail (illustrative)', 'scope' => 'Washers', 'title' => 'FlowDrum™ Design', 'sub' => null, 'copy' => 'Optimised water flow supports effective cleaning. Load-based water and compatible dosing control help avoid unnecessary resource use.'],
                ['img' => $img.'WP7-washer.webp', 'fit' => 'object-contain p-4', 'alt' => 'Compact Power washer', 'scope' => 'Washers', 'title' => 'Xtracta40™ Technology', 'sub' => null, 'copy' => 'High-spin extraction removes more moisture before drying, helping reduce the work required in the dryer.'],
                ['img' => $img.'univibe-interface.webp', 'fit' => 'object-contain p-6', 'alt' => 'UniVibe programme interface, illustrative control image', 'scope' => 'Washers & Dryers', 'title' => 'Adaptive Cycle Process', 'sub' => null, 'copy' => 'Wash programmes adjust water and compatible detergent dosing to the load. Intelligent drying controls adapt to the load, with EcoProgram on the compatible heat pump model.'],
                ['img' => $img.'univibe-operator.webp', 'fit' => 'object-cover', 'alt' => 'Operator using the UniVibe touchscreen on a Compact Power washer', 'scope' => 'Washers & Dryers', 'title' => 'UniVibe', 'sub' => null, 'copy' => 'A consistent touchscreen and clear programme selection support easier everyday operation across washers and dryers.'],
            ] as $card)
            <div class="bg-white rounded-2xl overflow-hidden flex flex-col border border-gray-100 shadow-sm {{ $loop->last ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                <div class="aspect-[4/3] bg-[#f3f6fb] overflow-hidden">
                    <img src="{{ $card['img'] }}" alt="{{ $card['alt'] }}" class="w-full h-full {{ $card['fit'] }}" loading="lazy" decoding="async">
                </div>
                <div class="p-6 flex flex-col">
                    <p class="font-body font-bold text-[#148af4] text-[10px] uppercase tracking-[0.16em] mb-2">{{ $card['scope'] }}</p>
                    <h3 class="font-heading font-bold text-navy text-base leading-snug mb-1.5">{{ $card['title'] }}</h3>
                    @if($card['sub'])
                    <p class="font-body font-bold text-navy/80 text-sm mb-1.5">{{ $card['sub'] }}</p>
                    @endif
                    <p class="font-body text-gray-500 text-sm leading-relaxed">{{ $card['copy'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Operator Comfort — within Technical Information, not a sixth card --}}
        <div class="mt-6 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 lg:p-8 grid grid-cols-1 md:grid-cols-[auto_minmax(0,1fr)_minmax(0,1.4fr)] gap-6 md:gap-10 items-center reveal">
            <img src="/images/icons/ergocertnew.png" alt="ERGOCERT — Ergonomics Certifying Institute" class="h-24 w-auto object-contain">
            <div>
                <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-2">Operator Comfort</p>
                <h3 class="font-heading font-bold text-navy text-xl lg:text-2xl leading-snug">Designed around the people who use it</h3>
            </div>
            <p class="font-body text-gray-500 text-base leading-relaxed">
                <strong class="text-navy">5-Star ErgoCert® ergonomics.</strong> Balanced door design and accessible controls support comfortable loading and everyday operation.
            </p>
        </div>
    </div>
</section>

{{-- 7. DOSING & LAUNDRY CONTROL — automatic dosing on compatible washers only --}}
<section class="py-20 lg:py-28 bg-white border-t border-gray-100">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">

        <div class="mb-10 reveal">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Dosing &amp; Laundry Control</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight mb-3">
                Control detergent use and spend <span style="color:#148af4;">with automatic dosing</span>
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed">
                Match the dosing arrangement to the washer and its daily loads, with integrated UniVibe dosing control.
            </p>
        </div>

        @php
        $dosingProducts = [
            [
                'name'  => 'DoSave',
                'tag'   => 'DoSave · UniVibe',
                'label' => 'Programmable dosing support',
                'body'  => 'Peristaltic pump technology for controlled detergent delivery, with compatible UniVibe washer configuration.',
                'img'   => '/images/shared/DOSAVEEQUIP.webp',
                'alt'   => 'Manufacturer dosing cabinet illustration; not a specific pump model',
                'scene' => '/images/pages/accessories/DOSAVE.jpg',
            ],
            [
                'name'  => 'JetSave',
                'tag'   => 'JetSave · UniVibe',
                'label' => 'Lower-maintenance dosing control',
                'body'  => 'Water-powered pump technology, without squeeze tubes to replace.',
                'img'   => '/images/shared/JetsaveEQUIP.webp',
                'alt'   => 'Manufacturer dosing cabinet illustration; not a specific pump model',
                'scene' => '/images/pages/accessories/JETSAVE.webp',
            ],
            [
                'name'  => 'Intelligent Dosing',
                'tag'   => 'Intelligent Dosing · UniVibe',
                'label' => 'Detergent matched to the load',
                'body'  => 'Optional load-based dosing control through UniVibe with compatible dosing equipment.',
                'img'   => $img.'univibe-control.webp',
                'alt'   => 'UniVibe control',
                'scene' => $img.'univibe-operator.webp',
            ],
        ];
        @endphp

        <div
            x-data="{
                active: 0,
                count: {{ count($dosingProducts) }},
                timer: null,
                next()  { this.active = (this.active + 1) % this.count; this.restart(); },
                prev()  { this.active = (this.active - 1 + this.count) % this.count; this.restart(); },
                go(i)   { this.active = i; this.restart(); },
                restart() { clearInterval(this.timer); this.timer = setInterval(() => this.next(), 5000); },
            }"
            x-init="timer = setInterval(() => next(), 5000)"
            class="relative reveal"
        >
            <div class="grid [&>*]:[grid-area:1/1]">
                @foreach($dosingProducts as $i => $p)
                <div class="transition-opacity duration-500"
                     :class="active === {{ $i }} ? 'opacity-100' : 'opacity-0 pointer-events-none'">
                    <div class="grid grid-cols-1 lg:grid-cols-12" style="min-height:340px;">

                        <div class="lg:col-span-3 overflow-hidden pt-8 lg:pt-10" style="align-self:start;">
                            <img src="{{ $p['scene'] }}" alt="Electrolux Professional laundry equipment"
                                 class="w-full object-cover object-center" style="height:260px;" loading="lazy" decoding="async">
                        </div>

                        <div class="lg:col-span-9 flex flex-col justify-between p-6 sm:p-8 lg:p-10">
                            <div class="flex gap-1 border-b border-gray-100 mb-6 overflow-x-auto">
                                @foreach($dosingProducts as $j => $tab)
                                <button type="button" @click="go({{ $j }})"
                                        :class="active === {{ $j }} ? 'border-b-2 border-navy text-navy font-bold' : 'text-gray-400 hover:text-navy'"
                                        class="font-heading text-sm pb-3 pr-6 transition-colors whitespace-nowrap">
                                    {{ $tab['name'] }}
                                </button>
                                @endforeach
                            </div>

                            <div class="flex flex-col sm:flex-row gap-6 items-start flex-1">
                                <div class="flex-1">
                                    <p class="font-body font-bold text-navy/50 text-xs uppercase tracking-[0.16em] mb-2">{{ $p['tag'] }}</p>
                                    <p class="font-body font-bold text-[#148af4] text-sm mb-2">{{ $p['label'] }}</p>
                                    <p class="font-body text-gray-600 text-base leading-relaxed mb-4">{{ $p['body'] }}</p>
                                    <p class="font-body text-gray-400 text-xs leading-relaxed">Compatible washer configuration and dosing equipment required.</p>
                                </div>
                                <div class="flex-shrink-0 w-full max-w-[200px] sm:max-w-none sm:w-48 lg:w-64 mx-auto flex items-center justify-center">
                                    <img src="{{ $p['img'] }}" alt="{{ $p['alt'] }}" class="w-full h-auto max-h-[260px] object-contain" loading="lazy" decoding="async">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

            <button type="button" @click="prev()" aria-label="Previous dosing option"
                    class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-2 lg:-translate-x-14 w-10 h-10 rounded-full bg-white border border-navy/15 shadow text-navy hover:bg-navy hover:text-white transition-colors flex items-center justify-center z-10">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </button>
            <button type="button" @click="next()" aria-label="Next dosing option"
                    class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-2 lg:translate-x-14 w-10 h-10 rounded-full bg-white border border-navy/15 shadow text-navy hover:bg-navy hover:text-white transition-colors flex items-center justify-center z-10">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            </button>

            <div class="flex items-center justify-center gap-2 mt-3">
                @foreach($dosingProducts as $i => $p)
                <button type="button" @click="go({{ $i }})" aria-label="Show {{ $p['name'] }}"
                        :class="active === {{ $i }} ? 'bg-[#148af4] w-6' : 'bg-navy/20 hover:bg-navy/40 w-2'"
                        class="h-2 rounded-full transition-all duration-300"></button>
                @endforeach
            </div>
        </div>

        <div class="mt-4 text-center">
            <a href="#compact-form"
               class="inline-flex items-center gap-2 bg-navy hover:bg-navy/90 text-white font-body font-bold px-8 py-4 rounded-lg text-sm transition-colors duration-200">
                Ask About Dosing Systems
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- 8. EQUIPMENT RENTAL STRIP — navy strip; the clean range lineup is shown whole (no overlay), per the brief --}}
<section class="relative overflow-hidden" style="background-color:#011E41;">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20 py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr] gap-10 lg:gap-14 items-center">
        <div>
            <p class="font-body font-bold text-white/70 text-xs uppercase tracking-[0.22em] mb-3">Equipment Rental</p>
            <h2 class="font-heading font-bold text-white text-2xl sm:text-4xl lg:text-[2rem] xl:text-[2.25rem] 2xl:text-[2.5rem] leading-tight mb-4">
                <span class="sm:block">Replace or add laundry capacity</span>
                <span class="sm:block">with <span style="color:#148af4;">lower upfront cost</span></span>
            </h2>
            <p class="font-body text-white/80 text-base leading-relaxed mb-6">
                Equipment Rental includes selected equipment, installation and maintenance under planned rental payments.
            </p>
            <div class="flex items-center flex-wrap gap-x-4 gap-y-2 mb-7">
                @foreach([
                    ['icon' => 'healthcarerentalstrip1',     'label' => 'Lower<br>outlay'],
                    ['icon' => '243',                        'label' => 'Planned<br>payments'],
                    ['icon' => 'repairs-maintenance-review', 'label' => 'Maintenance<br>included'],
                ] as $pt)
                <span class="flex items-center gap-2 flex-shrink-0">
                    <img src="/images/icons/{{ $pt['icon'] }}.png" alt="" aria-hidden="true" class="h-14 w-14 object-contain" style="filter:brightness(0) invert(1);">
                    <span class="font-body text-white text-sm font-bold leading-tight">{!! $pt['label'] !!}</span>
                </span>
                @endforeach
            </div>
            <a href="{{ route('rental') }}"
               class="inline-flex items-center gap-2 bg-white text-navy font-heading font-bold text-sm px-6 py-3 rounded-lg hover:bg-white/90 transition-colors tracking-wide">
                Explore Equipment Rental
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
        <div class="bg-white rounded-2xl p-4 sm:p-6">
            {{-- Final asset: GEN7000_Clean_Range_Lineup.webp (brochure p. 5), no promotional icons or overlaid text. --}}
            <img src="{{ $img }}GEN7000_Clean_Range_Lineup.webp" alt="Electrolux Professional Generation 7000 Compact equipment range, including freestanding and stacked configurations"
                 class="w-full h-auto object-contain" loading="lazy" decoding="async">
        </div>
    </div>
</section>

{{-- 9. SERVICE OPTIONS — four cards, after Rental and before Where It Fits --}}
<section class="py-20 lg:py-28 bg-white border-t border-gray-100">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">

        <div class="mb-8">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Service Options</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight text-balance mb-3">
                Keep your equipment supported <span style="color:#148af4;">beyond installation</span>
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed">
                Choose the service option that best fits your laundry equipment and site.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach([
                ['title' => 'Repairs &amp; Call-Outs',  'text' => 'Engineering support when a washer or dryer fault interrupts daily laundry.', 'cta' => 'Request Call-Out', 'route' => route('repairs'), 'img' => '/images/shared/repairs-callouts.webp', 'pos' => '50% 35%'],
                ['title' => 'Preventive Maintenance',   'text' => 'Planned servicing to help reduce avoidable disruption and keep equipment in good working order.', 'cta' => 'View Maintenance Options', 'route' => route('service-contracts'), 'img' => '/images/shared/service-contracts-hero.webp', 'pos' => '90% 35%'],
                ['title' => 'Equipment Rental',         'text' => 'Lower upfront cost for selected equipment, with support under the rental agreement.', 'cta' => 'See Rental Options', 'route' => route('rental'), 'img' => '/images/shared/td6-11-multihousing-room-front.webp', 'pos' => '66% center'],
                ['title' => 'Support &amp; Aftercare',  'text' => 'Service history, follow-up guidance and parts support where required.', 'cta' => 'Explore Support Options', 'route' => route('parts-aftercare'), 'img' => '/images/shared/services-overview-hero-portrait.jpg', 'pos' => 'center center'],
            ] as $card)
            <a href="{{ $card['route'] }}"
               class="mobile-support-card group relative overflow-hidden rounded-2xl block"
               style="height:400px;">
                <img src="{{ $card['img'] }}" alt="{{ strip_tags(html_entity_decode($card['title'])) }}"
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                     style="object-position: {{ $card['pos'] }};" loading="lazy" decoding="async">
                <div class="absolute inset-0 transition-opacity duration-300 group-hover:opacity-0"
                     style="background: linear-gradient(to top, rgba(1,30,65,0.92) 0%, rgba(1,30,65,0.4) 45%, rgba(1,30,65,0.05) 75%, transparent 100%);"></div>
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                     style="background: rgba(1,30,65,0.88);"></div>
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

{{-- 10. WHERE IT FITS — six sectors (sector/application visuals, not evidence of Generation 7000 installations) --}}
<section class="py-20 lg:py-28 bg-gray-50">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">

        <div class="mb-10 reveal">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Where It Fits</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight text-balance mb-3">
                <span style="color:#148af4;">Professional laundry</span> for space-limited sites
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed">
                Choose around what you wash, how often the equipment runs and who uses it.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 reveal">
            @foreach([
                ['title' => 'Care Facilities',                    'tags' => ['Resident items', 'Hygiene needs', 'Limited space'],         'copy' => 'Smaller care and nursing settings with defined laundry and hygiene requirements.', 'img' => '/images/pages/semi-professional/Smaller care and nursing settings.webp', 'alt' => 'Smaller care and nursing settings'],
                ['title' => 'Hospitality',                        'tags' => ['Guest linen', 'Towels', 'Guest laundry'],                    'copy' => 'B&Bs, guesthouses, boutique hotels and dedicated guest laundry rooms.', 'img' => '/images/pages/semi-professional/B&Bs, guesthouses, small hotels and food service.webp', 'alt' => 'B&Bs, guesthouses, small hotels and food service'],
                ['title' => 'Shared &amp; Self-Service Laundry',  'tags' => ['Shared use', 'Student housing', 'Apartment laundry'],         'copy' => 'Shared laundries in managed residential buildings and student accommodation.', 'img' => '/images/pages/semi-professional/Shared, apartment and guest-operated laundry.webp', 'alt' => 'Shared, apartment and guest-operated laundry'],
                ['title' => 'Facilities Management',              'tags' => ['Mops', 'Cleaning cloths', 'Frequent washing'],               'copy' => 'For cleaning teams processing reusable cloths, mops and site textiles.', 'img' => '/images/pages/semi-professional/Facility management and cleaning teams.webp', 'alt' => 'Facility management and cleaning teams'],
                ['title' => 'Small Businesses',                   'tags' => ['Towels', 'Work textiles', 'Daily washing'],                  'copy' => 'Salons, cafés, bakeries and smaller sites with recurring laundry needs.', 'img' => '/images/pages/semi-professional/Salons, spas and wellness businesses.webp', 'alt' => 'Salons, spas and wellness businesses'],
                ['title' => 'Marine',                             'tags' => ['Onboard laundry', 'Space constraints', 'Suitable variants'], 'copy' => 'Compact equipment for onboard laundry, subject to the vessel specification.', 'img' => null, 'alt' => 'Marine laundry'],
            ] as $card)
            <div class="mobile-application-card group relative overflow-hidden rounded-2xl" style="height:380px;">
                @if($card['img'])
                <img src="{{ $card['img'] }}" alt="{{ $card['alt'] }}"
                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                     loading="lazy" decoding="async">
                @else
                {{-- TODO: Marine — no local photo. Replace this neutral placeholder with the ILS-approved marine visual
                     (official source: EPR_THE-COMPACT-POWER_HOTSPOT-CAROUSEL-CARDS_0000_EPR_Marine_V2_CAM_02.webp) once approved and supplied. --}}
                <div class="absolute inset-x-0 top-0 h-[200px] lg:h-full flex items-center justify-center" style="background:linear-gradient(160deg, #0b3a6e 0%, #011E41 75%);" aria-hidden="true">
                    <svg class="w-24 h-24 text-white/25 lg:-translate-y-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v7M8 6h8M5 14l1-4h12l1 4M3 17c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0M3 20.5c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0"/></svg>
                </div>
                @endif
                <div class="absolute inset-0 transition-opacity duration-300 group-hover:opacity-0"
                     style="background:linear-gradient(to top, rgba(1,30,65,0.95) 0%, rgba(1,30,65,0.5) 45%, rgba(1,30,65,0.05) 75%, transparent 100%);"></div>
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                     style="background:rgba(1,30,65,0.90);"></div>
                <div class="absolute inset-0 p-7 flex flex-col justify-end z-10">
                    <ul class="font-body text-white/80 text-sm space-y-2 overflow-hidden max-h-0 opacity-0 group-hover:max-h-40 group-hover:opacity-100 transition-all duration-500 mb-0 group-hover:mb-5">
                        @foreach($card['tags'] as $item)
                        <li class="flex items-start gap-2.5">
                            <span class="flex-shrink-0 mt-1.5 w-1.5 h-1.5 rounded-full bg-white/60"></span>
                            <span>{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                    <h3 class="font-heading font-bold text-white text-xl leading-snug mb-2">{!! $card['title'] !!}</h3>
                    <p class="font-body text-white/80 text-sm leading-relaxed">{{ $card['copy'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 11. ROOM PLANNING STRIP --}}
<section class="relative flex flex-col-reverse overflow-hidden 2xl:block" style="background-color:#148af4; min-height:300px;">
    <div class="relative h-[220px] sm:h-[300px] lg:h-[380px] 2xl:absolute 2xl:inset-y-0 2xl:right-0 2xl:h-auto 2xl:w-[40%]">
        {{-- TODO: replace with ILS original EPR_Wellness_Center_V1_CAM_01.webp (current file is the PREVIEW montage crop). --}}
        <img src="{{ $img }}PREVIEW_EPR_Wellness_Center_V1_CAM_01.webp" alt="Generation 7000 Compact washer and dryer beneath a worktop in a space-conscious laundry layout"
             class="w-full h-full object-cover" style="object-position: center 55%;" loading="lazy" decoding="async">
        <div class="absolute inset-0 hidden 2xl:block" style="background: linear-gradient(to right, #148af4 0%, rgba(20,138,244,0.82) 8%, rgba(20,138,244,0.45) 28%, rgba(20,138,244,0.18) 48%, transparent 65%);"></div>
    </div>
    <div class="relative z-10 px-6 sm:px-10 lg:px-16 py-10 lg:py-14 max-w-full 2xl:max-w-[62%]">
        <p class="font-body font-bold text-white/70 text-xs uppercase tracking-[0.22em] mb-3">Room Planning</p>
        <h2 class="font-heading font-bold text-white text-2xl sm:text-4xl lg:text-5xl leading-tight mb-4">
            Make better use of <span style="color:#011E41;">available laundry space</span>
        </h2>
        <p class="font-body text-white text-base leading-relaxed mb-6 max-w-4xl">
            Plan the right combination around access, daily load, floor space, room height and utility connections. Selected models can be installed under a worktop, subject to model-specific installation and service-access requirements.
        </p>
        <div class="flex items-center flex-wrap gap-x-4 gap-y-3 mb-6">
            @foreach([
                ['icon' => '56',  'label' => 'Room<br>layout', 'sc' => '1.02'],
                ['icon' => '249', 'label' => 'Utility<br>connections', 'sc' => '1'],
                ['icon' => '125', 'label' => 'Access<br>dimensions', 'sc' => '1'],
            ] as $pt)
            <span class="flex items-center gap-2 flex-shrink-0">
                <img src="/images/icons/{{ $pt['icon'] }}.png" alt="" aria-hidden="true" class="h-14 w-14 object-contain" style="filter:brightness(0) invert(1);transform:scale({{ $pt['sc'] }});">
                <span class="font-body text-white text-sm font-bold leading-tight">{!! $pt['label'] !!}</span>
            </span>
            @endforeach
        </div>
        <div class="flex flex-wrap gap-x-8 gap-y-4 mb-5">
            @foreach([
                ['v' => '6, 7 &amp; 8 kg', 'l' => 'Washer capacities'],
                ['v' => '597 mm',         'l' => 'Machine width'],
                ['v' => 'Stackable',      'l' => 'Selected approved combinations'],
            ] as $fact)
            <div>
                <div class="font-heading font-bold text-white text-xl lg:text-2xl leading-none">{!! $fact['v'] !!}</div>
                <div class="font-body text-white/80 text-xs mt-1">{{ $fact['l'] }}</div>
            </div>
            @endforeach
        </div>
        <div class="flex flex-wrap gap-2 mb-7">
            @foreach(['Freestanding', 'Selected undercounter', 'Approved stacked kits'] as $chip)
            <span class="font-body font-bold text-white text-xs border border-white/60 rounded-full px-3 py-1.5">{{ $chip }}</span>
            @endforeach
        </div>
        <a href="#compact-form"
           class="inline-flex items-center gap-2 bg-white text-navy font-heading font-bold text-sm px-6 py-3 rounded-lg hover:bg-white/90 transition-colors tracking-wide">
            Request Equipment Advice
        </a>
    </div>
</section>

{{-- 12. PRODUCT FINDER — Generation 7000 (exactly five models) --}}
<section id="compact-range" class="py-20 lg:py-28 bg-white">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">

        <div class="mb-10 reveal">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Compact Power Product Finder</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight mb-3">
                <span class="sm:block">Compare compact washers and dryers</span>
                <span class="sm:block" style="color:#148af4;">by capacity</span>
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed">
                Explore the five Generation 7000 models. Filter by equipment type and capacity.
            </p>
        </div>

        @php
            $compactModels = \App\Support\EquipmentCards::compactFamilies();
            $route = fn ($slug) => route('equipment.product', ['category' => 'compact-washers-dryers', 'product' => $slug]);
            $typeLabels = ['Washer' => 'Compact Washers', 'Dryer' => 'Compact Dryers'];
            $capOrder = ['6', '7', '8'];
            $typeOpts = []; $capOpts = [];
            foreach ($compactModels as $m) {
                $typeOpts[$m['type']] = ($typeOpts[$m['type']] ?? 0) + 1;
                $capOpts[$m['cap']] = ($capOpts[$m['cap']] ?? 0) + 1;
            }
            $modelsJs = array_map(fn ($m) => ['type' => $m['type'], 'cap' => $m['cap']], $compactModels);
        @endphp

        <div x-data="{
                type: [],
                cap: [],
                models: {{ \Illuminate\Support\Js::from($modelsJs) }},
                matches(m) {
                    const tp = this.type.length === 0 || this.type.includes(m.type);
                    const cp = this.cap.length === 0 || this.cap.includes(m.cap);
                    return tp && cp;
                },
                get count() { return this.models.filter(m => this.matches(m)).length; },
                clearAll() { this.type = []; this.cap = []; },
             }"
             class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-8 lg:gap-10 items-start">

            {{-- LEFT: filter sidebar --}}
            <aside class="lg:sticky lg:top-28 self-start border border-gray-200 rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <span class="font-heading font-bold text-navy text-xs uppercase tracking-[0.16em]">Filter equipment</span>
                    <button type="button" @click="clearAll()" class="font-body text-xs text-[#148af4] hover:underline">Reset all</button>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="font-heading font-bold text-navy text-sm mb-3">Product Line</p>
                    <div class="space-y-2.5">
                        @foreach($typeLabels as $val => $label) @if(isset($typeOpts[$val]))
                        <label class="flex items-center justify-between cursor-pointer group">
                            <span class="flex items-center gap-2.5">
                                <input type="checkbox" value="{{ $val }}" x-model="type" class="w-4 h-4 rounded border-gray-300 accent-[#148af4] cursor-pointer">
                                <span class="font-body text-sm text-gray-600 group-hover:text-navy transition-colors">{{ $label }}</span>
                            </span>
                            <span class="font-body text-xs text-gray-400">{{ $typeOpts[$val] }}</span>
                        </label>
                        @endif @endforeach
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="font-heading font-bold text-navy text-sm mb-3">Capacity / Model Class</p>
                    <div class="space-y-2.5">
                        @foreach($capOrder as $val) @if(isset($capOpts[$val]))
                        <label class="flex items-center justify-between cursor-pointer group">
                            <span class="flex items-center gap-2.5">
                                <input type="checkbox" value="{{ $val }}" x-model="cap" class="w-4 h-4 rounded border-gray-300 accent-[#148af4] cursor-pointer">
                                <span class="font-body text-sm text-gray-600 group-hover:text-navy transition-colors">{{ $val }} kg</span>
                            </span>
                            <span class="font-body text-xs text-gray-400">{{ $capOpts[$val] }}</span>
                        </label>
                        @endif @endforeach
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                    <span class="font-body text-sm text-navy font-bold" aria-live="polite"><span x-text="count">{{ count($compactModels) }}</span> <span x-text="count === 1 ? 'product' : 'products'">products</span></span>
                    <button type="button" @click="clearAll()" class="font-body text-xs text-[#148af4] hover:underline">Clear filters</button>
                </div>
            </aside>

            {{-- RIGHT: product tiles --}}
            <div>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-6 gap-y-10">
                    @foreach($compactModels as $m)
                    <div x-show="matches({{ \Illuminate\Support\Js::from(['type' => $m['type'], 'cap' => $m['cap']]) }})" class="flex flex-col" data-model="{{ $m['model'] }}">
                        <a href="{{ $route($m['slug']) }}" class="flex items-center justify-center h-48 lg:h-56 mb-5" aria-label="View {{ $m['model'] }} details">
                            <img src="{{ $m['img'] }}" alt="{{ $m['model'] }} — Electrolux Professional Generation 7000 compact {{ strtolower($m['type']) }}" class="max-h-full w-auto object-contain transition-transform duration-300 hover:-translate-y-1.5" loading="lazy" decoding="async">
                        </a>
                        <p class="font-body text-xs font-bold text-[#148af4] mb-1.5">{{ $m['topLine'] }}</p>
                        <h3 class="font-heading font-bold text-navy text-lg leading-snug mb-2"><a href="{{ $route($m['slug']) }}" class="hover:text-[#148af4] transition-colors">{{ $m['name'] }}</a></h3>
                        <p class="font-body text-gray-500 text-sm leading-relaxed mb-4">{{ $m['fit'] }}</p>
                        <div class="flex flex-wrap gap-1.5 mb-5">
                            @foreach(array_slice($m['badges'], 0, 4) as $b)
                            <span class="font-body text-[10px] font-bold uppercase tracking-wide text-[#148af4] bg-[#148af4]/10 px-2 py-1 rounded">{{ $b }}</span>
                            @endforeach
                        </div>
                        <div class="mt-auto flex flex-col gap-2.5">
                            <a href="#compact-form" data-product-cta class="inline-flex items-center justify-center gap-2 bg-navy hover:bg-navy/90 text-white font-body font-bold px-5 py-2.5 rounded-lg text-sm transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                                Request Advice
                            </a>
                            <a href="{{ $route($m['slug']) }}" class="inline-flex items-center justify-center gap-2 border border-gray-300 text-navy hover:border-navy font-body font-bold px-5 py-2.5 rounded-lg text-sm transition-colors">
                                View Details
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div x-show="count === 0" class="text-center py-16" style="display:none">
                    <p class="font-body text-gray-500 text-base">No equipment matches these filters. <button type="button" @click="clearAll()" class="text-[#148af4] font-bold hover:underline">Clear filters</button> or <a href="#compact-form" class="text-[#148af4] font-bold hover:underline">talk to our team</a>.</p>
                </div>

                <p class="font-body text-gray-400 text-xs leading-relaxed mt-10">
                    Dryer capacities are nominal model classes; rated loads vary by filling factor. Full specifications, datasheets, brochures and manuals are available on individual model detail pages.
                </p>
            </div>
        </div>
    </div>
</section>

<div class="bg-white h-8 lg:h-12"></div>

{{-- RESOURCES BAR (slim inline) — after the product finder --}}
{{-- TODO: The_Compact_Power.pdf from ILS — link the local brochure here once supplied (currently the official range page). --}}
@include('components.resources-bar', ['groups' => [
    ['title' => 'Official Resources', 'links' => [['l' => 'The Compact Power brochure & range', 'h' => 'https://www.electroluxprofessional.com/gb/commercial-laundry-equipment/compact-washers-dryers/'], ['l' => 'Product resources', 'h' => route('resources')]]],
    ['title' => 'Chemicals & Dosing', 'links' => [['l' => 'Efficient Dosing', 'h' => route('equipment.category', 'accessories').'#detergents-by-laundry-setup'], ['l' => 'Dosing Systems', 'h' => route('equipment.category', 'accessories')]]],
    ['title' => 'Related Equipment',  'links' => [['l' => 'Commercial Washers', 'h' => route('equipment.category', 'commercial-washers')], ['l' => 'Tumble Dryers', 'h' => route('equipment.category', 'tumble-dryers')], ['l' => 'Semi-Professional', 'h' => route('equipment.category', 'semi-professional')]]],
]])

<div class="bg-white h-8 lg:h-12"></div>

{{-- 13. AFTER INSTALLATION / SUPPORT & AFTERCARE BAND --}}
<section class="relative overflow-hidden py-12 lg:py-16" style="background-color:#148af4;">
    <div class="absolute inset-y-0 right-0 hidden lg:block" style="width:42%;">
        {{-- TODO: replace with ILS original 0O3A9501_rit.webp (current file is the PREVIEW montage crop). Do not describe the pictured person as an ILS engineer. --}}
        <img src="{{ $img }}PREVIEW_0O3A9501_rit.webp" alt="Electrolux Professional equipment support and control-panel inspection"
             class="w-full h-full object-cover" style="object-position: center 40%;" loading="lazy" decoding="async">
        <div class="absolute inset-0" style="background: linear-gradient(to right, #148af4 0%, rgba(20,138,244,0.82) 8%, rgba(20,138,244,0.45) 30%, rgba(20,138,244,0.15) 52%, transparent 70%);"></div>
    </div>
    <div class="relative z-10 max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7">
                <p class="font-body font-bold text-white/70 text-xs uppercase tracking-[0.22em] mb-3">After Installation</p>
                <h2 class="font-heading font-bold text-white text-2xl sm:text-4xl lg:text-[2.6rem] 2xl:text-[3rem] leading-tight mb-3">
                    <span class="sm:block">Keep maintenance planned</span>
                    <span class="sm:block" style="color:#011E41;">throughout equipment life</span>
                </h2>
                <p class="font-body text-white/80 text-base leading-relaxed mb-5">
                    Service-friendly Compact Power design helps make maintenance easier. Irish Laundry Systems provides preventive maintenance, repairs and aftercare to minimise disruption.
                </p>
                <div class="flex items-center flex-wrap gap-x-4 gap-y-3 mb-7">
                    @foreach([
                        ['icon' => '128', 'label' => 'Planned<br>follow-up', 'sc' => '0.91'],
                        ['icon' => '75',  'label' => 'Service<br>records', 'sc' => '0.91'],
                        ['icon' => '151', 'label' => 'Parts<br>support', 'sc' => '0.84'],
                    ] as $pt)
                    <span class="flex items-center gap-2 flex-shrink-0">
                        <img src="/images/icons/{{ $pt['icon'] }}.png" alt="" aria-hidden="true" class="h-14 w-14 object-contain" style="filter:brightness(0) invert(1);transform:scale({{ $pt['sc'] }});">
                        <span class="font-body text-white text-sm font-bold leading-tight">{!! $pt['label'] !!}</span>
                    </span>
                    @endforeach
                </div>
                <a href="{{ route('parts-aftercare') }}"
                   class="inline-flex items-center gap-2 bg-white text-navy font-heading font-bold text-sm px-6 py-3 rounded-lg hover:bg-white/90 transition-colors tracking-wide">
                    Explore Support &amp; Aftercare
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 14. TESTIMONIALS (approved general testimonials) + TRUSTED BY --}}
@include('components.testimonials', [
    'eyebrow'    => 'Customer Feedback',
    'heading'    => 'What customers say about <span style="color:#148af4;">Irish Laundry Systems</span>',
    'subheading' => 'Feedback from customers across equipment supply, installation and ongoing support.',
    'subheadingClass' => 'max-w-5xl mx-auto',
])

@include('components.proof-bar')

{{-- 15. FAQ --}}
@include('components.faq', [
    'eyebrow' => 'Compact Washer & Dryer FAQs',
    'heading' => 'Clear answers before <span style="color:#148af4;">your equipment decision</span>',
    'faqs' => [
        ['question' => 'What is the difference between Generation 7000 and myPRO?', 'answer' => 'myPRO is semi-professional equipment. Generation 7000 is a compact, fully professional range for frequent use where space is limited. The right choice depends on workload, site requirements and the type of laundry.'],
        ['question' => 'What capacities are available in the Compact Power range?', 'answer' => 'Washers are available in 6, 7 and 8 kg nominal capacities. The range includes 7 and 8 kg class dryers; their technical load ratings depend on the filling factor and model.'],
        ['question' => 'Can Compact Power washers and dryers be stacked?', 'answer' => 'Yes, suitable washer and dryer combinations can be stacked using the approved kit. Our team can check room height, access and connections before recommending a configuration.'],
        ['question' => 'Is a heat pump dryer available?', 'answer' => 'Yes. The TD7-8 has a heat pump option as well as vented configurations. The TD7-7 is available in vented or condensing electric versions.'],
        ['question' => 'Can these washers be connected to automatic dosing?', 'answer' => 'The Compact Power washer range supports compatible DoSave, JetSave and Intelligent Dosing arrangements through UniVibe. The equipment and dosing configuration must be matched to the site.'],
        ['question' => 'Can I purchase or rent Compact Power equipment?', 'answer' => 'Irish Laundry Systems can discuss outright purchase and rental options for suitable equipment, with the appropriate installation and support arrangement.'],
        ['question' => 'Is this range suitable for care facilities?', 'answer' => 'It may suit smaller care settings with suitable loads and hygiene procedures. If clean and soiled textiles must be physically separated, our team can advise on a barrier washer solution.'],
        ['question' => 'Do you install and maintain compact commercial laundry equipment?', 'answer' => 'Yes. Irish Laundry Systems provides equipment supply, installation and ongoing service options across Ireland. Contact our team to discuss your room, utilities and workload.'],
    ],
])

{{-- 16. FINAL CTA — embedded advice form --}}
<div id="compact-form"></div>
@include('components.cta-downtime-form', [
    'pageSource'        => 'compact_washers_dryers_cta',
    'eyebrow'           => 'Request Equipment Advice',
    'headingSize'       => 'text-2xl sm:text-4xl lg:text-[2.25rem] 2xl:text-[2.625rem]',
    'heading'           => 'Plan a compact laundry setup<br> <span style="color:#148af4;">around your site</span>',
    'body'              => 'Tell us what you wash, your daily load and the space available. Our team can discuss equipment selection, installation, purchase or rental and ongoing support.',
    'formTitle'         => 'Request Compact Equipment Advice',
    'buttonText'        => 'Request Equipment Advice',
    'showLocationField' => true,
    'equipmentLabel'    => 'Current laundry setup',
    'messageLabel'      => 'Requirement / equipment of interest',
    'requestTypeLabel'  => 'Are you looking at equipment purchase, rental, repair or maintenance?',
])

@endsection
