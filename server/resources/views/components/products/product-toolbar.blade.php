@php
    $sortOptions = ['Most Recent', 'Price: Low to High', 'Price: High to Low', 'Rating'];
@endphp
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <h2 class="text-2xl font-bold text-gray-900">Products</h2>

    <div class="flex flex-col sm:flex-row gap-4 items-center">
        {{-- Search Input --}}
        <div class="relative w-full sm:w-64">
            <input type="text" maxlength="50" x-model="searchQuery" placeholder="Search Product"
                   class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-brand focus:border-brand outline-none transition text-sm">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        {{-- Sort Dropdown --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open"
                    class="flex items-center justify-between w-full sm:w-auto px-4 py-2 bg-brand-100 text-brand rounded-lg text-sm font-medium hover:bg-brand-200 transition">
                <span x-text="'Sort by: ' + sortOption"></span>
                <svg class="w-4 h-4 ml-2" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="transition: transform 0.2s"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>

            <div x-show="open" @click.outside="open = false"
                 x-cloak
                 class="absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-lg shadow-lg z-10 py-1 text-sm">
                @foreach($sortOptions as $option)
                    <button @click="sortOption = '{{ $option }}'; open = false"
                            class="w-full text-left block px-4 py-2 hover:bg-gray-100 text-gray-700 transition"
                            :class="sortOption === '{{ $option }}' ? 'bg-gray-50 font-semibold text-brand' : ''">
                        {{ $option }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</div>
