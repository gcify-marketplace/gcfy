{{--
    One product card for the catalog grid.
    Usage:  <x-product-listing.listing-card :listing="$listing" />
    $listing is a plain array for now: title, price, condition, seller, category.
    Later the backend passes a model instead, and the field names stay the same.
--}}
@props(['listing'])

<article class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col">
    {{-- Image placeholder. Replace with <img> once uploads are decided. --}}
    <div class="h-40 bg-gray-200 flex items-center justify-center text-gray-400 text-sm">
        No image
    </div>

    <div class="p-4 flex flex-col flex-1">
        <span class="text-xs font-medium text-brand">{{ $listing['category'] }}</span>
        <h3 class="mt-1 font-semibold text-gray-900">{{ $listing['title'] }}</h3>
        <p class="mt-1 text-xs text-gray-500">
            {{ $listing['condition'] }} &middot; by {{ $listing['seller'] }}
        </p>

        <div class="mt-auto pt-4 flex items-center justify-between">
            <span class="text-lg font-bold text-gray-900">&#8369;{{ number_format($listing['price']) }}</span>
            <x-ui.button variant="outline">View</x-ui.button>
        </div>
    </div>
</article>
