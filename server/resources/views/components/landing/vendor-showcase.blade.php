@props(['categories' => [], 'vendors' => []])

@php
  $meetups = \App\Support\Mock\MockLanding::meetups();
  $bg = 'images/landingPage/vendors-aerial.jpg';
  $hasBg = file_exists(public_path($bg));
@endphp
@if (! empty($vendors))
<section class="w-full">
  <div class="max-w-7xl mx-auto px-4 py-16 lg:py-24">
    <h2 x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="text-3xl lg:text-4xl font-bold text-white transition-all duration-700 ease-out">Shop around Olongapo City</h2>

    <div
      x-data="{
        vendors: @js($vendors),
        active: 0,
        auto: true,
        paused: false,
        visible: true,
        select(i) { this.active = i; this.auto = false; },
        selectCategory(cat) {
          const i = this.vendors.findIndex(v => v.category === cat);
          if (i >= 0) this.select(i);
        },
        move(dir) {
          const n = this.vendors.length;
          this.active = (this.active + dir + n) % n;
          this.auto = false;
        },
      }"
      x-init="
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce) { auto = false }
        if (!reduce && 'IntersectionObserver' in window) {
          visible = false;
          new IntersectionObserver(([e], o) => { if (e.isIntersecting) { visible = true } else { visible = false } }, { threshold: 0.2 }).observe($el);
        }
        if (!reduce) setInterval(() => { if (auto && !paused && visible) active = (active + 1) % vendors.length }, 4000);
      "
      @mouseenter="paused = true" @mouseleave="paused = false"
      @focusin="paused = true" @focusout="paused = false"
      class="relative mt-10 overflow-hidden rounded-3xl border border-white/10 motion-reduce:transition-none"
      role="region"
      aria-label="Verified local vendors"
    >
        @if($hasBg)
            <x-ui.img src="{{ asset($bg) }}" alt="Aerial view of Olongapo City vendors" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover" />
        @else
        {{-- TODO(manual): image {{ $bg }} (aerial photo of Olongapo, landscape) --}}
        <div class="absolute inset-0 bg-gray-800"></div>
      @endif
      <div class="absolute inset-0 bg-gradient-to-b from-brand/70 to-black/80"></div>

      <div class="relative p-6 lg:p-10">
        <div class="grid gap-6 lg:grid-cols-[auto_minmax(0,1fr)_minmax(0,1fr)] lg:gap-8 lg:items-stretch">

          {{-- 1) Category Rail --}}
          <div
            class="flex gap-3 overflow-x-auto pb-2 lg:flex-col lg:overflow-visible lg:pb-0"
            role="tablist"
            aria-label="Vendor categories"
            @keydown.right.prevent="move(1)"
            @keydown.left.prevent="move(-1)"
          >
            @foreach ($categories as $key => $label)
              <button
                type="button"
                role="tab"
                :aria-selected="vendors[active].category === '{{ $key }}'"
                aria-label="{{ $label }}"
                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-white transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white motion-reduce:transition-none"
                :class="vendors[active].category === '{{ $key }}' ? 'bg-brand ring-2 ring-white' : 'bg-brand/40 hover:bg-brand/70'"
                @click="selectCategory('{{ $key }}')"
              >
                <x-landing.vendor-icon :name="$key" class="h-5 w-5" />
              </button>
            @endforeach
          </div>

          {{-- 2) Storefront Preview (stage) --}}
          <div class="relative flex min-h-[16rem] items-center justify-center rounded-lg bg-black/40 p-6">
            <div class="absolute inset-y-6 left-6 w-1/4 rounded-md bg-white/10 hidden md:block"></div>
            <div class="absolute inset-y-6 right-6 w-1/4 rounded-md bg-white/10 hidden md:block"></div>

            @foreach ($vendors as $i => $vendor)
              <div
                x-show="active === {{ $i }}"
                x-cloak
                x-transition:enter="transition duration-300 ease-out"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition duration-150 ease-in absolute"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="w-44 sm:w-52 rounded-xl bg-white p-2 shadow-xl transition-transform duration-300 hover:-translate-y-1 motion-reduce:transition-none"
              >
                <div class="flex aspect-[4/5] items-center justify-center rounded-lg bg-stone-100 text-brand">
                  <x-landing.vendor-icon :name="$vendor['category']" class="h-16 w-16" />
                </div>
                <a href="{{ route('vendors.index') }}" class="mt-2 block rounded-lg bg-brand px-3 py-2 text-center text-sm font-semibold text-white hover:bg-brand/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                  Visit storefront
                </a>
                {{-- TODO(backend): link directly to each vendor's storefront once real vendor records exist --}}
              </div>
            @endforeach

            {{-- Floating vendor chip anchored top-left of stage --}}
            <div class="absolute left-4 top-4 flex items-center gap-2 rounded-full bg-white px-3 py-1.5 shadow-lg">
              <div class="flex h-7 w-7 items-center justify-center rounded-full bg-brand/10 text-xs font-semibold text-brand" x-text="vendors[active].initials"></div>
              <span class="text-sm font-medium text-gray-900" x-text="vendors[active].name"></span>
            </div>
            <p class="sr-only" aria-live="polite" x-text="vendors[active].name + ', ' + vendors[active].type"></p>
          </div>

          {{-- 3) Vendor List Panel --}}
          <div class="relative lg:col-start-3 lg:row-span-2 lg:row-start-1">
            <div class="h-full max-h-[28rem] overflow-y-auto rounded-2xl border border-white/10 bg-white/5 p-2 shadow-xl backdrop-blur-sm [mask-image:linear-gradient(to_bottom,black_85%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_bottom,black_85%,transparent_100%)] motion-reduce:[mask-image:none]">
              @foreach ($vendors as $i => $vendor)
                <button
                  type="button"
                  @click="select({{ $i }})"
                  :aria-current="active === {{ $i }}"
                  class="group flex w-full items-center gap-3 rounded-md px-3 py-3 text-left transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand motion-reduce:transition-none cursor-pointer min-h-[48px]"
                  :class="active === {{ $i }} ? 'bg-white/10' : 'hover:bg-white/5'"
                >
                  <span class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand/20 text-brand">
                    <x-landing.vendor-icon :name="$vendor['category']" class="h-4 w-4" />
                    <span x-show="active === {{ $i }}" x-cloak class="absolute -left-1 top-1/2 h-6 w-1 -translate-y-1/2 rounded-full bg-brand-light"></span>
                  </span>
                  <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-semibold text-white">{{ $vendor['name'] }}</span>
                    <span class="block text-xs text-white/60">{{ $vendor['type'] }}</span>
                  </span>
                  <span x-show="active === {{ $i }}" x-cloak class="text-brand-light">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                  </span>
                </button>
              @endforeach
            </div>

            {{-- Meet on campus card in normal flow --}}
            <div class="mt-4 rounded-2xl border border-white/10 bg-white/5 p-3 shadow-xl backdrop-blur-sm">
              <span class="inline-block rounded bg-gray-900 px-2 py-1 text-[10px] font-semibold text-white">Meet on campus</span>
              {{-- TODO(backend): #GC IDs are demo order numbers; replace with real meetup data. --}}
              <ul class="mt-2 space-y-1.5">
                @foreach ($meetups as $code)
                  <li class="flex items-center gap-2 text-[11px] text-white/70">
                    <span class="h-2.5 w-2.5 rounded-sm bg-brand"></span>{{ $code }}
                  </li>
                @endforeach
              </ul>
            </div>
          </div>

          {{-- 4) Text Block --}}
          <div class="text-white lg:col-span-2 lg:col-start-1 lg:row-start-2 lg:self-end">
            <h3 x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="text-2xl lg:text-3xl font-bold text-white transition-all duration-700 ease-out">Verified local vendors</h3>
            <p x-data="reveal" data-reveal-delay="80" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="mt-3 max-w-2xl text-base text-white/90 transition-all duration-700 ease-out">
              Seamstresses, print shops and repair shops across Olongapo City sell through their own verified GCfy storefronts, so Gordon College students can order from businesses they already trust.
            </p>
            <div x-data="reveal" data-reveal-delay="160" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="mt-4 transition-all duration-700 ease-out">
              {{-- TODO(backend): replace with a dedicated vendor application route when it exists. --}}
              <a href="{{ route('support.contact') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-brand-light px-6 py-3 text-sm font-bold text-brand shadow-[0_0_12px_rgba(160,255,172,0.35)] transition-all duration-200 motion-reduce:transition-none motion-reduce:transform-none hover:shadow-[0_0_20px_rgba(160,255,172,0.5)] active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-light focus-visible:ring-offset-2">
                Become a GCfy partner
              </a>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>
@endif
