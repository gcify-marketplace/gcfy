@php
    $location = [
        'name' => 'Gordon College, Olongapo City, Zambales',
        'mapsUrl' => 'https://www.google.com/maps/search/?api=1&query=Gordon+College+Olongapo+City+Zambales',
        'embedUrl' => 'https://www.google.com/maps?q=Gordon+College+Olongapo+City+Zambales&t=k&z=17&output=embed',
    ];
@endphp
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-bold text-gray-900">Meet Up Location</h2>
        <a href="{{ $location['mapsUrl'] }}" target="_blank" rel="noopener" class="text-sm font-semibold text-brand hover:underline">Open in Maps</a>
    </div>
    <div class="mb-4">
        <p class="text-sm text-gray-600">{{ $location['name'] }}</p>
    </div>
    <div class="w-full aspect-video max-h-72 bg-gray-200 rounded-xl overflow-hidden">
        <iframe
            src="{{ $location['embedUrl'] }}"
            title="Meet up location map"
            class="w-full h-full border-0"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen></iframe>
    </div>
</div>
