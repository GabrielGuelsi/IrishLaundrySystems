@extends('layouts.app')

{{-- R+vive | circular manufacturing. An editorial page about an Electrolux Professional initiative, built from the
     V4 brief (16 Dec 2026): no products, prices, stock, rental or service blocks.
     Private until ILS approves the wording and figures: see 'noindex' for this page in config/seo.php.
     TODO: swap the washer, 7Rs and icon files (cropped from the V4 references) for the authorised originals. --}}

@php
    $img = '/images/pages/rvive/';
    $ogImage = url($img.'social-1200x630.jpg');
    $htmlLang = 'en-IE';
    $hideStickyBar = true; // the V4 brief asks for no phone call-to-action
    $campaign = 'https://www.electroluxprofessional.com/remanufactured-commercial-washer/';
    $sevenRs = 'Electrolux Professional’s 7Rs. Redesign, remanufacture, reduce, return and reclaim, recycle, reuse and repair.';
    $wrap = 'max-w-7xl mx-auto px-6 sm:px-10';
    $eyebrow = 'font-body font-bold text-xs uppercase tracking-[0.14em] mb-3.5';
    $h2 = 'font-heading font-bold text-[1.65rem] sm:text-3xl lg:text-4xl leading-[1.17] tracking-tight text-balance';
@endphp

@section('content')

{{-- 1. HERO --}}
<section class="relative overflow-hidden bg-navy">
    <picture>
        <source media="(max-width: 639px)" srcset="{{ $img }}forest-hero-mobile.webp">
        <img src="/images/pages/rvive/forest-hero.webp" alt="" fetchpriority="high" decoding="async"
             class="absolute inset-0 w-full h-full object-cover">
    </picture>
    <div class="absolute inset-0 sm:hidden" style="background:linear-gradient(0deg,#011E41 4%,rgba(1,30,65,0.8) 61%,rgba(1,30,65,0.18));"></div>
    <div class="absolute inset-0 hidden sm:block" style="background:linear-gradient(90deg,rgba(1,30,65,0.98),rgba(1,30,65,0.8) 37%,rgba(1,30,65,0.05) 87%);"></div>
    <div class="relative {{ $wrap }} flex items-center min-h-[480px] lg:min-h-[clamp(515px,39vw,675px)] pt-[88px] pb-11 sm:py-14">
        <div class="max-w-[680px]">
            <p class="{{ $eyebrow }} text-white">Electrolux Professional R+vive</p>
            <h1 class="font-heading font-bold text-white text-[1.6rem] min-[390px]:text-[2rem] sm:text-5xl lg:text-[3.5rem] leading-[1.13] tracking-tight">
                <span class="block">A new chapter in</span>
                <span class="block text-[#148af4]">circular manufacturing</span>
            </h1>
            <p class="font-body text-white text-base sm:text-lg leading-relaxed mt-5 max-w-[590px] text-pretty">
                Discover how Electrolux Professional gives commercial washing machines a second life through R+vive.
            </p>
            <a href="#intro" data-ga-cta="rvive-explore"
               class="inline-flex items-center justify-center gap-2 mt-6 bg-white hover:bg-white/90 text-navy font-body font-bold text-[15px] px-6 py-3.5 rounded-md transition-colors">
                Explore R+vive <span aria-hidden="true">↓</span>
            </a>
        </div>
    </div>
</section>

{{-- 2. THIN ELECTROLUX TRUST STRIP --}}
@include('components.partner-strip')

