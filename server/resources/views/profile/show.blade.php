<x-main-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                <div class="h-24 sm:h-32 lg:h-40 bg-gray-200"></div>
                <div class="p-6 flex flex-col sm:flex-row items-center sm:items-start gap-6 text-center sm:text-left">
                    <div class="relative -mt-12 sm:-mt-16 shrink-0">
                        <div class="h-24 w-24 sm:h-28 sm:w-28 rounded-full overflow-hidden border-4 border-white shadow bg-gray-200 flex items-center justify-center text-gray-400">
                            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                    </div>
                    <div class="flex-1 pt-2 min-w-0">
                        <h1 class="text-3xl font-bold text-gray-900 break-words">{{ $seller['name'] }}</h1>
                        <p class="text-gray-500 font-medium mt-1">{{ $seller['title'] ?? '' }}</p>
                        <p class="text-sm text-gray-400 mt-2">{{ $seller['reviews'] ?? 0 }} Ratings</p>
                    </div>
                </div>
            </div>

            <h2 class="text-xl font-bold text-gray-900 mb-4">Listings</h2>
            @if (empty($listings))
                <x-ui.empty-state title="No listings yet" message="This seller has not posted any items yet." />
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($listings as $listing)
                        <x-products.product-card :product="$listing" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-main-layout>
