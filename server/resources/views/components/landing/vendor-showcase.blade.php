{{-- ROLE: public (all users see the same showcase) --}}
@php
  // Dummy data; a controller can pass $vendors later
  $categories = [
    'print'      => 'Print shops',
    'alteration' => 'Alterations',
    'repair'     => 'Repair shops',
    'tailoring'  => 'Tailoring',
    'binding'    => 'Bookbinding',
  ];

  $vendorsRaw = [
    ['name' => 'Rizal Print and Copy',   'type' => 'Print shop',  'category' => 'print'],
    ['name' => 'Tiny Stitch Alterations','type' => 'Seamstress',  'category' => 'alteration'],
    ['name' => 'FixIt Phone Lab',        'type' => 'Repair shop', 'category' => 'repair'],
    ['name' => 'Pag Asa Tailoring',      'type' => 'Tailor',      'category' => 'tailoring'],
    ['name' => 'Bind and Bound',         'type' => 'Bookbinding', 'category' => 'binding'],
    ['name' => 'Annex Copy Center',      'type' => 'Copy center', 'category' => 'print'],
  ];

  $vendors = collect($vendorsRaw)->map(function($v) {
    $words = explode(' ', $v['name']);
    $initials = collect($words)->take(2)->map(fn($w) => mb_substr($w, 0, 1))->join('');
    return array_merge($v, ['initials' => mb_strtoupper($initials)]);
  })->toArray();

  $meetups = ['#GC2050', '#GC2049', '#GC2048', '#GC2047', '#GC2046'];
  $bg = 'images/landingPage/vendors-aerial.jpg';
  $hasBg = file_exists(public_path($bg));
@endphp

