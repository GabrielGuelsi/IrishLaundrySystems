@props([
    'pageSource'    => 'contact',
    'buttonText'    => 'Send Request',
    'showSiteCount' => false,
])
{{-- Shared enquiry form — used by /contact and /request-assessment.
     Field values match the ContactController validation exactly. --}}
<x-form :source="$pageSource" class="space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-form.field name="name" label="Full name" />
        <x-form.field name="company" label="Company" placeholder="Company or organisation" />
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-form.field name="email" />
        <x-form.field name="phone" />
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-form.field name="request_type" label="Enquiry type" required empty="Select enquiry type" :options="[
            'contract' => 'Preventive maintenance contract',
            'rental' => 'Equipment rental',
            'breakdown' => 'Repairs & call-outs',
            'equipment_quote' => 'New equipment / quote',
            'parts' => 'Support, parts & aftercare',
            'other' => 'General enquiry',
        ]" />
        <x-form.field name="sector" :options="['healthcare' => 'Healthcare', 'hospitality' => 'Hospitality', 'care' => 'Care facilities', 'commercial' => 'Commercial & industrial']" />
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-form.field name="urgency" label="Timeframe" required empty="When do you need this?" :options="[
            'today' => 'Urgent / today',
            '24_48h' => 'Within 24–48 hours',
            'this_week' => 'This week',
            'planning' => 'Planning ahead',
        ]" />
        <x-form.field name="location" label="Site location / county" />
    </div>
    @if ($showSiteCount)
    {{-- Number of sites --}}
    <div>
        <label class="block font-body text-sm font-light text-gray-700 mb-2">Number of sites</label>
        <div class="flex flex-wrap gap-3">
            @foreach ([['1', '1 site'], ['2-5', '2–5 sites'], ['6+', '6+ sites']] as [$val, $label])
            <label class="cursor-pointer">
                <input type="radio" name="site_count" value="{{ $val }}" class="sr-only peer" {{ old('site_count') === $val ? 'checked' : '' }}>
                <div class="border-2 border-gray-200 rounded-lg px-4 py-2 text-sm font-body font-bold text-gray-600 peer-checked:border-navy peer-checked:bg-navy peer-checked:text-white hover:border-navy transition-all cursor-pointer">{{ $label }}</div>
            </label>
            @endforeach
        </div>
    </div>
    @endif
    <x-form.field name="equipment" placeholder="Type, brand or model">
        <x-slot:label>Equipment details <span class="text-gray-400 font-light text-xs">(if known)</span></x-slot:label>
    </x-form.field>
    <x-form.field name="message" type="textarea" rows="5" label="Request details" placeholder="Tell us what you need, any equipment details and the effect on your operation, if relevant." />
    <div class="space-y-2">
        <x-form.consent />
    </div>

    <div class="pt-1">
        <button type="submit" class="inline-flex items-center gap-2 bg-navy hover:bg-[#0a2550] text-white font-body font-bold px-8 py-3.5 rounded-lg text-sm transition-colors duration-200 cursor-pointer">
            {{ $buttonText }}
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </button>
    </div>
</x-form>
