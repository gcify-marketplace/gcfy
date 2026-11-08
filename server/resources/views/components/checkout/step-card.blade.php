{{--
    Checkout Step Card
    Usage: <x-checkout.step-card :number="1" title="Shipping Info"> Content </x-checkout.step-card>
--}}
@props(['number' => null, 'title' => null])

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden transition-all duration-200">
    <div class="p-5 border-b border-gray-100 flex items-center gap-3 bg-gray-50/50">
        @if($number)
            <span class="flex items-center justify-center w-6 h-6 rounded-full bg-brand/10 text-brand text-xs font-bold border border-brand/20">
                {{ $number }}
            </span>
        @endif
        <h3 class="text-sm font-bold text-gray-900">{{ $title }}</h3>
    </div>
    <div class="p-6">
        {{ $slot }}
    </div>
</div>
