@props([
    'eyebrow'           => null,
    'heading'           => 'Ready to understand what your healthcare laundry room is costing you?',
    'body'              => 'Talk to Irish Laundry Systems about your site, equipment, service history and laundry pressure. We will help confirm the right next step.',
    'formTitle'         => 'Request a Healthcare Laundry Assessment',
    'formIntro'         => 'We aim to respond within 24 hours.',
    'buttonText'        => 'Request Healthcare Assessment',
    'showLocationField' => false,
    'equipmentLabel'    => null,
    'messageLabel'      => 'Message / Requirement',
    'messageRequired'   => false,
    'requestTypeLabel'  => 'Request Type',
    'headingSize'       => 'text-2xl sm:text-4xl lg:text-5xl',
    'headingFull'       => false,
])
{{-- Ready to Reduce Downtime Risk — final CTA + contact info + map + short form --}}
<section class="py-20 lg:py-28 bg-navy">
    <div class="max-w-7xl 2xl:max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 2xl:px-16">
        @if ($headingFull)
        <div class="mb-10 lg:mb-14">
            @if ($eyebrow)
            <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-4">{{ $eyebrow }}</p>
            @endif
            <h2 class="font-heading font-bold text-white {{ $headingSize }} mb-4 leading-tight">
                {!! $heading !!}
            </h2>
            <p class="font-body text-blue-200 text-base leading-relaxed">
                {!! $body !!}
            </p>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-stretch">

            {{-- LEFT: heading + contact methods + electrolux + map --}}
            <div class="flex flex-col">
                @unless ($headingFull)
                @if ($eyebrow)
                <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-4">{{ $eyebrow }}</p>
                @endif
                <h2 class="font-heading font-bold text-white {{ $headingSize }} mb-4 leading-tight">
                    {!! $heading !!}
                </h2>
                <p class="font-body text-blue-200 text-base leading-relaxed mb-8">
                    {!! $body !!}
                </p>
                @endunless

                <div class="space-y-4 mb-8">
                    {{-- Phone --}}
                    <a href="tel:+35314910402" class="flex items-center gap-3 text-gray-200 hover:text-white transition-colors group">
                        <div class="flex-shrink-0">
                            <x-icon class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>
                            </x-icon>
                        </div>
                        <div>
                            <p class="font-body font-bold text-white text-sm">+353 1 491 0402</p>
                            <p class="font-body text-gray-400 text-xs">Mon–Fri, 8am–5pm</p>
                        </div>
                    </a>

                    {{-- Email --}}
                    <a href="mailto:contact@irishlaundrysystems.com" class="flex items-center gap-3 text-gray-200 hover:text-white transition-colors group">
                        <div class="flex-shrink-0">
                            <x-icon class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                            </x-icon>
                        </div>
                        <div>
                            <p class="font-body font-bold text-white text-sm">contact@irishlaundrysystems.com</p>
                            <p class="font-body text-gray-400 text-xs">We aim to respond within 24 hours</p>
                        </div>
                    </a>

                    {{-- Address --}}
                    <div class="flex items-start gap-3 text-gray-200">
                        <div class="flex-shrink-0 mt-0.5">
                            <x-icon class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                            </x-icon>
                        </div>
                        <div>
                            <p class="font-body font-bold text-white text-sm">Irish Laundry Systems</p>
                            <p class="font-body text-gray-400 text-xs leading-relaxed">Dublin, Ireland</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('electrolux') }}" class="inline-flex items-center gap-2 text-steel-light hover:text-white font-body text-sm transition-colors">
                    Authorised Electrolux Professional Partner
                    <x-icon class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                    </x-icon>
                </a>
            </div>

            {{-- RIGHT: Form --}}
            <div id="cta-form" class="bg-white rounded-xl p-6 lg:p-8 shadow-card scroll-mt-28">
                <h3 class="font-heading font-bold text-navy text-xl mb-1">{{ $formTitle }}</h3>
                <p class="font-body text-gray-500 text-sm mb-6">{{ $formIntro }}</p>

                @include('components.form-feedback', ['target' => 'cta-form'])

                <x-form :source="$pageSource ?? 'sector_cta'" look="steel" ids="cta" urgency="this_week" :location="$showLocationField ? null : 'Not specified'" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-form.field name="name" />
                        <x-form.field name="company" placeholder="Company or organisation" />
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-form.field name="phone" placeholder="+353..." />
                        <x-form.field name="email" />
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-form.field name="sector" :options="['healthcare' => 'Healthcare', 'hospitality' => 'Hospitality', 'care' => 'Care Facilities', 'commercial' => 'Commercial & Industrial', 'other' => 'Other']" />
                        <x-form.field name="request_type" :label="$requestTypeLabel" required empty="What do you need?" :options="[
                            'contract' => 'Preventive Maintenance',
                            'rental' => 'Equipment Rental',
                            'breakdown' => 'Breakdown / Repair',
                            'parts' => 'Support & Aftercare',
                            'equipment_quote' => 'Equipment Purchase / Quote',
                        ]" />
                    </div>
                    @if ($showLocationField)
                    <x-form.field name="location" placeholder="Town / county" />
                    @endif
                    @if ($equipmentLabel)
                    <x-form.field name="equipment" :label="$equipmentLabel" placeholder="What is on site today?" maxlength="500" />
                    @endif
                    <x-form.field name="message" type="textarea" rows="3" :label="$messageLabel" :required="$messageRequired" placeholder="Tell us what is under pressure, what equipment is involved and what needs to happen next." />
                    <x-form.consent />

                    <button type="submit"
                            class="w-full bg-[#148af4] hover:bg-[#148af4]/90 text-white font-body font-bold py-3.5 px-6 rounded-lg text-base transition-colors duration-200 cursor-pointer">
                        {{ $buttonText }}
                    </button>
                </x-form>
            </div>

        </div>
    </div>
</section>
