@php
    $isGuest = ! auth()->check();
    $statusClass = match ($product['status'] ?? 'Live Stocks') {
        'Live Stocks' => 'bg-red-500',
        'Reserved' => 'bg-yellow-500',
        'Sold Out' => 'bg-gray-500',
        default => 'bg-gray-400',
    };
@endphp

<x-main-layout>
    <div class="mx-auto w-full max-w-5xl px-4 py-6 sm:px-6 sm:py-8"
         x-data="{ loginPrompt: false }">

        {{-- Guest login prompt banner --}}
        <div x-show="loginPrompt" x-cloak role="alert"
             class="mb-4 flex items-center justify-between gap-3 rounded-2xl border border-brand/20 bg-brand/5 px-4 py-3 text-sm text-gray-700">
            <span><strong class="text-brand">Log in / verify your GC account</strong> to continue.</span>
            <a href="{{ route('login') }}?redirect={{ urlencode(request()->fullUrl()) }}" class="rounded-lg bg-brand px-3 py-2 text-xs font-bold text-white hover:bg-brand/90">Log in</a>
        </div>

        <a href="{{ route('vendors.products') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand rounded">&larr; Back to Vendor Offers</a>

        <div class="mt-4 grid gap-6 md:grid-cols-2">
            {{-- Image card --}}
            <div class="relative overflow-hidden rounded-2xl border border-gray-200 bg-gray-100 shadow-sm">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" width="640" height="480" loading="eager" decoding="async"
                     class="aspect-[4/3] w-full object-cover" onerror="this.onerror=null; this.remove();">
                <div class="absolute left-3 top-3">
                    <span class="rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white shadow {{ $statusClass }}">{{ $product['status'] }}</span>
                </div>
            </div>

            {{-- Detail card --}}
            <div class="flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded bg-gray-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-gray-600">{{ $product['tag'] }}</span>
                    @if(!empty($product['condition']))
                        <span class="rounded bg-gray-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-gray-600">{{ $product['condition'] }}</span>
                    @endif
                    <span class="rounded bg-brand/10 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand">{{ $product['category'] }}</span>
                </div>

                <h1 class="text-2xl font-black tracking-tight text-gray-900">{{ $product['name'] }}</h1>

                {{-- Stars --}}
                <div class="flex items-center gap-2" :title="'Rated {{ $product['rating'] }} out of 5'">
                    <span class="relative inline-flex">
                        <span class="flex gap-0.5 text-gray-300" aria-hidden="true">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/></svg>
                            @endfor
                        </span>
                        <span class="absolute inset-y-0 left-0 overflow-hidden" style="width: {{ ($product['rating'] / 5) * 100 }}%">
                            <span class="flex gap-0.5 text-yellow-400" aria-hidden="true">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/></svg>
                                @endfor
                            </span>
                        </span>
                    </span>
                    <span class="text-sm font-semibold text-gray-700 tabular-nums">{{ number_format($product['rating'], 1) }}</span>
                    <span class="text-sm text-gray-500">({{ $product['reviews'] }} reviews)</span>
                </div>

                <p class="text-sm leading-relaxed text-gray-600">{{ $product['description'] }}</p>

                <div class="flex items-center gap-3 text-xs text-gray-500">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21a2 2 0 002-2V9a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2h10z"/><path d="M12 3v4"/></svg>
                    <span>{{ $product['location'] }}</span>
                </div>

                {{-- Vendor row --}}
                @if($vendor)
                    <a href="{{ route('vendor.show', $vendor['id']) }}" class="mt-1 flex items-center gap-3 rounded-xl border border-gray-100 p-3 transition hover:border-brand/30 hover:bg-brand/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                        <img src="{{ asset($vendor['logo']) }}" alt="{{ $vendor['name'] }} logo" class="h-12 w-12 rounded-xl border border-gray-100 object-cover" width="48" height="48" loading="lazy" decoding="async">
                        <span class="min-w-0">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-400">Sold by</span>
                            <span class="block truncate font-bold text-gray-900">{{ $vendor['name'] }}</span>
                            <span class="block text-[11px] text-gray-500">{{ $vendor['category'] }}</span>
                        </span>
                        <svg class="ml-auto h-5 w-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                @endif

                {{-- Actions --}}
                <div class="mt-auto flex flex-wrap gap-3 pt-2">
                    <button type="button"
                        @if($isGuest)
                            @click="loginPrompt = true"
                        @else
                            @click="window.dispatchEvent(new CustomEvent('open-chat', { detail: { key: @js($vendor['chatKey'] ?? 'samantha') } }))"
                        @endif
                        class="inline-flex h-11 flex-1 items-center justify-center gap-2 rounded-xl bg-brand px-6 text-sm font-bold text-white transition hover:bg-brand/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                        Message Seller
                    </button>
                    <a href="{{ route('vendors.products') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-gray-200 px-6 text-sm font-semibold text-gray-700 transition hover:border-brand hover:text-brand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">View More</a>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>
