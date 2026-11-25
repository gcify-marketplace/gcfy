@php
    $categories = [
        ['name' => 'Tech Items', 'image' => asset('images/productList/Category Card/Tech_Items.jpg')],
        ['name' => 'School Supplies', 'image' => asset('images/productList/Category Card/School_Supplies.jpg')],
        ['name' => 'School Uniform', 'image' => asset('images/productList/Category Card/School_Uniform.jpg')],
        ['name' => 'School Books', 'image' => asset('images/productList/Category Card/School_Books.jpg')],
        ['name' => 'Digital Services', 'image' => asset('images/productList/Category Card/Digital_Services.jpg')],
    ];
@endphp
<section class="py-8" x-data="{ scroll() { $refs.carousel.scrollBy({ left: this.direction * 300, behavior: 'smooth' }) }, direction: 1 }">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Categories :</h2>
            <div class="flex items-center gap-2">
                <button @click="direction = -1; scroll()" class="p-2 rounded-full bg-white border border-gray-200 shadow-sm hover:bg-gray-50 transition text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button @click="direction = 1; scroll()" class="p-2 rounded-full bg-white border border-gray-200 shadow-sm hover:bg-gray-50 transition text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <div
            x-ref="carousel"
            class="flex gap-4 overflow-x-auto snap-x snap-mandatory scrollbar-hide pb-4"
            style="scrollbar-width: none; -ms-overflow-style: none;"
        >
            @foreach($categories as $cat)
                <a href="{{ route('products.index', ['category' => $cat['name']]) }}"
                   class="group rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition shrink-0 w-[calc(50%-0.5rem)] md:w-[calc(25%-0.75rem)] snap-start" style="background-color: #D9EED5;">
                    <div class="aspect-square bg-gray-200 flex items-center justify-center relative overflow-hidden">
                        <img src="{{ $cat['image'] }}" alt="{{ $cat['name'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    </div>
                    <div class="p-3">
                        <h3 class="font-semibold text-gray-900 group-hover:text-brand transition">{{ $cat['name'] }}</h3>
                        <div class="mt-2 flex items-center text-xs font-medium text-gray-500 group-hover:text-brand transition">
                            Shop now
                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
