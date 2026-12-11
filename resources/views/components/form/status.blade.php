{{-- "Request received" or the list of errors, shown above the form after a send. --}}
@if (session('success'))
<div class="bg-green-50 border border-green-200 rounded-xl p-5 mb-6">
    <div class="flex items-start gap-3">
        <svg class="w-6 h-6 text-green-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
        </svg>
        <div>
            <p class="font-heading font-bold text-green-700 text-sm mb-1">Request received</p>
            <p class="font-body text-gray-700 text-sm leading-relaxed">{{ session('success') }}</p>
        </div>
    </div>
</div>
@endif
@if ($errors->any())
<div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
    <ul class="space-y-1">
        @foreach ($errors->all() as $error)
        <li class="font-body text-red-600 text-sm flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-red-500 flex-shrink-0"></span>{{ $error }}
        </li>
        @endforeach
    </ul>
</div>
@endif
