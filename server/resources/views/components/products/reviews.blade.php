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
                        <span class="text-xs font-semibold text-gray-700">{{ $review['rating'] }}</span>
                        <div class="flex items-center gap-0.5">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-2 h-2 {{ $i < floor($review['rating']) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $review['comment'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