<section class="w-full">
  <div class="max-w-7xl mx-auto px-4 py-16 lg:py-24">
    <h2 x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="text-3xl lg:text-4xl font-bold text-white transition-all duration-700 ease-out">Shop around Olongapo City</h2>

    {{-- x-data = this block's small state; active = which vendor is selected --}}
    <div
      x-data="{
        vendors: @js($vendors),
        active: 0,
        auto: true,
        paused: false,
        visible: false,
        select(i) { this.active = i; this.auto = false; },
        selectCategory(cat) {
          const i = this.vendors.findIndex(v => v.category === cat);
          if (i >= 0) this.select(i);
        },
      }"
      x-init="
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce || !('IntersectionObserver' in window)) { visible = true }
        else { new IntersectionObserver(([e], o) => { if (e.isIntersecting) { visible = true; o.disconnect() } }, { threshold: 0.2 }).observe($el) }
        if (!reduce) setInterval(() => { if (auto && !paused) active = (active + 1) % vendors.length }, 4000);
      "
      @mouseenter="paused = true" @mouseleave="paused = false"
      @focusin="paused = true" @focusout="paused = false"
      :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
      class="relative mt-10 overflow-hidden rounded-3xl p-6 pb-10 lg:p-10 lg:pb-16 transition duration-700 ease-out motion-reduce:transition-none"
      role="region"
      aria-label="Verified local vendors"
    >
      @if($hasBg)
        <img src="{{ asset($bg) }}" alt="" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover">
      @else
        {{-- TODO(manual): image {{ $bg }} (aerial photo of Olongapo, landscape) --}}
        <div class="absolute inset-0 bg-gray-800"></div>
      @endif
      <div class="absolute inset-0 bg-gradient-to-b from-brand/70 to-black/80"></div>

      <div class="relative">
        <div class="grid gap-6 lg:grid-cols-[auto_minmax(0,1fr)_minmax(0,1fr)] lg:gap-8">

          {{-- 1) Category Rail --}}
          <div
            class="flex gap-3 overflow-x-auto lg:flex-col lg:overflow-visible"
            role="group"
            aria-label="Vendor categories"
            lg:col-start-1 lg:row-start-1
          >
            {{-- loops over the array, one button per item --}}
            @foreach ($categories as $key => $label)
              <button
                type="button"
                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-white transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                :class="vendors[active].category === '{{ $key }}' ? 'bg-brand ring-2 ring-white' : 'bg-brand/40 hover:bg-brand/70'"
                @click="selectCategory('{{ $key }}')"
                aria-label="{{ $label }}"
                :aria-pressed="vendors[active].category === '{{ $key }}'"
              >
                <x-landing.vendor-icon :name="$key" class="h-5 w-5" />
              </button>
            @endforeach
          </div>

          {{-- 2) Storefront Preview --}}
          <div
            class="relative flex items-center justify-center rounded-lg bg-black/40 p-6 min-h-[16rem]"
            lg:col-start-2 lg:row-start-1
          >
            <div class="absolute inset-y-6 left-6 w-1/4 rounded-md bg-white/10"></div>
            <div class="absolute inset-y-6 right-6 w-1/4 rounded-md bg-white/10"></div>

            @foreach ($vendors as $i => $vendor)
              <div
                x-show="active === {{ $i }}"
                x-cloak
                {{-- x-show hides/shows without removing from the page --}}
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
                <a href="#" class="mt-2 block rounded-lg bg-brand px-3 py-2 text-center text-sm font-semibold text-white hover:bg-brand/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                  Visit storefront
                </a>
                {{-- TODO(backend): href should point to the vendor profile route once it exists --}}
              </div>
            @endforeach

            <div class="absolute bottom-4 right-4 flex items-center gap-2 rounded-full bg-white px-3 py-1.5 shadow-lg">
              <div class="flex h-7 w-7 items-center justify-center rounded-full bg-brand/10 text-xs font-semibold text-brand" x-text="vendors[active].initials"></div>
              <span class="text-sm font-medium text-gray-900" x-text="vendors[active].name"></span>
            </div>
            <p class="sr-only" aria-live="polite" x-text="vendors[active].name + ', ' + vendors[active].type"></p>
          </div>

          {{-- 3) Vendor List Panel --}}
          <div
            class="relative"
            lg:col-start-3 lg:row-span-2 lg:row-start-1
          >
            <div class="rounded-lg bg-white p-2 shadow-xl">
              @foreach ($vendors as $i => $vendor)
                <button
                  type="button"
                  {{-- @click = run this when clicked --}}
                  @click="select({{ $i }})"
                  :aria-current="active === {{ $i }}"
                  class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-left transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                  :class="active === {{ $i }} ? 'bg-green-50' : 'hover:bg-gray-50'"
                >
                  <span class="text-brand">
                    <x-landing.vendor-icon :name="$vendor['category']" class="h-4 w-4" />
                  </span>
                  <span class="min-w-0 flex-1">
                    <span class="block truncate text-xs font-semibold text-gray-900">{{ $vendor['name'] }}</span>
                    <span class="block text-[11px] text-gray-500">{{ $vendor['type'] }}</span>
                  </span>
                  <span x-show="active === {{ $i }}" x-cloak class="rounded-full bg-green-100 px-2 py-0.5 text-[10px] font-semibold text-brand">Verified</span>
                </button>
              @endforeach
            </div>

            <div class="mt-4 w-full rounded-lg bg-white p-3 shadow-xl lg:absolute lg:-bottom-8 lg:right-2 lg:mt-0 lg:w-44">
              <span class="inline-block rounded bg-gray-900 px-2 py-1 text-[10px] font-semibold text-white">Meet on campus</span>
              <ul class="mt-2 space-y-1.5">
                @foreach ($meetups as $code)
                  <li class="flex items-center gap-2 text-[11px] text-gray-700">
                    <span class="h-2.5 w-2.5 rounded-sm bg-brand"></span>{{ $code }}
                  </li>
                @endforeach
              </ul>
            </div>
          </div>

          {{-- 4) Text Block --}}
          <div class="text-white lg:col-span-2 lg:col-start-1 lg:row-start-2 lg:self-end">
            <h3 class="text-2xl lg:text-3xl font-bold">Verified local vendors</h3>
            <p class="mt-3 max-w-2xl text-base text-white/90">
              Seamstresses, print shops and repair shops across Olongapo City sell through their own verified GCfy storefronts, so Gordon College students can order from businesses they already trust.
              <a href="#" class="underline underline-offset-4 hover:text-white">Become a GCfy partner.</a>
            </p>
            {{-- TODO(backend): partner link target. ROLE: public for now. Later, hide or change it for users who are already partner vendors. --}}
          </div>

        </div>
      </div>
    </div>
  </div>
</section>
