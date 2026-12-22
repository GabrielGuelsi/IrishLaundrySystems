{{-- The checkboxes of one filter of <x-finder>. --}}
@props(['keyName', 'filter'])
<div class="space-y-2.5">
    @foreach ($filter['options'] as [$value, $label, $count])
    <label class="flex items-center justify-between cursor-pointer group">
        <span class="flex items-center gap-2.5">
            <input type="checkbox" value="{{ $value }}" x-model="picked.{{ $keyName }}" class="w-4 h-4 rounded border-gray-300 accent-[#148af4] cursor-pointer">
            <span class="font-body text-sm text-gray-600 group-hover:text-navy transition-colors">{{ $label }}</span>
        </span>
        @if ($filter['counts'] ?? true)
        <span class="font-body text-xs text-gray-400">{{ $count }}</span>
        @endif
    </label>
    @endforeach
</div>
