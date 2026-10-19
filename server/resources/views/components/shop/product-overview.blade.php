@php
    // Since we are in frontend-only mode, we use a fallback for the product data
    // In the real app, this would be passed from the controller
    $product = $product ?? [
        'name' => '[Product name]',
        'rating' => 4.3,
        'description' => '[Short description]',
        'tags' => ['[Tag 1]', '[Tag 2]'],
        'availability' => '[Availability]',
        'price' => '[Price]',
    ];
    $thumbnails = $thumbnails ?? ['[Thumb 1]', '[Thumb 2]', '[Thumb 3]', '[Thumb 4]', '[Thumb 5]'];
@endphp
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden p-6" x-data="{ activeThumb: 0, qty: 1 }">
    <div class="flex flex-col md:flex-row gap-8">
        {{-- Gallery --}}
        <div class="w-full md:w-1/2 space-y-4">
            <div class="aspect-square bg-gray-200 rounded-xl flex items-center justify-center relative overflow-hidden">
                {{-- TODO(manual): image --}}
                <span class="text-gray-400 font-medium">[Main Product Image]</span>
            </div>
            <div class="flex gap-2 overflow-x-auto pb-2">
                @foreach($thumbnails as $index => $thumb)
                    <button @click="activeThumb = {{ $index }}"
                            :class="activeThumb === {{ $index }} ? 'ring-2 ring-[#008F4C] border-transparent' : 'border-gray-200'"
                            class="w-16 h-16 rounded-lg bg-gray-200 border flex-shrink-0 overflow-hidden transition">
                        {{-- TODO(manual): image --}}
                        <span class="text-[8px] text-gray-400 flex items-center justify-center h-full">{{ $thumb }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Details --}}
        <div class="w-full md:w-1/2 flex flex-col">
            <h1 class="text-2xl font-bold text-gray-900 leading-tight mb-2">{{ $product['name'] }}</h1>

            <div class="flex items-center gap-2 mb-4">
                <span class="text-sm text-gray-500">Ratings: {{ $product['rating'] }}</span>
                <div class="flex items-center gap-0.5">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-3 h-3 {{ $i < floor($product['rating']) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
            </div>

            <p class="text-gray-600 text-sm mb-6 leading-relaxed">{{ $product['description'] }}</p>

            <div class="flex flex-wrap gap-2 mb-6">
                @foreach($product['tags'] as $tag)
                    <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-full border border-gray-200">{{ $tag }}</span>
                @endforeach
                <span class="px-2 py-1 bg-[#D1FADF] text-[#008F4C] text-xs font-bold rounded-full">{{ $product['availability'] }}</span>
            </div>

            <div class="mt-auto">
                <div class="text-2xl font-bold text-gray-900 mb-4">Price: {{ $product['price'] }}</div>

                <div class="flex items-center gap-4 mb-6">
                    <span class="text-sm font-medium text-gray-700">Quantity:</span>
                    <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                        <button @click="qty > 1 ? qty-- : null" class="px-3 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-r">-</button>
                        <span class="px-4 py-1 text-sm font-semibold w-12 text-center" x-text="qty"></span>
                        <button @click="qty++" class="px-3 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 border-l">+</button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <button class="w-full py-3 rounded-xl bg-[#008F4C] text-white text-sm font-semibold hover:bg-[#00B2B2] transition-colors">Buy Now</button>
                    <a href="#" class="w-full py-3 px-4 bg-[#00B2B2] text-white rounded-xl text-sm font-semibold text-center hover:opacity-90 transition">Add to Cart</a>
                    <button class="w-full py-3 rounded-xl border border-[#008F4C] text-[#008F4C] text-sm font-semibold hover:bg-[#D1FADF] transition-colors">Reviews</button>
                    <a href="#" class="w-full py-3 px-4 bg-[#00B2B2] text-white rounded-xl text-sm font-semibold text-center hover:opacity-90 transition">View Seller</a>
                </div>
            </div>
        </div>
    </div>
</div>
