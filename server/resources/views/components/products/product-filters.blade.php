@php
    $filterGroups = [
        'All Products' => [
            'icon' => 'folder',
            'options' => ['School Supplies', 'School Uniform', 'Tech Items', 'School Books', 'Digital Services'],
        ],
        'Product Condition' => [
            'icon' => 'tag',
            'options' => ['Brand New', 'Like New', 'Used Once', 'Good', 'Fair'],
        ],
        'Product Location' => [
            'icon' => 'map-pin',
            'options' => ['GC Main Campus', 'GC Annex Campus', 'Olongapo City'],
        ],
    ];
@endphp
<div class="flex flex-col gap-6">
    {{-- Mobile Toggle --}}
    <div class="lg:hidden">
        <button @click="filtersOpen = !filtersOpen"
                class="w-full flex items-center justify-between px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700">
            <span>Filters</span>
            <svg class="w-4 h-4" :class="filtersOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="transition: transform 0.2s"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
    </div>

    <div :class="filtersOpen ? 'block' : 'hidden lg:block'">
        <x-ui.card class="p-6 space-y-6">
            <h3 class="text-lg font-bold text-gray-900">Popular Categories</h3>

            <div class="space-y-4">
                @foreach($filterGroups as $groupName => $group)
                    <div x-data="{ open: true }" class="border-b border-gray-200 pb-4 last:border-0">
                        <button @click="open = !open" class="flex items-center justify-between w-full py-2 text-sm font-semibold text-gray-700 focus:outline-none group">
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 bg-[#D9EED5] rounded-full shadow-sm transition-colors group-hover:bg-green-200"></div>
                                <span x-text="'{{ $groupName }}'"></span>
                            </div>
                            <svg class="w-4 h-4 transition-transform text-gray-400 group-hover:text-[#D9EED5]" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="open" x-cloak class="mt-2 ml-6 space-y-2">
                            @foreach($group['options'] as $option)
                                <label class="flex items-center gap-2 text-sm text-gray-600 hover:text-green-700 cursor-pointer group">
                                    <input type="checkbox"
                                           @click="selectedCategory === '{{ $option }}' ? selectedCategory = 'All' : selectedCategory = '{{ $option }}'"
                                           :checked="selectedCategory === '{{ $option }}'"
                                           class="rounded border-gray-300 text-[#D9EED5] focus:ring-[#D9EED5]">
                                    <span class="group-hover:underline" x-text="'{{ $option }}'"></span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</div>
