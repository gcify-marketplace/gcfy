<div class="group relative bg-white rounded-xl border border-gray-200 p-4 shadow-sm hover:shadow-md transition h-full flex flex-col">
    <div class="relative rounded-lg overflow-hidden mb-4 aspect-square">
        <img src="{{ $product['image'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="{{ $product['name'] }}">
    </div>
    <div class="flex-grow">
        <h4 class="font-bold text-gray-900 group-hover:text-blue-600 transition line-clamp-2">{{ $product['name'] }}</h4>
        <div class="flex items-center justify-between text-xs text-gray-500 mt-1 mb-3">
            <span class="flex items-center">
                <svg class="w-3 h-3 text-yellow-400 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.95//path></svg>
                {{ $product['rating'] }} ({{ $product['reviews'] }} Reviews)
            </span>
            <span class="px-2 py-1 bg-gray-100 rounded-full text-[10px] font-medium text-gray-600">{{ $product['sold'] }} Sold</span>
        </div>
    </div>
    <div class="mt-auto pt-4 border-t border-gray-50">
        <div class="flex items-center justify-between mb-3">
            <p class="text-lg font-bold text-gray-900">Php {{ number_format($product['price'], 2) }}</p>
        </div>
        <div class="flex space-x-2">
            @if($isOwner)
                <div class="flex-1 text-center py-2 bg-gray-100 text-gray-500 text-xs font-semibold rounded-lg italic">
                    Your listing
                </div>
            @else
                <button class="flex-1 py-2 bg-white border border-gray-300 text-gray-700 text-xs font-semibold rounded-lg hover:bg-gray-50 transition" title="Add to Cart">
                    Add to Cart
                </button>
                <button class="flex-1 py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm" title="Buy Now">
                    Buy Now
                </button>
            @endif
        </div>
    </div>
</div>
