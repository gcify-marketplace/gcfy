@php
    $filterGroups = [
        [
            'name' => 'All Products',
            'type' => 'category',
            'options' => [
                ['value' => 'School Supplies', 'label' => 'School Supplies'],
                ['value' => 'School Uniform', 'label' => 'School Uniform'],
                ['value' => 'Tech Items', 'label' => 'Tech Items'],
                ['value' => 'School Books', 'label' => 'School Books'],
                ['value' => 'Digital Services', 'label' => 'Digital Services'],
            ],
        ],
        [
            'name' => 'Product Condition',
            'type' => 'condition',
            'options' => [
                ['value' => 'brand_new', 'label' => 'Brand New'],
                ['value' => 'like_new', 'label' => 'Like New'],
                ['value' => 'annotated_good', 'label' => 'Good'],
                ['value' => 'heavily_used', 'label' => 'Fair'],
            ],
        ],
        [
            'name' => 'Product Location',
            'type' => 'location',
            'options' => [
                ['value' => 'GC Main Campus', 'label' => 'GC Main Campus'],
                ['value' => 'GC Annex Campus', 'label' => 'GC Annex Campus'],
                ['value' => 'Olongapo City', 'label' => 'Olongapo City'],
            ],
        ],
    ];
@endphp
<div class="flex flex-col gap-6">
    {{-- Mobile Toggle --}}
    <div class="lg:hidden">
        <button type="button" @click="filtersOpen = !filtersOpen"
                class="w-full flex items-center justify-between px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700">
            <span>Filters</span>
            <svg class="w-4 h-4" :class="filtersOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="transition: transform 0.2s"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
    </div>

    <div :class="filtersOpen ? 'block' : 'hidden lg:block'">
        <x-ui.card class="p-6 space-y-6">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-lg font-bold text-gray-900">Popular Categories</h3>
                <button type="button"
                        x-show="hasActiveFilters"
                        x-cloak
                        @click="clearFilters()"
                        class="text-xs font-bold text-brand hover:underline">
                    Clear all
                </button>
            </div>

            <div class="space-y-4">
                @foreach($filterGroups as $group)
                    <div x-data="{ open: true }" class="border-b border-gray-200 pb-4 last:border-0">
                        <button type="button" @click="open = !open" class="flex items-center justify-between w-full py-2 text-sm font-semibold text-gray-700 focus:outline-none group">
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 bg-brand-100 rounded-full shadow-sm transition-colors group-hover:bg-brand-200"></div>
                                <span>{{ $group['name'] }}</span>
                            </div>
                            <svg class="w-4 h-4 transition-transform text-gray-500 group-hover:text-brand" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="open" x-cloak class="mt-2 ml-6 space-y-2">
                            @foreach($group['options'] as $option)
                                <label class="flex items-center gap-2 text-sm text-gray-600 hover:text-brand cursor-pointer group">
                                    @if ($group['type'] === 'category')
                                        <input type="checkbox"
                                               @change="selectedCategory = selectedCategory === @js($option['value']) ? 'All' : @js($option['value']); currentPage = 1"
                                               :checked="selectedCategory === @js($option['value'])"
                                               class="rounded border-gray-300 text-brand focus:ring-brand">
                                    @elseif ($group['type'] === 'condition')
                                        <input type="checkbox"
                                               @change="toggleCondition(@js($option['value']))"
                                               :checked="selectedConditions.includes(@js($option['value']))"
                                               class="rounded border-gray-300 text-brand focus:ring-brand">
                                    @else
                                        <input type="checkbox"
                                               @change="toggleLocation(@js($option['value']))"
                                               :checked="selectedLocations.includes(@js($option['value']))"
                                               class="rounded border-gray-300 text-brand focus:ring-brand">
                                    @endif
                                    <span class="group-hover:underline">{{ $option['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </x-ui.card>
    </div>
</div>