{{-- 3. INTRODUCTION AND FILM --}}
<section id="intro" class="bg-white pt-10 lg:pt-14 scroll-mt-20 lg:scroll-mt-24">
    <div class="{{ $wrap }}">
        <div class="grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr] gap-4 lg:gap-14 items-center">
            <div>
                <p class="{{ $eyebrow }} text-navy">Introducing R+vive</p>
                <h2 class="font-heading font-bold text-navy text-[1.65rem] sm:text-4xl lg:text-[2rem] xl:text-[2.4rem] leading-[1.14] tracking-tight text-balance">
                    <span class="lg:block xl:whitespace-nowrap">Rethinking the lifecycle of</span>
                    <span class="lg:block xl:whitespace-nowrap text-[#148af4]">professional laundry equipment</span>
                </h2>
            </div>
            <p class="font-body text-gray-600 text-base lg:text-[17px] leading-relaxed text-pretty">
                Through R+vive, Electrolux Professional rebuilds commercial washers using recovered components and new parts. At Irish Laundry Systems, we’re following this initiative to understand how it could extend the working life of laundry equipment in Ireland.
            </p>
        </div>
        <a href="https://www.youtube.com/watch?v=PsHsGTf6m_Q" target="_blank" rel="noopener noreferrer" data-ga-cta="rvive-film"
           aria-label="Watch the official R+vive film on YouTube in a new tab"
           class="group relative flex items-center justify-center overflow-hidden rounded-lg bg-black mt-6 lg:mt-9 h-[235px] sm:h-[clamp(260px,28vw,390px)] focus-visible:outline focus-visible:outline-4 focus-visible:outline-offset-4 focus-visible:outline-[#148af4]">
            <img src="/images/pages/rvive/film-poster.webp" alt="" loading="lazy" decoding="async"
                 class="absolute inset-0 w-full h-full object-cover" style="object-position:50% 47%;">
            <span class="relative grid place-items-center w-14 h-14 sm:w-[72px] sm:h-[72px] rounded-full border-2 border-white bg-navy text-white group-hover:bg-white group-hover:text-navy transition-colors" aria-hidden="true">
                <svg class="w-6 h-6 sm:w-7 sm:h-7 ml-1" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
            </span>
            <span class="absolute left-3.5 bottom-3.5 sm:left-7 sm:bottom-6 bg-navy/90 text-white font-body font-bold text-[13px] sm:text-[15px] px-3.5 py-2 rounded">
                Watch the R+vive film <span class="ml-1.5" aria-hidden="true">↗</span>
            </span>
        </a>
    </div>
</section>

{{-- 4. FACTORY REMANUFACTURING --}}
<section id="process" class="bg-white py-12 lg:py-20">
    <div class="{{ $wrap }} grid grid-cols-1 lg:grid-cols-[1fr_1.14fr] gap-6 lg:gap-[7%] items-center">
        <img src="/images/pages/rvive/washer-water-leaves.webp" width="350" height="287" loading="lazy" decoding="async"
             alt="Electrolux Professional R+vive commercial washer surrounded by water and leaves"
             class="w-full max-w-[390px] lg:max-w-none h-auto mx-auto"
             style="filter:brightness(1.11); -webkit-mask-image:linear-gradient(to right,transparent,#000 5%,#000 95%,transparent); mask-image:linear-gradient(to right,transparent,#000 5%,#000 95%,transparent);">
        <div>
            <p class="{{ $eyebrow }} text-navy">Factory remanufacturing</p>
            <h2 class="{{ $h2 }} text-navy">What happens inside the factory?</h2>
            <p class="font-body text-gray-600 text-base leading-relaxed mt-3 text-pretty">
                At the Electrolux Professional factory in Ljungby, Sweden, each washer goes through three stages.
            </p>
            <div class="mt-6">
                @foreach ([
                    ['recover', 'Recover', 'Electrolux Professional selects suitable washers and takes them apart to assess which components can be used again.'],
                    ['rebuild', 'Rebuild', 'The team rebuilds the washer using recovered components alongside new parts.'],
                    ['test', 'Test', 'Electrolux Professional tests the rebuilt washer against its specifications before it returns to service.'],
                ] as [$icon, $title, $text])
                <div class="flex items-center gap-4 sm:gap-6 py-4 border-t border-gray-200">
                    <img src="{{ $img }}icon-{{ $icon }}.webp" alt="" width="56" height="56" loading="lazy" decoding="async" class="w-14 h-14 flex-shrink-0">
                    <div>
                        <h3 class="font-heading font-bold text-navy text-lg leading-snug">{{ $title }}</h3>
                        <p class="font-body text-gray-600 text-[15px] leading-relaxed mt-1 text-pretty">{{ $text }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 5. WASHER PERFORMANCE --}}
<section class="py-11 lg:py-16" style="background:#f3f6f9;">
    <div class="{{ $wrap }}">
        <div class="text-center mb-7 lg:mb-9">
            <p class="{{ $eyebrow }} text-navy">Washer performance</p>
            <h2 class="{{ $h2 }} text-navy">Reborn to perform</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-x-7 lg:gap-y-5">
            @foreach ([
                ['results', 'Consistent washing results', 'Advanced controls help operators repeat the same wash programme for each type of load.'],
                ['extraction', 'Less water left in the load', 'High-speed extraction removes water during the spin cycle, which can shorten drying times.'],
                ['water', 'Water use', 'Water consumption varies with the wash programme and the size of the load.'],
                ['modular', 'Modular design', 'The modular design allows suitable parts from earlier generations of washers to be used in a rebuild.'],
            ] as [$icon, $title, $text])
            <div class="flex items-start gap-4 bg-white rounded-lg p-5 lg:p-7">
                <img src="{{ $img }}icon-{{ $icon }}.webp" alt="" width="82" height="82" loading="lazy" decoding="async" class="w-14 h-14 lg:w-[68px] lg:h-[68px] flex-shrink-0">
                <div>
                    <h3 class="font-heading font-bold text-navy text-lg lg:text-xl leading-snug">{{ $title }}</h3>
                    <p class="font-body text-gray-600 text-[15px] leading-relaxed mt-1.5 text-pretty">{{ $text }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. MODEL TESTING --}}
