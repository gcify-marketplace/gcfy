@php
    $reviews = [
        [
            'user' => '[User 1]',
            'date' => '[Date 1]',
            'rating' => 4.5,
            'comment' => '[Comment 1]',
        ],
        [
            'user' => '[User 2]',
            'date' => '[Date 2]',
            'rating' => 3.5,
            'comment' => '[Comment 2]',
        ],
    ];
@endphp
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8">
    <h2 class="text-lg font-bold text-gray-900 mb-6">Reviews and Ratings</h2>
    <div class="space-y-6">
        @foreach($reviews as $review)
            <div class="flex gap-4 pb-6 border-b border-gray-50 last:border-0 last:pb-0">
                <div class="w-12 h-12 rounded-full bg-gray-200 flex-shrink-0">
                    {{-- TODO(manual): image --}}
                    <span class="text-[8px] text-gray-400 flex items-center justify-center h-full">Avatar</span>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between mb-1">
                        <h4 class="font-bold text-gray-900 text-sm">{{ $review['user'] }}</h4>
                        <span class="text-xs text-gray-400">{{ $review['date'] }}</span>
                    </div>
                    <div class="flex items-center gap-1 mb-2">
                        <x-ui.rating :value="$review['rating']" size="sm" />
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $review['comment'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
