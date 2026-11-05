@php
    $seller = [
        'name' => '[Seller name]',
        'title' => '[College/Degree]',
        'rating' => 4.8,
        'reviews' => 12,
    ];
@endphp
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-gray-200 flex-shrink-0">
                {{-- TODO(manual): image --}}
                <span class="text-[10px] text-gray-400 flex items-center justify-center h-full">Avatar</span>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900">{{ $seller['name'] }}</h3>
                <p class="text-sm text-gray-500">{{ $seller['title'] }}</p>
                <div class="flex items-center gap-1 mt-1">
                    <span class="text-xs font-semibold text-gray-700">{{ $seller['rating'] }}</span>
                    <div class="flex items-center gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-2 h-2 {{ $i <= 4 ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                        <span class="text-xs text-gray-400 ml-1">({{ $seller['reviews'] }} Ratings)</span>
                    </div>
                </div>
            </div>
        </div>
        <a href="#" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-50 transition">View Seller Profile</a>
    </div>
</div>