<section class="bg-navy text-white py-11 lg:py-14">
    <div class="{{ $wrap }} grid grid-cols-1 lg:grid-cols-[1fr_1.15fr] gap-6 lg:gap-14 items-center">
        <h2 class="font-heading font-bold tracking-tight">
            <span class="block text-lg sm:text-[22px] mb-1">Tested for</span>
            <span class="block text-[2.3rem] sm:text-6xl lg:text-[3.6rem] xl:text-[4.2rem] leading-[1.1] whitespace-nowrap">30,000 cycles</span>
        </h2>
        <div class="font-body">
            <p class="text-base lg:text-lg leading-relaxed text-pretty">Electrolux Professional reports that it tested R+vive models to the same standards as new Line 6000 washers.</p>
            <p class="text-sm text-[#dce7f1] leading-relaxed mt-3 text-pretty">The figure refers to model testing. Actual service life depends on use and maintenance.</p>
            <a href="{{ $campaign }}" target="_blank" rel="noopener" data-ga-cta="rvive-test-information"
               class="inline-block mt-3 text-sm font-bold underline underline-offset-4 hover:text-white/80">View the manufacturer’s test information <span aria-hidden="true">↗</span><span class="sr-only"> (opens in a new tab)</span></a>
        </div>
    </div>
</section>

{{-- 7. CIRCULAR DESIGN --}}
<section class="bg-white py-11 lg:py-16 border-b border-gray-200">
    <div class="{{ $wrap }}">
        <div class="text-center mb-5">
            <p class="{{ $eyebrow }} text-navy">Circular design</p>
            <h2 class="{{ $h2 }} text-navy">The benefits of remanufacturing</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 md:gap-x-7 md:gap-y-4">
            @foreach ([
                ['life', 'Extended equipment life', 'Components that are still in good condition can continue working in a rebuilt washer.'],
                ['quality', 'Quality and performance', 'Factory testing checks how the finished washer performs against the manufacturer’s specifications.'],
                ['waste', 'Reduced material waste', 'Recovering usable parts reduces the amount of material that needs to be discarded.'],
                ['carbon', 'Lower carbon footprint', 'Reusing components can reduce the emissions associated with making new parts.'],
            ] as [$icon, $title, $text])
            <div class="flex items-start gap-4 py-3.5 md:p-3.5 lg:py-5">
                <img src="{{ $img }}icon-{{ $icon }}.webp" alt="" width="82" height="82" loading="lazy" decoding="async" class="w-14 h-14 lg:w-[68px] lg:h-[68px] flex-shrink-0">
                <div>
                    <h3 class="font-heading font-bold text-navy text-lg lg:text-xl leading-snug">{{ $title }}</h3>
                    <p class="font-body text-gray-600 text-[15px] leading-relaxed mt-1.5 text-pretty">{{ $text }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 8. CIRCULAR MANUFACTURING: THE 7Rs --}}
