{{-- Newsletter sign-up section. Uses the HubSpot form set in Admin → Integrations, or the site's own form while there is none. --}}
@php $newsletterForm = \App\Support\HubSpotForm::parse(\App\Models\Setting::value('hubspot_newsletter_form')); @endphp
<section id="newsletter" class="py-20 lg:py-28 bg-gray-50 border-t border-gray-100 scroll-mt-28">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-20 items-start">
            <div>
                <p class="font-body font-bold text-[#148af4] text-xs uppercase tracking-[0.22em] mb-3">Newsletter</p>
                <h2 class="font-heading font-bold text-navy text-2xl sm:text-4xl lg:text-5xl leading-tight text-balance mb-4">
                    New guides and articles <span style="color:#148af4;">by email</span>
                </h2>
                <p class="font-body text-gray-500 text-base leading-relaxed max-w-md">
                    Sign up to receive new guides, articles and service updates from Irish Laundry Systems.
                </p>
            </div>
            <div class="relative bg-white border border-gray-100 rounded-2xl p-6 lg:p-8">
                @includeWhen(session('newsletter_done') || $errors->getBag('newsletter')->any(), 'components.jump-to', ['target' => 'newsletter'])
                @if (session('newsletter_done'))
                <p class="font-body text-navy text-base leading-relaxed" role="status"><strong class="block mb-1">Thank you for signing up.</strong> We have added your email address to our list.</p>
                @elseif ($newsletterForm)
                <x-hubspot-form :form="$newsletterForm" lead="newsletter" />
                @else
                <x-lead-form :action="route('leads.newsletter')" bag="newsletter" look="outline" ids="newsletter" button="Sign Up" marketing-required>
                    <x-form.field name="email" label="Work Email" />
                </x-lead-form>
                @endif
            </div>
        </div>
    </div>
</section>
