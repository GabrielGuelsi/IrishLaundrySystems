{{--
    Short form of the guide downloads and the newsletter, sent to LeadController. The fields go in the slot.
    bag is the name of its error bag: "download" or "newsletter". look and ids are passed here again because
    the fields in the slot read them from this component.
--}}
@props(['action', 'bag', 'button', 'marketingRequired' => false, 'look' => 'outline', 'ids' => null])
@if ($errors->getBag($bag)->any())
<div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5" role="alert">
    <ul class="space-y-1">
        @foreach ($errors->getBag($bag)->all() as $error)<li class="font-body text-red-600 text-sm">{{ $error }}</li>@endforeach
    </ul>
</div>
@endif
<x-form :action="$action" :source="$bag" :look="$look" :ids="$ids" class="space-y-4">
    {{ $slot }}
    <div class="absolute w-px h-px overflow-hidden" style="left:-9999px" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <x-form.consent
        :privacy-text="$bag === 'newsletter' ? 'I agree to the Privacy Policy and to Irish Laundry Systems using my email address to send the newsletter.' : 'I agree to the Privacy Policy and to Irish Laundry Systems using my details to send this guide.'"
        :marketing-text="\App\Models\Lead::MARKETING_TEXT" :marketing-required="$marketingRequired" />
    <button type="submit" class="inline-flex items-center justify-center gap-2 bg-navy hover:bg-navy/90 text-white font-body font-bold text-sm px-8 py-4 rounded-lg transition-colors w-full sm:w-auto cursor-pointer">{{ $button }}</button>
</x-form>
