@props(['deal'])

<a href="{{ $deal['url'] ?? route('products.index') }}"
   class="group block focus-visible:outline-none"
   :style="ended({{ $deal['ends_ms'] }}) ? 'order: 1' : 'order: 0'">
    {{-- group = children can react to hover with group-hover: --}}

    <div class="relative aspect-[4/3] overflow-hidden rounded-xl bg-neutral-900 shadow-md transition-all duration-300 group-hover:shadow-xl group-focus-visible:ring-2 group-focus-visible:ring-amber-400 motion-reduce:transition-none">
      @if (! empty($deal['image']) && is_file(public_path($deal['image'])))
        <img src="{{ asset($deal['image']) }}" alt="{{ $deal['title'] }}" loading="lazy"
             decoding="async" width="400" height="300" class="absolute inset-0 h-full w-full object-cover transition-transform
             duration-500 group-hover:scale-105 motion-reduce:transition-none">
      @else
        {{-- TODO(manual): image {{ $deal['image'] }} (square product photo) --}}
        <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-neutral-800 to-neutral-900">
            <svg class="h-10 w-10 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z" />
            </svg>
        </div>
      @endif
      <span class="absolute left-2 top-2 rounded bg-amber-400 px-2 py-0.5 text-xs font-bold text-black" :class="ended({{ $deal['ends_ms'] }}) && 'opacity-50'">
        -{{ $deal['discount'] }}%
      </span>
    </div>

    <p class="mt-3 flex items-center gap-2 text-sm text-white/70" role="timer" aria-live="off">
      <span class="h-2 w-2 rounded-full bg-amber-400" aria-hidden="true" :class="ended({{ $deal['ends_ms'] }}) ? 'bg-gray-500' : (left({{ $deal['ends_ms'] }}) < 600 ? 'bg-red-400 animate-pulse motion-reduce:animate-none' : (left({{ $deal['ends_ms'] }}) < 3600 ? 'bg-amber-400 animate-pulse motion-reduce:animate-none' : 'bg-amber-400'))"></span>
      <span>
        <span x-show="!ended({{ $deal['ends_ms'] }})">Ends in </span>
        <span class="tabular-nums" style="min-width: 5ch; display: inline-block;" x-text="fmt({{ $deal['ends_ms'] }})">{{ $deal['initial'] }}</span>
      </span>
      <span class="sr-only">Ends in about {{ (int) round($deal['secs'] / 3600) }} hours</span>
    </p>

    <h3 class="mt-1 line-clamp-2 text-base font-semibold text-white group-hover:underline underline-offset-4">{{ $deal['title'] }}</h3>
    <p class="mt-1 flex flex-wrap items-baseline gap-2">
      <span class="text-lg font-bold text-white tabular-nums">₱{{ number_format((float) $deal['price'], 2) }}</span>
      <span class="text-sm text-white/50 line-through tabular-nums">₱{{ number_format((float) $deal['original_price'], 2) }}</span>
    </p>
    <p class="mt-1 text-xs text-white/60 tabular-nums">Save ₱{{ number_format(max(0, (float) $deal['original_price'] - (float) $deal['price']), 2) }}</p>
    <p class="mt-1 text-sm text-white/70">Sold by {{ $deal['seller'] }}</p>
</a>