<section class="bg-white py-11 lg:py-14">
    <div class="{{ $wrap }} grid grid-cols-1 lg:grid-cols-[1.04fr_1fr] gap-6 lg:gap-[7%] items-center">
        <div>
            <p class="{{ $eyebrow }} text-navy">Circular manufacturing</p>
            <h2 class="{{ $h2 }} text-navy">Keeping&nbsp;materials in&nbsp;use</h2>
            <div class="font-body text-gray-600 text-base lg:text-[17px] leading-relaxed space-y-4 mt-4 lg:max-w-[510px] text-pretty">
                <p>Remanufacturing is one of the seven principles behind Electrolux Professional’s approach to circularity.</p>
                <p>The diagram shows how decisions at the design stage can make it easier to repair equipment, recover components and recycle materials later in a machine’s life.</p>
            </div>
            <a href="{{ route('electrolux') }}" class="inline-block mt-5 font-body font-bold text-navy text-[15px] underline underline-offset-4 hover:text-[#148af4]">Our Electrolux Professional partnership <span aria-hidden="true">→</span></a>
        </div>
        <figure class="w-full max-w-[555px] mx-auto">
            <img src="/images/pages/rvive/seven-rs.webp" alt="{{ $sevenRs }}" width="524" height="361" loading="lazy" decoding="async" class="w-full h-auto">
            <figcaption class="flex flex-wrap items-center justify-center sm:justify-between gap-x-2 font-body text-xs text-gray-600 mt-2">
                The 7Rs of circularity · Electrolux Professional
                <button type="button" aria-haspopup="dialog" data-ga-cta="rvive-diagram" onclick="document.getElementById('seven-rs-dialog').showModal()"
                        class="font-bold text-navy underline underline-offset-2 text-[13px] min-h-[44px] px-2">Enlarge +<span class="sr-only"> the 7Rs diagram</span></button>
            </figcaption>
        </figure>
    </div>
    {{-- showModal() keeps the focus inside, closes with Escape and gives the focus back to the button. --}}
    <dialog id="seven-rs-dialog" aria-labelledby="seven-rs-title" class="text-navy w-[min(92vw,730px)] rounded-xl p-5 m-auto backdrop:bg-navy/80">
        <form method="dialog" class="flex items-center justify-between gap-3 mb-3">
            <h3 id="seven-rs-title" class="font-heading font-bold text-base sm:text-lg">The 7Rs of circularity</h3>
            <button class="bg-navy hover:bg-navy/90 text-white font-body font-bold text-sm px-4 py-2.5 rounded-md">Close</button>
        </form>
        <div class="overflow-x-auto"><img src="/images/pages/rvive/seven-rs.webp" alt="{{ $sevenRs }}" width="524" height="361" loading="lazy" class="w-full min-w-[502px] h-auto"></div>
        <p class="font-body text-[15px] text-gray-600 leading-relaxed mt-3">Redesign · Remanufacture · Reduce · Return + Reclaim · Recycle · Reuse · Repair</p>
    </dialog>
</section>

{{-- 9. ENVIRONMENTAL INDICATORS --}}
<section class="relative overflow-hidden bg-navy text-white text-center py-11 lg:py-[68px]">
    <img src="/images/pages/rvive/forest-impact.webp" alt="" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0" style="background:linear-gradient(90deg,rgba(1,30,65,0.95),rgba(1,30,65,0.5)),rgba(2,24,34,0.45);"></div>
    <div class="relative {{ $wrap }}">
        <p class="{{ $eyebrow }}">Electrolux Professional R+vive</p>
        <h2 class="{{ $h2 }} mb-4 lg:mb-9">Benefits for the planet</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-white/30">
            @foreach ([
                ['Circularity score', '68%', 'On the Circular Transition Indicator, more than twice the score of an equivalent new machine.'],
                ['Up to', '65%', 'Of the original washer’s weight recovered in the remanufacturing process.'],
                ['Up to', '25%', 'Reduction in water and utility use reported by Electrolux Professional.'],
            ] as [$label, $figure, $text])
            <div class="py-6 md:py-0 md:px-6">
                <p class="font-body font-bold text-[17px]">{{ $label }}</p>
                <p class="font-heading font-bold text-6xl lg:text-[clamp(60px,6.2vw,88px)] leading-tight tracking-tight">{{ $figure }}</p>
                <p class="font-body text-base leading-relaxed mt-2 max-w-[315px] mx-auto text-balance">{{ $text }}</p>
            </div>
            @endforeach
        </div>
        <div class="font-body text-[13px] leading-relaxed text-[#ebf1f5] max-w-[835px] mx-auto mt-4 lg:mt-9">
            <a href="{{ $campaign }}" target="_blank" rel="noopener" data-ga-cta="rvive-programme-figures"
               class="inline-block font-bold underline underline-offset-4 mb-1.5 hover:text-white/80">Electrolux Professional global programme figures <span aria-hidden="true">↗</span><span class="sr-only"> (opens in a new tab)</span></a>
            <p class="text-balance">These figures describe the global R+vive programme. Electrolux Professional does not specify a comparison baseline for the 25% figure on its campaign page.</p>
        </div>
    </div>
</section>

