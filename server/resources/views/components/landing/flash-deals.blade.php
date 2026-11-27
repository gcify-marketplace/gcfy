@props(['deals' => []])

@php
  $hasDeals = ! empty($deals);
  $deals = $hasDeals ? collect($deals)->map(function ($deal) {
    $orig = (float) ($deal['original_price'] ?? 0);
    $price = (float) ($deal['price'] ?? 0);
    $discount = isset($deal['discount'])
      ? (int) round((float) $deal['discount'])
      : ($orig > 0 ? (int) round((1 - $price / $orig) * 100) : 0);
    $secs = max(0, (int) ($deal['secs'] ?? 0));
    $ends_ms = (now()->timestamp + $secs) * 1000;
    $d = intdiv($secs, 86400);
    $h = intdiv($secs % 86400, 3600);
    $m = intdiv($secs % 3600, 60);
    $s = $secs % 60;
    $initial = $d > 0
      ? sprintf('%dd %02d:%02d:%02d', $d, $h, $m, $s)
      : sprintf('%02d:%02d:%02d', $h, $m, $s);
    return array_merge($deal, ['discount' => $discount, 'secs' => $secs, 'ends_ms' => $ends_ms, 'initial' => $initial]);
  })->toArray() : [];
@endphp
@if (! empty($deals))
<section class="w-full">
  <div class="max-w-7xl mx-auto px-4 py-16 lg:py-20">
    <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none">
      <p class="text-sm uppercase tracking-widest text-white/80">Flash Deals</p>
      <h2 class="mt-3 text-balance text-3xl lg:text-4xl font-bold text-white">Student-priced, gone when the timer ends.</h2>
      <p class="mt-4 max-w-[56ch] text-base text-white/80">Campus sellers mark items as Flash Deals with before and after prices. Grab them while they last.</p>
    </div>

    <div
      x-data="{
        now: Date.now(),
        left(end) { return Math.max(0, Math.floor((end - this.now) / 1000)); },
        ended(end) { return this.left(end) === 0; },
        fmt(end) {
          const s = this.left(end);
          if (s === 0) return 'Ended';
          const p = n => String(n).padStart(2, '0');
          const d = Math.floor(s / 86400);
          const h = Math.floor((s % 86400) / 3600);
          const m = Math.floor((s % 3600) / 60);
          const sec = s % 60;
          return (d > 0 ? d + 'd ' : '') + p(h) + ':' + p(m) + ':' + p(sec);
        },
      }"
      x-init="
        const tick = () => { now = Date.now(); };
        const id = setInterval(tick, 1000);
        document.addEventListener('visibilitychange', () => { if (!document.hidden) tick(); });
      "
      class="mt-12 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2 edge-fade sm:grid sm:grid-cols-2 sm:gap-4 sm:overflow-visible sm:pb-0 sm:[mask-image:none] sm:[-webkit-mask-image:none] lg:grid-cols-4 lg:gap-6 motion-reduce:transition-none"
    >
      @foreach ($deals as $i => $deal)
        <div x-data="reveal" data-reveal-delay="{{ $i * 70 }}" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="w-[78vw] max-w-[280px] shrink-0 snap-start transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none sm:w-auto">
          <x-products.deal-card :deal="$deal" />
        </div>
      @endforeach
    </div>

    <div class="mt-16 flex flex-col gap-6 border-t border-white/[0.08] pt-8 lg:flex-row lg:items-center lg:justify-between">
      <div class="max-w-xl">
        <h3 class="text-xl font-bold text-white">Have textbooks, dorm gear, or electronics to sell fast?</h3>
        <p class="mt-2 text-sm text-white/70">List a limited-time discount in minutes and reach verified Gordon College students first.</p>
      </div>
      <div class="flex flex-col gap-3 sm:flex-row">
        <a
          @auth href="{{ route('seller.dashboard') }}" @else href="{{ route('login') }}" @endauth
          class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-amber-400 px-5 py-3 text-sm font-semibold text-black hover:bg-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300 focus-visible:ring-offset-2 focus-visible:ring-offset-black text-center"
        >
          List a Discounted Flash Deal
        </a>
        <a
          href="{{ route('products.index') }}"
          class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-white/30 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-300 focus-visible:ring-offset-2 focus-visible:ring-offset-black text-center"
        >
          Browse All Campus Listings &rarr;
        </a>
      </div>
    </div>
  </div>
</section>
@endif

