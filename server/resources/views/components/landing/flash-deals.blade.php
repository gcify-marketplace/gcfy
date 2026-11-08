@props(['deals' => []])

@php
  $hasDeals = ! empty($deals);
  $deals = $hasDeals ? collect($deals)->map(function ($deal) {
    $discount = (int) round((1 - $deal['price'] / $deal['original_price']) * 100);
    $ends_ms = (now()->timestamp + $deal['secs']) * 1000;
    $h = floor($deal['secs'] / 3600);
    $m = floor(($deal['secs'] % 3600) / 60);
    $s = $deal['secs'] % 60;
    $initial = sprintf('%02d:%02d:%02d', $h, $m, $s);
    return array_merge($deal, ['discount' => $discount, 'ends_ms' => $ends_ms, 'initial' => $initial]);
  })->toArray() : [];
@endphp
@if (! empty($deals))
<section class="w-full">
  <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="max-w-7xl mx-auto px-4 py-16 lg:py-20 transition-all duration-700 ease-out">
    <p class="text-sm uppercase tracking-widest text-white/80">Flash Deals</p>
    <h2 class="mt-3 text-3xl lg:text-4xl font-bold text-white">Student-priced, gone when the timer ends.</h2>
    <p class="mt-4 max-w-xl text-base text-white/80">Campus sellers mark items as Flash Deals with before and after prices. Grab them while they last.</p>

    <div
      x-data="{
        now: Date.now(),
        left(end) { return Math.max(0, Math.floor((end - this.now) / 1000)); },
        ended(end) { return this.left(end) === 0; },
        fmt(end) {
          const s = this.left(end);
          if (s === 0) return 'Ended';
          const p = n => String(n).padStart(2, '0');
          return p(Math.floor(s / 3600)) + ':' + p(Math.floor(s % 3600 / 60)) + ':' + p(s % 60);
        },
      }"
      x-init="setInterval(() => now = Date.now(), 1000)"
      class="mt-12 grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-6"
    >
      {{-- x-data = small state for this block; `now` ticks every second so the timers update --}}
      {{-- loops over the array, one card per deal --}}
      @foreach ($deals as $deal)
        <x-products.deal-card :deal="$deal" />
      @endforeach
    </div>

    <div class="mt-16 flex flex-col gap-6 border-t border-white/10 pt-8 lg:flex-row lg:items-center lg:justify-between">
      <div class="max-w-xl">
        <h3 class="text-xl font-bold text-white">Have textbooks, dorm gear, or electronics to sell fast?</h3>
        <p class="mt-2 text-sm text-white/70">List a limited-time discount in minutes and reach verified Gordon College students first.</p>
      </div>
      <div class="flex flex-col gap-3 sm:flex-row">
        {{-- ROLE-CONDITIONAL: seller call-to-action --}}
        <a
          @auth href="#" @else href="{{ route('login') }}" @endauth
          {{-- TODO(backend): seller listing-create route; later show only for verified sellers with @can --}}
          class="rounded-lg bg-amber-400 px-5 py-3 text-sm font-semibold text-black hover:bg-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300 focus-visible:ring-offset-2 focus-visible:ring-offset-black text-center"
        >
          List a Discounted Flash Deal
        </a>
        <a
          href="{{ route('products.index') }}"
          class="rounded-lg border border-white/30 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300 focus-visible:ring-offset-2 focus-visible:ring-offset-black text-center"
        >
          Browse All Campus Listings &rarr;
        </a>
      </div>
    </div>
  </div>
</section>
@endif
