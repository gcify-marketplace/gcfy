@php
    $backgroundImage = asset('images/landingPage/gcBuilding.png');
    $seals = [
        ['image' => asset('images/landingPage/LOGO/ccs.png'), 'alt' => '[Seal 1 alt]'],
        ['image' => asset('images/landingPage/LOGO/gc.png'), 'alt' => '[Seal 2 alt]'],
        ['image' => asset('images/landingPage/LOGO/oc.png'), 'alt' => '[Seal 3 alt]'],
    ];
    $shieldImage = null;
    $shieldVideoWebm = asset('images/landingPage/vid%26gift/GCfyLogo_transparent_final.webm');
    $shieldVideoMp4 = asset('images/landingPage/vid%26gift/GCfyLogoLogVId.mp4');
    $shieldAlt = '[Shield graphic alt]';
    $heading = [
        'Your brand has entered the campus.',
    ];
    $paragraph = "Get discovered across campus. Students check out right where they're browsing \u{2014} books, uniforms, or tech. You don't chase buyers, they come to you. All powered by GCfy's Seller Tools.";
@endphp

<section x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="bg-neutral-950 pt-0 pb-12 overflow-x-hidden transition-all duration-700 ease-out">
    <div class="w-full max-w-7xl mx-auto px-6 box-border">

        {{-- Brand Card --}}
        <div x-data="reveal" data-reveal-delay="120" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="relative isolate overflow-hidden rounded-[2.5rem] mt-10 p-14 px-16 bg-[linear-gradient(90deg,#194235_0%,#163B30_13%,#0D1F1A_41%,#0A1512_84%,#161C1B_100%)] transition-all duration-700 ease-out">

            {{-- Content Layout --}}
            <div class="relative w-full flex flex-col lg:flex-row items-center lg:items-start justify-between gap-8">

                {{-- Left Column --}}
                <div class="flex flex-col w-full lg:max-w-[580px] gap-6">
                    {{-- Seals Row --}}
                    <div class="flex gap-3 mb-6">
                        @foreach($seals as $seal)
                            <div class="rounded-full overflow-hidden h-12 w-12 sm:h-14 sm:w-14 lg:h-16 lg:w-16 bg-gray-700">
                                @if($seal['image'])
                                    <img src="{{ $seal['image'] }}" alt="{{ $seal['alt'] }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-500 text-[10px] text-center">
                                        {{-- TODO(manual): image --}}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    {{-- Text Content --}}
                    <div class="mt-12 lg:mt-0">
                        <h2 class="text-[clamp(1.75rem,3vw,2.5rem)] font-bold leading-[1.2] mb-4 text-white">
                            @foreach($heading as $line)
                                <span>{{ $line }}</span>@if(!$loop->last)<br>@endif
                            @endforeach
                        </h2>
                        <p class="mt-4 text-[0.95rem] text-white/85 max-w-lg leading-[1.6]">
                            {{ $paragraph }}
                        </p>
                    </div>
                </div>

                {{-- Right Column --}}
                <div class="flex justify-end items-center w-full lg:flex-1">
                    @if($shieldImage)
                        <img src="{{ $shieldImage }}" alt="{{ $shieldAlt }}" class="object-contain w-full max-w-[380px] h-auto mix-blend-screen">
                    @elseif($shieldVideoWebm)
                        <video autoplay loop muted playsinline class="object-contain w-full max-w-[380px] h-auto bg-transparent mix-blend-screen">
                            <source src="{{ $shieldVideoWebm }}" type="video/webm">
                            <source src="{{ $shieldVideoMp4 }}" type="video/mp4">
                        </video>
                    @else
                        <div class="w-full max-w-[380px] h-64 bg-gray-700 rounded-xl flex items-center justify-center text-gray-500">
                            {{-- TODO(manual): image --}}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
