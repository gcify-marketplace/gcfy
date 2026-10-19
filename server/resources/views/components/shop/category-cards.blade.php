@php
    $categories = [
        ['name' => '[Category 1]', 'image' => '[Category 1 Image]'],
        ['name' => '[Category 2]', 'image' => '[Category 2 Image]'],
        ['name' => '[Category 3]', 'image' => '[Category 3 Image]'],
        ['name' => '[Category 4]', 'image' => '[Category 4 Image]'],
    ];
@endphp
<section class="py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Categories :</h2>
            <a href="#" class="text-sm font-medium text-brand hover:underline">View All Categories &gt;&gt;</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($categories as $cat)
                <a href="#" class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                    <div class="aspect-square bg-gray-200 flex items-center justify-center relative">
                        {{-- TODO(manual): image --}}
                        <span class="text-gray-400 text-xs">{{ $cat['image'] }}</span>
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
