@php
    $location = [
        'name' => '[Location name]',
    ];
@endphp
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-bold text-gray-900">Meet Up Location</h2>
        <a href="#" class="text-sm font-semibold text-brand hover:underline">Open in Maps</a>
    </div>
    <div class="mb-4">
        <p class="text-sm text-gray-600">{{ $location['name'] }}</p>
    </div>
    <div class="w-full aspect-[21/9] bg-gray-200 rounded-xl flex items-center justify-center overflow-hidden">
        {{-- TODO(manual): image --}}
        <span class="text-gray-400 font-medium">[Map Image Placeholder]</span>
    </div>
</div>
