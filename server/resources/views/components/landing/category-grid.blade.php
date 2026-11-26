@props(['categories' => []])

<section class="w-full">
    <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="max-w-7xl mx-auto px-4 py-8 sm:py-14 lg:py-24 transition-all duration-700 ease-out">
        {{-- Header row --}}
        <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
            <div>
                <h2 class="text-2xl lg:text-4xl font-bold text-white"><span class="mr-2 inline-block h-2 w-2 rounded-full bg-brand align-middle"></span>Shop by what’s available</h2>
                <p class="mt-3 max-w-xl text-base text-white/90">Browse student essentials, academic resources, and campus listings curated directly for the Gordon College community</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-lg text-white underline underline-offset-4 hover:text-white/80">Explore Category &gt;</a>
        </div>

        @if (empty($categories))
            <div class="mt-12">
                <x-ui.empty-state title="No categories" message="Categories will appear here." />
            </div>
        @else
            {{-- Loops over the array, one card per item. Responsive: 1 per row on mobile, 2 on tablet, 4 on desktop. --}}
            <div class="mt-6 grid grid-cols-2 gap-2 sm:mt-12 sm:gap-4 lg:grid-cols-4 lg:gap-6">
                @foreach ($categories as $category)
                    {{-- group = children can react to hover/focus with group-hover:/group-focus-visible: --}}
                    <a href="{{ route('products.index', ['category' => $category['slug']]) }}"
                       x-data="reveal" data-reveal-delay="{{ $loop->index * 100 }}"
                       :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                        class="group relative block w-full aspect-[4/5] sm:aspect-[2/3] overflow-hidden rounded-xl sm:rounded-2xl bg-gray-800 shadow-md sm:shadow-lg ring-1 ring-white/10 transition-all duration-500 ease-out hover:-translate-y-0.5 sm:hover:-translate-y-1 hover:ring-brand/40 hover:shadow-brand/20 hover:shadow-2xl focus:outline-none focus-visible:-translate-y-1 focus-visible:shadow-2xl focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-black motion-reduce:transition-none">
                        @if (file_exists(public_path($category['image'])))
                            <img src="{{ asset($category['image']) }}" alt="" loading="lazy" decoding="async"
                                 class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105 group-focus-visible:scale-105 motion-reduce:transition-none">
                        @else
                            {{-- Neutral fallback gradient; renders if the image is missing --}}
                            {{-- TODO(manual): image {{ $category['image'] }} (portrait 2:3, category photo) --}}
                            <div class="absolute inset-0 bg-gradient-to-br from-gray-200 via-gray-300 to-gray-400"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-2.5 sm:p-4 text-white">
                            <h3 class="text-sm sm:text-lg font-semibold leading-tight line-clamp-2 sm:line-clamp-none">{{ $category['title'] }}</h3>
                            <p class="hidden sm:block sm:mt-1 sm:text-xs sm:italic sm:text-white/80 sm:line-clamp-3">{{ $category['description'] }}</p>
                            <span class="mt-1.5 inline-block text-[10px] sm:mt-3 sm:text-xs font-semibold underline underline-offset-2">{{ $category['cta'] }} &gt;&gt;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