{{-- 10. R+VIVE IN IRELAND --}}
<section class="py-11 lg:py-16" style="background:#f3f6f9;">
    <div class="{{ $wrap }} grid grid-cols-1 lg:grid-cols-[1fr_1.24fr] gap-5 lg:gap-[7%] items-center">
        <div>
            <p class="{{ $eyebrow }} text-navy">Irish Laundry Systems</p>
            <h2 class="{{ $h2 }} text-navy">R+vive in Ireland</h2>
        </div>
        <p class="font-body text-gray-600 text-base lg:text-[17px] leading-relaxed text-pretty">
            Electrolux Professional is introducing R+vive in stages across different markets. In Ireland, we consider how R+vive could fit individual projects, depending on local demand, the requirements of each site and whether suitable equipment becomes available.
        </p>
    </div>
</section>

{{-- 11. FAQ --}}
<section class="bg-white py-12 lg:py-20">
    <div class="max-w-[990px] mx-auto px-6 sm:px-10">
        <div class="text-center mb-8">
            <p class="{{ $eyebrow }} text-navy">R+vive</p>
            <h2 class="{{ $h2 }} text-navy">Frequently asked questions</h2>
        </div>
        <div class="border-b border-gray-200">
            @foreach ([
                'What is R+vive?' => 'R+vive is an Electrolux Professional initiative that gives existing commercial washing machines a second life through factory remanufacturing.',
                'How does remanufacturing differ from refurbishment?' => 'Refurbishment can vary in scope. For R+vive, the manufacturer dismantles the washer completely, rebuilds it and tests the finished machine.',
                'What happens to the original components?' => 'The factory team assesses the parts after dismantling. Components suitable for reuse are incorporated into the rebuild alongside new parts.',
                'How are R+vive washers tested?' => 'Electrolux Professional checks the rebuilt washer against its specifications. The 30,000-cycle figure refers to testing of the model design, rather than a guaranteed lifespan for an individual machine.',
                'What are the environmental benefits?' => 'Keeping components in use reduces demand for new materials and can reduce waste. The circularity score measures how resources circulate through the system. It is separate from energy use and carbon emissions.',
                'Is R+vive available in Ireland?' => 'We have no confirmed dates for individual machines. Any availability will depend on local allocations and the requirements of each project.',
            ] as $question => $answer)
            <details class="group border-t border-gray-200">
                <summary class="flex items-center justify-between gap-4 py-5 cursor-pointer list-none [&::-webkit-details-marker]:hidden font-heading font-bold text-navy text-base sm:text-lg leading-snug focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#148af4]">
                    {{ $question }}
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 16 16" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 8h14"/><path class="group-open:hidden" d="M8 1v14"/></svg>
                </summary>
                <p class="font-body text-gray-600 text-base leading-relaxed max-w-[780px] pb-6 text-pretty">{{ $answer }}</p>
            </details>
            @endforeach
        </div>
    </div>
</section>

{{-- 12. INFORMATION FORM (asks for no phone, sector or location: ContactController fills those in) --}}
<section id="enquire" class="bg-navy py-11 lg:py-[72px] scroll-mt-20">
    <div class="{{ $wrap }} grid grid-cols-1 lg:grid-cols-[1fr_1.24fr] gap-6 lg:gap-[7%] items-start">
        <div>
            <h2 class="{{ $h2 }} text-white">Would you like to learn more about R+vive?</h2>
            <p class="font-body text-white text-base leading-relaxed mt-4 max-w-[480px] text-pretty">
                If you have a question about the equipment, the remanufacturing process or how R+vive might apply to your project, please contact our team.
            </p>
        </div>
        <div>
            @include('components.form-feedback', ['target' => 'enquire'])
            <x-form :source="\App\Http\Controllers\ContactController::RVIVE" request-type="other" urgency="planning" look="navy" ids="rv" class="space-y-4" data-keep-source>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form.field name="name" placeholder="" autocomplete="name" maxlength="255" />
                    <x-form.field name="company" :required="false" placeholder="" autocomplete="organization" maxlength="255">
                        <x-slot:label>Company <span class="font-light text-xs text-[#dce7f1]">(optional)</span></x-slot:label>
                    </x-form.field>
                </div>
                <x-form.field name="email" placeholder="" autocomplete="email" maxlength="255" />
                <x-form.field name="message" label="Message" type="textarea" required maxlength="2000" />
                <x-form.consent :marketing="false" />
                <button type="submit" class="inline-flex items-center justify-center bg-white hover:bg-white/90 text-navy font-body font-bold text-[15px] px-6 py-3.5 rounded-md transition-colors focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-[3px] focus-visible:outline-white">
                    Request Information
                </button>
            </x-form>
        </div>
    </div>
</section>

@endsection
