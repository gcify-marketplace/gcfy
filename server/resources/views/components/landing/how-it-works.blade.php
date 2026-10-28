{{-- "How Campus Commerce Works on GCfy"
     Three-step guide to using the platform. --}}
<section class="w-full py-8 lg:py-12 px-4 overflow-x-hidden">
    <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="max-w-7xl mx-auto text-center transition-all duration-700 ease-out">
        <p class="text-xs uppercase tracking-widest text-amber-400 font-bold mb-4">Peer-to-Peer Campus Marketplace</p>
        <h2 class="text-2xl md:text-5xl font-bold text-white mb-6 tracking-tight">
            How Campus Commerce Works on GCfy
        </h2>
        <p class="text-white/70 max-w-2xl mx-auto mb-8 text-lg">
            Safe, face-to-face exchanges designed specifically for Gordon College students in Olongapo City.
        </p>

        {{-- Steps Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            {{-- TODO(manual): replace dummy steps copy/images with final Figma content. --}}
@php
                $steps = [
                    [
                        'id' => '01',
                        'title' => 'Browse or Post',
                        'desc' => 'Find uniforms, books, and electronics from fellow GC students, or list your own good gear with your verified GC email in under a minute.',
                        'img' => 'images/landingPage/how-step-1.jpg' // Placeholder for the UI screenshot
                    ],
                    [
                        'id' => '02',
                        'title' => 'Chat and Pick a Spot',
                        'desc' => 'Message the seller in the app. Agree on a time at the GC Atrium, Gordon College Main Campus, or Pag Asa Market at Olongapo City.',
                        'img' => 'images/landingPage/how-step-2.jpg' // Placeholder for the map screenshot
                    ],
                    [
                        'id' => '03',
                        'title' => 'Inspect and Hand-Off',
                        'desc' => 'Meet face-to-face, check the item, and settle up with the seller. Prefer not to meet? Arrange delivery instead.',
                        'img' => 'images/landingPage/how-step-3.jpg' // Placeholder for the handshake screenshot
                    ],
                ];
            @endphp

            @foreach($steps as $step)
                <div x-data="reveal" data-reveal-delay="{{ $loop->index * 100 }}" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="bg-white rounded-2xl md:rounded-3xl p-5 md:p-8 flex flex-col text-left shadow-2xl transition-all duration-300 ease-out hover:-translate-y-2">
                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-brand text-white font-bold text-sm mb-6">
                        {{ $step['id'] }}
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                        {{ $step['title'] }}
                    </h3>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        {{ $step['desc'] }}
                    </p>
                    <div class="mt-auto">
                        @if (file_exists(public_path($step['img'])))
                            <img src="{{ asset($step['img']) }}" alt="{{ $step['title'] }}" loading="lazy" decoding="async" class="w-full h-48 object-cover rounded-xl shadow-inner ring-1 ring-gray-200 bg-gray-100">
                        @else
                            {{-- TODO(manual): image {{ $step['img'] }} (step screenshot, landscape) --}}
                            <div class="w-full h-48 rounded-xl shadow-inner bg-gray-700 flex items-center justify-center text-gray-400 text-sm">TODO: image</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Bottom CTA Banner --}}
        <div class="relative overflow-hidden rounded-3xl bg-brand/10 backdrop-blur-md border border-brand/20 p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-8 text-left shadow-xl">
            <div class="flex-1">
                <div class="flex items-center gap-2 text-brand font-semibold text-sm mb-3">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    Verified Safe Campus Transactions
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">
                    Ready to declutter your dorm or sell your reviewers?
                </h3>
                <p class="text-white/70 text-lg">
                    Help a fellow student save money while earning extra allowance. Join with your Gordon College Domain email.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3 bg-amber-400 text-black font-bold rounded-full hover:bg-amber-300 hover:scale-105 active:scale-95 transition-all duration-200 shadow-lg">
                    Post a Listing Now
                </a>
                <a href="{{ route('catalog.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-white/10 text-white font-bold rounded-full border border-white/20 hover:bg-white/20 hover:scale-105 active:scale-95 transition-all duration-200">
                    Explore All Items &rarr;
                </a>
            </div>
        </div>
    </div>
</section>
