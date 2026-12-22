{{-- The two consent boxes of an <x-form>: privacy policy (required) and marketing (optional; :marketing="false" leaves it out). --}}
@aware(['look' => 'soft', 'ids' => null])
@props([
    'marketing' => true, 'marketingRequired' => false,
    'privacyText' => 'I agree to the Privacy Policy and to Irish Laundry Systems using my details to respond to this enquiry.',
    'marketingText' => 'I would like to receive occasional updates from Irish Laundry Systems. Optional.',
])
@php
    // [privacy row, marketing row, checkbox, privacy text, marketing text, asterisk, link]
    [$row, $row2, $box, $text, $text2, $star, $link] = [
        'steel' => [
            'flex items-start gap-2.5', 'flex items-start gap-2.5',
            'mt-0.5 w-4 h-4 rounded border-border text-steel focus:ring-steel/30 cursor-pointer flex-shrink-0',
            'font-body text-gray-500 text-xs leading-relaxed cursor-pointer', 'font-body text-gray-400 text-xs leading-relaxed cursor-pointer',
            'text-red-500', 'text-steel underline hover:text-navy',
        ],
        'bold' => [
            'flex items-start gap-3 cursor-pointer pt-1', 'flex items-start gap-3 cursor-pointer',
            'mt-0.5 w-4 h-4 rounded border-border text-steel focus:ring-steel flex-shrink-0',
            'font-body text-xs text-gray-600 leading-relaxed', 'font-body text-xs text-gray-400 leading-relaxed',
            'text-red-500', 'text-steel underline hover:text-navy',
        ],
        'navy' => [
            'flex items-start gap-3 cursor-pointer', 'flex items-start gap-3 cursor-pointer',
            'mt-0.5 w-4 h-4 rounded border-[#aac1d7] text-[#148af4] flex-shrink-0 cursor-pointer',
            'font-body text-xs text-[#dce7f1] leading-relaxed', 'font-body text-xs text-[#dce7f1] leading-relaxed',
            'text-white/70', 'underline hover:text-white transition-colors',
        ],
        'compact' => [
            'flex items-start gap-2 pt-1', 'flex items-start gap-2',
            'mt-1 accent-[#148af4]',
            'font-body text-gray-500 text-xs leading-relaxed', 'font-body text-gray-400 text-xs leading-relaxed',
            'text-red-400', 'underline hover:text-navy transition-colors',
        ],
    ][$look] ?? [
        'flex items-start gap-3 cursor-pointer', 'flex items-start gap-3 cursor-pointer',
        'mt-0.5 w-4 h-4 rounded border-gray-300 text-navy focus:ring-navy/30 flex-shrink-0 cursor-pointer',
        'font-body text-xs text-gray-500 leading-relaxed', 'font-body text-xs text-gray-400 leading-relaxed',
        'text-red-400', 'underline hover:text-navy transition-colors',
    ];
@endphp
<label class="{{ $row }}">
    <input type="checkbox" name="gdpr_consent" value="1" required @checked(old('gdpr_consent')) class="{{ $box }}">
    <span class="{{ $text }}">
        {{ $privacyText }} <span class="{{ $star }}">*</span>
        <a href="{{ route('privacy') }}" class="{{ $link }}" target="_blank">Privacy Policy</a>.
    </span>
</label>
@if ($marketing)
<label class="{{ $row2 }}">
    <input type="checkbox" name="marketing_consent" value="1" @required($marketingRequired) @checked(old('marketing_consent')) class="{{ $box }}">
    <span class="{{ $text2 }}">{{ $marketingText }}@if ($marketingRequired) <span class="{{ $star }}">*</span>@endif</span>
</label>
@endif
