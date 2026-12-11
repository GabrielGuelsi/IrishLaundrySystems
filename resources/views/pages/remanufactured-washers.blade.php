@extends('layouts.app')

{{-- R+vive remanufactured washers — short landing page (no range, filters or per-model documents).
     Copy written for ILS; figures are Electrolux Professional's published R+vive figures.
     TODO: replace the Line 6000 images with official R+vive imagery and link the R+vive brochure once ILS sends them. --}}

@section('pageTitle', $title ?? 'Remanufactured Commercial Washers Ireland | R+vive | ILS')
@section('metaDescription', $metaDescription ?? 'Electrolux Professional R+vive remanufactured commercial washers: fully rebuilt, tested and certified to perform like a new Line 6000 machine. Advice, installation and support in Ireland.')

@section('content')

<style>
    @keyframes rv_heroFadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
    .rv-hero-title { animation: rv_heroFadeUp 0.7s ease forwards; }
    .rv-hero-desc  { animation: rv_heroFadeUp 0.7s ease 0.2s forwards; opacity: 0; }
    .rv-hero-btns  { animation: rv_heroFadeUp 0.7s ease 0.4s forwards; opacity: 0; }
    @media (prefers-reduced-motion: reduce) {
        .rv-hero-title, .rv-hero-desc, .rv-hero-btns { animation: none; opacity: 1; transform: none; }
    }
    .rv-dotgrid { background-image: radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px); background-size: 22px 22px; }
</style>

{{-- 1. HERO --}}
<section class="mobile-photo-hero relative overflow-hidden h-auto min-h-[520px] lg:h-[640px]" style="--mobile-photo-position: center; background-color: #011E41;">
    {{-- TODO: official R+vive hero image from ILS --}}
    <img src="/images/shared/line-6000-solutions.webp"
         alt="Electrolux Professional commercial washers"
         width="1920" height="1080" loading="eager" fetchpriority="high" decoding="async"
         class="mobile-photo-hero__image absolute inset-0 w-full h-full object-cover object-center">
    <div class="mobile-photo-hero__overlay absolute inset-0" style="background: linear-gradient(90deg, rgba(1,30,65,0.97) 0%, rgba(1,30,65,0.90) 25%, rgba(1,30,65,0.65) 45%, rgba(1,30,65,0.25) 65%, transparent 80%);"></div>

    <div class="mobile-photo-hero__content relative z-10 h-full flex items-center w-full py-16 lg:py-0">
        <div class="max-w-7xl 2xl:max-w-[1600px] mx-auto w-full px-4 sm:px-6 lg:px-8 2xl:px-16">
            <div class="max-w-full lg:max-w-[900px]">
                <p class="rv-hero-desc font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-5" style="opacity:1;">Electrolux Professional R+vive</p>
                <h1 class="rv-hero-title font-heading font-bold text-white leading-tight tracking-tight mb-6 text-2xl sm:text-4xl lg:text-5xl text-balance">
                    Remanufactured commercial washers,<br class="hidden lg:block"> <span class="text-[#148af4]">rebuilt to perform like&nbsp;new</span>
                </h1>
                <p class="rv-hero-desc font-body text-white/80 text-base leading-relaxed mb-8 max-w-2xl text-pretty">
                    R+vive washers are fully disassembled, rebuilt, tested and certified by Electrolux Professional, then supplied, installed and supported across Ireland by Irish Laundry Systems.
                </p>
                <div class="rv-hero-btns flex flex-row flex-wrap gap-4">
                    <a href="#rvive-form" data-ga-cta="hero-rvive-availability"
                       class="inline-flex items-center justify-center bg-[#148af4] hover:bg-[#0f70cc] text-white font-body font-bold px-7 py-4 rounded-md text-base transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-[#148af4]/40 whitespace-nowrap">
                        Ask About R+vive Availability
                    </a>
                    <a href="{{ route('equipment.category', 'commercial-washers') }}" data-ga-cta="hero-commercial-washers"
                       class="inline-flex items-center justify-center border border-white/50 hover:border-white text-white font-body font-bold px-7 py-4 rounded-md text-base transition-all duration-200 hover:bg-white/10 hover:-translate-y-0.5 whitespace-nowrap">
                        View New Commercial Washers
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. ELECTROLUX TRUST STRIP --}}
@include('components.partner-strip')

