{{-- NOT WIRED YET: planned for the My Purchase cards (props-driven). Profile My Purchases tab currently repeats this markup inline. Do not delete. --}}
@props(['order'])

<div class="flex flex-col sm:flex-row gap-4 bg-gray-100 rounded-2xl p-4 shadow-sm transition duration-200 hover:shadow-md hover:-translate-y-0.5 motion-reduce:transform-none">
    <div class="shrink-0">
        @if(!empty($order['image']) && file_exists(public_path($order['image'])))
            <img src="{{ asset($order['image']) }}" alt="{{ $order['title'] }}" class="h-28 w-28 rounded-xl object-cover">
        @else
            <div class="h-28 w-28 rounded-xl bg-gray-200"></div>
        @endif
    </div>
    <div class="flex-1 min-w-0">
        <h4 class="font-bold text-lg text-gray-900 truncate">{{ $order['title'] }}</h4>
        <p class="text-sm text-gray-600">Variation: {{ $order['variation'] }}</p>
        <p class="text-sm text-gray-600">Qty : {{ $order['qty'] }}</p>
        <p class="text-sm text-gray-600">Seller : <strong class="text-gray-900">{{ $order['seller'] }}</strong></p>
    </div>
    <div class="flex flex-row sm:flex-col justify-between sm:justify-between items-center sm:items-end gap-2">
        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $order['status'] === 'to-pay' ? 'bg-brand/10 text-brand' : 'bg-gray-200 text-gray-700' }}">
            {{ $order['status'] === 'to-pay' ? 'Pending' : ($order['status'] === 'to-ship' ? 'To Ship' : 'Completed') }}
        </span>
        <div class="text-right">
            <p class="text-xs text-gray-500 font-bold uppercase">Total</p>
            <p class="font-bold text-gray-900 whitespace-nowrap">&#8369;{{ number_format($order['total'], 2) }}</p>
        </div>
    </div>
</div>
