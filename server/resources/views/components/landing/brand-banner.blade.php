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
    $paragraph = "Get discovered across campus. Students check out right where they're browsing \u{2014} books, uniforms, or tech. You don't chase buyers, they come to you. All powered by GCfy's Seller Tools.";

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
        <div class="relative isolate overflow-hidden rounded-2xl border border-white/10 bg-[linear-gradient(90deg,#194235_0%,#163B30_13%,#0D1F1A_41%,#0A1512_84%,#161C1B_100%)] shadow-[inset_0_1px_0_rgba(255,255,255,0.06)] p-5 sm:p-8 md:rounded-3xl md:p-10 lg:p-12">
            {{-- Soft radial glow behind the visual --}}
            <div class="pointer-events-none absolute -right-10 top-1/2 h-64 w-64 -translate-y-1/2 rounded-full bg-brand/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative grid grid-cols-1 items-center gap-8 md:grid-cols-2 md:gap-6 lg:gap-10">

                {{-- Left Column --}}
                <div class="flex min-w-0 flex-col gap-6">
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
                        <h2 x-data="typewriterOnce()" class="relative text-balance text-[clamp(1.75rem,1rem+3vw,3rem)] font-bold leading-[1.1] tracking-[-0.02em] text-white">
                            <span class="sr-only">{{ $heading }}</span>
                            @php
                                $words = ['Your','brand','has','entered','the','campus.'];
                            @endphp
                            @foreach ($words as $word)
                                @php $isAccent = $word === 'campus.'; @endphp
                                <span class="whitespace-nowrap {{ $isAccent ? 'text-brand-light' : '' }}">
                                    @foreach (mb_str_split($word) as $ch)
                                        <span class="tw-char">{{ $ch }}</span>
                                    @endforeach
                                </span>{{ ' ' }}
                            @endforeach
                            <span x-ref="caret" x-show="caret" x-cloak class="absolute inline-block bg-brand-light animate-pulse" style="width:0; border-left:2px solid; height:1em; top:0; left:0; box-sizing:border-box;"></span>
                        </h2>
                        <p class="mt-4 max-w-[52ch] text-[clamp(0.95rem,0.85rem+0.5vw,1.125rem)] leading-relaxed font-normal text-white/70">
                            {{ $paragraph }}
                        </p>

                        {{-- CTA --}}
                        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                            @if($isVendor)
                                <a href="{{ route('vendor.dashboard') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-brand-light px-6 py-3 text-sm font-bold text-brand shadow-[0_0_12px_rgba(160,255,172,0.35)] transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:shadow-[0_0_20px_rgba(160,255,172,0.5)] active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-light focus-visible:ring-offset-2">
                                    Go to Seller Dashboard
                                </a>
                            @elseif(auth()->check())
                                {{-- TODO(backend): wire to real vendor onboarding route when it exists --}}
                                <a href="#" class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-brand-light px-6 py-3 text-sm font-bold text-brand shadow-[0_0_12px_rgba(160,255,172,0.35)] transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:shadow-[0_0_20px_rgba(160,255,172,0.5)] active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-light focus-visible:ring-offset-2">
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
                <div class="flex min-w-0 items-center justify-center">
                    <div class="relative aspect-[4/3] w-full max-w-md">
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
