{{-- "Update Status"
     Simple, high-impact counter section. --}}
<section class="w-full py-8 lg:py-12 px-4 overflow-x-hidden">
    <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="max-w-7xl mx-auto text-center transition-all duration-700 ease-out">
        <h2 class="text-2xl md:text-5xl font-bold text-white mb-8 tracking-tight">
            Update Status
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
{{-- TODO(manual): replace dummy counts with real marketplace stats from the backend. --}}
@php
    $stats = [
                    ['value' => '500+', 'label' => 'Product Listing'],
                    ['value' => '1,200', 'label' => 'Student Active User'],
                    ['value' => '10', 'label' => 'Product Category'],
                ];
            @endphp

            @foreach($stats as $stat)
                <div x-data="reveal" data-reveal-delay="{{ $loop->index * 100 }}" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="flex flex-col items-center transition-all duration-700 ease-out">
                    <span class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-2 tabular-nums tracking-tighter">
                        {{ $stat['value'] }}
                    </span>
                    <span class="text-lg md:text-xl text-white/70 font-medium">
                        {{ $stat['label'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>
