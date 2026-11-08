{{-- @props = the data this component receives --}}
@props(['deal'])

<a href="{{ route('products.index') }}"
   {{-- TODO(backend): link to the listing page --}}
   class="group block focus-visible:outline-none"
   :class="ended({{ $deal['ends_ms'] }}) && 'opacity-50'">
    {{-- group = children can react to hover with group-hover: --}}

    <div class="relative aspect-square overflow-hidden rounded-lg bg-gray-800 shadow-md transition-all duration-300 group-hover:shadow-xl group-focus-visible:ring-2 group-focus-visible:ring-amber-400">
      @if (file_exists(public_path($deal['image'])))
        <img src="{{ asset($deal['image']) }}" alt="{{ $deal['title'] }}" loading="lazy"
             decoding="async" class="absolute inset-0 h-full w-full object-cover transition-transform
             duration-500 group-hover:scale-105 motion-reduce:transition-none">
      @else
        {{-- TODO(manual): image {{ $deal['image'] }} (square product photo) --}}
        <div class="absolute inset-0 bg-gray-300"></div>
      @endif
      <span class="absolute left-2 top-2 rounded bg-amber-400 px-2 py-0.5 text-xs font-bold text-black">
        -{{ $deal['discount'] }}%
      </span>
    </div>

    <p class="mt-3 flex items-center gap-2 text-sm text-white/70" role="timer" aria-live="off">
      <span class="h-2 w-2 rounded-full bg-amber-400" aria-hidden="true"></span>
      <span>
        <span x-show="!ended({{ $deal['ends_ms'] }})">Ends in </span>
        <span class="tabular-nums" x-text="fmt({{ $deal['ends_ms'] }})">{{ $deal['initial'] }}</span>
      </span>
    </p>
    {{-- x-text fills the text from Alpine state --}}

    <h3 class="mt-1 text-base font-semibold text-white group-hover:underline underline-offset-4">{{ $deal['title'] }}</h3>
    <p class="mt-1 flex items-baseline gap-2">
      <span class="text-lg font-bold text-white">₱{{ number_format($deal['price']) }}</span>
      <span class="text-sm text-white/50 line-through">₱{{ number_format($deal['original_price']) }}</span>
    </p>
    <p class="mt-1 text-sm text-white/70">Sold by {{ $deal['seller'] }}</p>
</a>
