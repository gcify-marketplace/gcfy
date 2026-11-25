@php
    $backgroundImage = asset('images/landingPage/gcBuilding.png');
    $seals = [
        ['image' => asset('images/landingPage/LOGO/ccs.png'), 'alt' => 'CCS seal'],
        ['image' => asset('images/landingPage/LOGO/gc.png'), 'alt' => 'Gordon College seal'],
        ['image' => asset('images/landingPage/LOGO/oc.png'), 'alt' => 'Olongapo City seal'],
    ];
    $shieldVideoWebm = asset('images/landingPage/vid%26gift/GCfyLogo_transparent_final.webm');
    $shieldVideoMp4 = asset('images/landingPage/vid%26gift/GCfyLogoLogVId.mp4');
    $heading = 'Your brand has entered the campus.';
    $paragraph = "Get discovered across campus. Students check out right where they're browsing: books, uniforms, or tech. You don't chase buyers, they come to you. All powered by GCfy's Seller Tools.";

    $role = auth()->check() ? (auth()->user()->role ?? 'buyer') : 'guest';
    if (auth()->check() && \App\Models\User::devOverrideAllowed(auth()->user()) && request()->has('as')) {
        $as = request('as');
        if (in_array($as, ['guest','buyer','seller','vendor','admin','developer'], true)) {
            $role = $as === 'seller' ? 'buyer' : $as;
        }
    }
    $isVendor = $role === 'vendor';
@endphp

<section class="bg-neutral-950 py-6 md:py-10 overflow-x-hidden">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 box-border">

        {{-- Brand Card (static wrapper: owns the background, no reveal here) --}}
        <div class="relative isolate overflow-hidden rounded-2xl border-x border-b border-white/10 bg-[linear-gradient(90deg,#194235_0%,#163B30_13%,#0D1F1A_41%,#0A1512_84%,#161C1B_100%)] p-5 sm:p-8 md:rounded-3xl md:p-10 lg:p-12">
            {{-- Soft radial glow behind the visual --}}
            <div class="pointer-events-none absolute -right-10 top-1/2 h-64 w-64 -translate-y-1/2 rounded-full bg-brand/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative grid grid-cols-1 items-center gap-5 md:grid-cols-2 md:gap-6 lg:gap-10">

                {{-- Left Column --}}
                <div class="flex min-w-0 flex-col gap-5 sm:gap-6">
                    {{-- Seals Row --}}
                    <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="flex flex-wrap items-center gap-3 transition-all duration-500 ease-out motion-reduce:transition-none motion-reduce:transform-none" style="will-change: transform, opacity;">
                        @foreach($seals as $seal)
                            <div class="h-10 w-10 shrink-0 overflow-hidden rounded-full ring-1 ring-white/10 sm:h-11 sm:w-11 lg:h-12 lg:w-12">
                                @if($seal['image'])
                                    <img src="{{ $seal['image'] }}" alt="{{ $seal['alt'] }}" loading="lazy" decoding="async" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-[10px] text-gray-500">
                                        {{-- TODO(manual): image --}}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    {{-- Text Content --}}
                    <div x-data="reveal" data-reveal-delay="80" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="transition-all duration-500 ease-out motion-reduce:transition-none motion-reduce:transform-none" style="will-change: transform, opacity;">
                        <h2 class="text-balance text-[clamp(2rem,1.2rem+3vw,3.25rem)] font-semibold leading-[1.08] tracking-[-0.03em] text-white">
                            <span class="sr-only">{{ $heading }}</span>
                            <span aria-hidden="true" class="block">Your brand has entered the</span>
                            <span
                                x-data="typewriter(['Campus', 'Annex', 'Olongapo'], { typeMs: 85, deleteMs: 45, pauseMs: 1600 })"
                                class="inline-grid text-brand-light"
                                aria-hidden="true"
                            >
                                <span class="invisible col-start-1 row-start-1 whitespace-nowrap">Olongapo.</span>
                                <span class="col-start-1 row-start-1 whitespace-nowrap">
                                    <span x-text="text">Campus</span>.<span class="ml-0.5 inline-block h-[0.8em] w-[2px] translate-y-[0.08em] animate-pulse bg-brand-light motion-reduce:animate-none"></span>
                                </span>
                            </span>
                        </h2>
                        <p class="mt-5 max-w-[46ch] text-[clamp(1rem,0.9rem+0.4vw,1.125rem)] leading-[1.7] font-normal text-white/75">
                            {{ $paragraph }}
                        </p>

                        {{-- CTA --}}
                        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                            @if($isVendor)
                                <a href="{{ route('vendor.dashboard') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-brand-light px-6 py-3 text-sm font-bold text-brand shadow-[0_0_12px_rgba(160,255,172,0.35)] transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:shadow-[0_0_20px_rgba(160,255,172,0.5)] active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-light focus-visible:ring-offset-2">
                                    Go to Seller Dashboard
                                </a>
                            @elseif(auth()->check())
                                <a href="{{ route('seller.dashboard') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-brand-light px-6 py-3 text-sm font-bold text-brand shadow-[0_0_12px_rgba(160,255,172,0.35)] transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:shadow-[0_0_20px_rgba(160,255,172,0.5)] active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-light focus-visible:ring-offset-2">
                                    Start Selling
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-brand-light px-6 py-3 text-sm font-bold text-brand shadow-[0_0_12px_rgba(160,255,172,0.35)] transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:shadow-[0_0_20px_rgba(160,255,172,0.5)] active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-light focus-visible:ring-offset-2">
                                    Start Selling
                                </a>
                            @endif
                            <a href="{{ route('about') }}" class="inline-flex min-h-[44px] items-center justify-center text-sm font-semibold text-white/80 transition-all duration-200 hover:text-white hover:underline">
                                Learn more
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Right Column (visual) --}}
                <div class="flex min-w-0 items-center justify-center md:justify-end">
                    <div class="relative aspect-[3/2] w-full max-w-[18rem] sm:aspect-[4/3] sm:max-w-md">
                        @if($shieldVideoWebm)
                            <video autoplay loop muted playsinline class="h-full w-full object-contain" style="mix-blend-mode: screen; mask-image: radial-gradient(ellipse closest-side at center, #000 60%, transparent 100%); -webkit-mask-image: radial-gradient(ellipse closest-side at center, #000 60%, transparent 100%); aspect-ratio: 4/3;">
                                <source src="{{ $shieldVideoWebm }}" type="video/webm">
                            </video>
                        @else
                            <div class="flex h-full w-full items-center justify-center rounded-xl bg-white/5 text-sm text-white/60">
                                {{-- TODO(manual): image --}}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