{{-- 3. WHAT REMANUFACTURED MEANS — 3 steps --}}
<section class="bg-white py-20 lg:py-28">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <div class="mb-12 lg:mb-14 reveal max-w-5xl">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-4">What Remanufactured Means</p>
            <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight mb-5 text-balance">
                More than a refurbishment: <span class="text-[#148af4] lg:block">a machine rebuilt from the frame up</span>
            </h2>
            <p class="font-body text-gray-500 text-base leading-relaxed text-pretty max-w-4xl">
                A refurbished machine is usually cleaned and repaired where needed. Remanufacturing goes further: under EU Regulation 2024/1781 it means producing a product again from used machines and components, with changes that substantially affect its safety, performance or purpose. R+vive washers are built to a standard equivalent to a new machine.
            </p>
        </div>

        @php
        $steps = [
            ['n' => '01', 'title' => 'Fully disassembled', 'body' => 'Older Electrolux Professional front-load washers are taken apart completely, so every component can be inspected.'],
            ['n' => '02', 'title' => 'Rebuilt and renewed', 'body' => 'Recoverable parts are reused and the machine is rebuilt with current technology, to perform on par with a new Line 6000 washer.'],
            ['n' => '03', 'title' => 'Tested and certified', 'body' => 'Each model is tested and certified by Electrolux Professional, with testing carried out for 30,000 cycles.'],
        ];
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @foreach ($steps as $i => $step)
            <div class="reveal bg-[#f7f9fc] border border-gray-100 rounded-2xl p-8 lg:p-10" style="transition-delay:{{ $i * 80 }}ms;">
                <div class="font-heading font-bold text-[#148af4] text-4xl leading-none mb-6">{{ $step['n'] }}</div>
                <h3 class="font-heading font-bold text-navy text-xl mb-3 leading-snug">{{ $step['title'] }}</h3>
                <p class="font-body text-gray-600 text-sm leading-relaxed text-pretty">{{ $step['body'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. IMPACT IN NUMBERS — navy --}}
<section class="relative py-20 lg:py-28 bg-navy overflow-hidden">
    <div class="absolute inset-0 rv-dotgrid opacity-40" aria-hidden="true"></div>
    <div class="relative max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <div class="mb-12 lg:mb-14 reveal max-w-5xl">
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-4">Circular Laundry Equipment</p>
            <h2 class="font-heading font-bold text-white text-2xl sm:text-4xl lg:text-5xl leading-tight mb-5 text-balance">
                Lower environmental impact <span class="text-[#148af4]">without lowering performance</span>
            </h2>
            <p class="font-body text-blue-200 text-base leading-relaxed text-pretty max-w-3xl">
                Reusing recoverable materials keeps more value in each machine and supports sustainability goals alongside day-to-day laundry performance.
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-white/10 rounded-2xl overflow-hidden reveal">
            @foreach ([
                ['stat' => '68%',    'label' => 'Circular Transition Indicator score — more than double a typical new machine'],
                ['stat' => '65%',    'pre' => 'Up to', 'label' => 'of machine weight recovered'],
                ['stat' => '25%',    'pre' => 'Up to', 'label' => 'reduction in water and utilities'],
                ['stat' => '30,000', 'label' => 'cycles of testing, with performance on par with a new Line 6000 washer'],
            ] as $s)
            <div class="bg-navy p-7 lg:p-9">
                @if (!empty($s['pre']))<div class="font-body text-white/60 text-xs uppercase tracking-[0.18em] mb-1">{{ $s['pre'] }}</div>@endif
                <div class="font-heading font-bold text-white text-4xl lg:text-5xl leading-none mb-3">{{ $s['stat'] }}</div>
                <div class="font-body text-white/75 text-sm leading-snug text-pretty">{{ $s['label'] }}</div>
            </div>
            @endforeach
        </div>
        <p class="font-body text-white/50 text-xs mt-5 reveal">Figures published by Electrolux Professional for R+vive remanufactured washers. Availability is being introduced market by market.</p>
    </div>
</section>

{{-- 5. BENEFITS FOR YOUR SITE — image + 4 points --}}
<section class="bg-white py-20 lg:py-28">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="reveal reveal-left">
                <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-4">Everyday Performance</p>
                <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-[2.5rem] min-[1440px]:text-5xl leading-tight mb-5">
                    <span class="lg:whitespace-nowrap">Line 6000 performance,</span><br class="hidden lg:block"> <span class="text-[#148af4]">with a circular&nbsp;story</span>
                </h2>
                <p class="font-body text-gray-500 text-base leading-relaxed mb-8 text-pretty">
                    An R+vive washer is designed to give your site the same everyday results as a new Line 6000 machine, while reducing the material and waste behind it.
                </p>
                <ul class="space-y-5">
                    @foreach ([
                        ['title' => 'Consistent washing results', 'body' => 'Programme control that helps each load come out the same way.'],
                        ['title' => 'Less water per cycle', 'body' => 'Up to 25% lower water consumption.'],
                        ['title' => 'Shorter drying times', 'body' => 'Fast spinning removes more water before the load reaches your dryers.'],
                        ['title' => 'Long-term serviceability', 'body' => 'Genuine parts remain available as they are for new machines, with local service from Irish Laundry Systems.'],
                    ] as $b)
                    <li class="flex gap-4">
                        <svg class="w-6 h-6 text-[#148af4] flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        <div>
                            <p class="font-heading font-bold text-navy text-base mb-1">{{ $b['title'] }}</p>
                            <p class="font-body text-gray-600 text-sm leading-relaxed">{{ $b['body'] }}</p>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal reveal-right" style="transition-delay:120ms;">
                {{-- TODO: official R+vive product image from ILS --}}
                <div class="rounded-2xl overflow-hidden border border-gray-100 shadow-card">
                    <img src="/images/shared/Line 6000 solutions products_72dpi.webp" alt="Electrolux Professional Line 6000 commercial washers"
                         width="1600" height="900" loading="lazy" decoding="async" class="w-full h-auto object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. TAKE-BACK — replacing older machines --}}
<section class="relative overflow-hidden" style="background-color:#011E41;">
    <div class="absolute inset-y-0 right-0 hidden lg:block" style="width:42%;">
        <img src="/images/shared/customer-care-line6000.webp" alt="Irish Laundry Systems engineer servicing an Electrolux Professional washer"
             loading="lazy" decoding="async" class="w-full h-full object-cover" style="object-position:center center;">
        <div class="absolute inset-0" style="background:linear-gradient(to right, #011E41 0%, rgba(1,30,65,0.85) 18%, rgba(1,30,65,0.35) 55%, transparent 100%);"></div>
    </div>
    <div class="relative z-10 px-6 sm:px-10 lg:px-16 py-12 lg:py-16 max-w-full lg:max-w-[62%]">
        <p class="font-body font-bold text-white/70 uppercase tracking-[0.22em] text-xs mb-3">Replacing Older Washers</p>
        <h2 class="font-heading font-bold text-white text-2xl sm:text-4xl lg:text-5xl leading-tight mb-4 text-balance">
            Your old washer can be part of <span style="color:#148af4;">the next machine</span>
        </h2>
        <p class="font-body text-white/90 text-base leading-relaxed mb-6 text-pretty max-w-xl">
            Electrolux Professional runs a European take-back scheme for older Generation 3000, 4000 and 5000 front-load washers from 7 kg to 33 kg. Many parts are shared across these generations, so recoverable components can go back into remanufactured machines. Our team can advise whether your existing washers qualify and plan the replacement around your site.
        </p>
        <a href="#rvive-form" data-ga-cta="takeback-discuss"
           class="group inline-flex items-center justify-center gap-2 bg-white text-navy hover:bg-white/90 font-body font-bold px-7 py-3.5 rounded-md text-sm transition-all duration-200 hover:shadow-lg hover:shadow-black/25">
            Discuss Replacing Your Washers
            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>
</section>

{{-- 7. ENQUIRY FORM --}}
<div id="rvive-form"></div>
@include('components.cta-downtime-form', [
    'pageSource'        => 'remanufactured_washers_cta',
    'eyebrow'           => 'Ask About R+vive',
    'heading'           => 'Find out if R+vive<br> <span style="color:#148af4;">suits your site</span>',
    'body'              => 'Tell us about your current washers, daily load and timing. Our team will confirm R+vive availability in Ireland and discuss supply, installation and support.',
    'formTitle'         => 'Ask About R+vive Availability',
    'buttonText'        => 'Ask About Availability',
    'showLocationField' => true,
    'equipmentLabel'    => 'Current washers (brand, model, capacity)',
    'messageLabel'      => 'Requirement / timing',
    'requestTypeLabel'  => 'Are you looking at equipment purchase, rental, repair or maintenance?',
])

@endsection
