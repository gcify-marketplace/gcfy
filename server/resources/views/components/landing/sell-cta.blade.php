{{-- "Got stuff to sell? List it in minutes."
     A high-impact call-to-action section with a background image and an overlay. --}}
<section class="w-full py-12 lg:py-16 px-4 overflow-x-hidden">
    <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="max-w-7xl mx-auto transition-all duration-700 ease-out">
        <div class="relative overflow-hidden rounded-[3rem] bg-brand flex flex-col items-center justify-center text-center px-6 py-20 shadow-2xl shadow-brand/40 ring-1 ring-white/10">

            {{-- Background Image with heavy brand tint --}}
            <div class="absolute inset-0 z-0">
                <img
                    src="{{ asset('images/landingPage/olongapoSection.jpg') }}"
                    alt="Campus Life Background"
                    loading="lazy" decoding="async"
                    class="w-full h-full object-cover opacity-50"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-brand/60 via-brand/70 to-brand/60"></div>
            </div>

            {{-- Content --}}
            <div class="relative z-10 max-w-3xl">
                <h2 class="text-2xl md:text-5xl lg:text-6xl font-bold text-white tracking-tight">
                    Got stuff to sell? <span class="block md:inline">List it in minutes.</span>
                </h2>

                <p class="mt-6 text-lg md:text-xl text-white/90 max-w-2xl mx-auto font-medium leading-relaxed">
                    Old uniform, last sem&apos;s books, a spare charger. Someone on campus needs it.
                </p>

                <div class="mt-10">
                    <a
                        @auth href="{{ route('seller.dashboard') }}" @else href="{{ route('register') }}" @endauth
                        class="inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-brand bg-white rounded-full hover:bg-gray-100 hover:scale-105 active:scale-95 transition-all duration-200 shadow-xl"
                    >
                        Start Selling
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
