{{-- Seller / vendor order details (inside the order row): meet-up time, reschedule, return decision, timeline.
     $order = OrderPresenter::sellerRow(). Plain forms: PATCH /orders/{id}/meetup, PATCH /returns/{id}. --}}
@props(['order'])
@php
    $forms = \App\Support\OrderPresenter::forms();
    $return = $order['return'] ?? null;
@endphp
<div x-data="{ details: false }" class="mt-1 text-left">
    @if ($order['meetup_when'])
        <p class="text-[11px] text-gray-500">Meet-up: <span class="font-semibold text-gray-700">{{ $order['meetup_when'] }}</span></p>
    @endif
    @if ($return)
        <p class="mt-1 inline-block rounded-md border px-2 py-0.5 text-[10px] font-bold {{ $return['status'] === 'requested' ? 'border-orange-200 bg-orange-50 text-orange-700' : 'border-gray-200 bg-gray-50 text-gray-600' }}">{{ $return['label'] }}</p>
    @endif
    <button type="button" @click="details = !details" :aria-expanded="details" class="mt-1 block text-[11px] font-bold text-brand hover:underline">
        <span x-text="details ? 'Hide details' : 'Details{{ $return && in_array($return['status'], ['requested', 'approved'], true) ? ' · action needed' : '' }}'"></span>
    </button>

    <div x-show="details" x-cloak class="mt-2 w-72 space-y-3 rounded-xl border border-gray-100 bg-gray-50 p-3">
        @if (! empty($order['buyer_id']))
            <div class="flex items-center gap-2 border-b border-gray-200 pb-2.5">
                <a href="{{ route('profile.show', $order['buyer_id']) }}" class="flex-1 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-center text-[11px] font-bold text-gray-700 transition hover:border-brand hover:text-brand">View Buyer Profile</a>
                <form method="POST" action="{{ route('orders.contact-buyer', $order['order_id']) }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full rounded-lg bg-brand px-2.5 py-1.5 text-[11px] font-bold text-white transition hover:bg-brand/90">Contact Buyer</button>
                </form>
            </div>
        @endif
        @if ($order['meetup_notes'])
            <p class="text-xs text-gray-600">Buyer note: “{{ $order['meetup_notes'] }}”</p>
        @endif

        <ol class="space-y-1.5 border-l-2 border-gray-200 pl-3">
            @foreach ($order['timeline'] as $step)
                <li class="text-[11px] {{ $step['done'] ? 'font-semibold text-gray-800' : 'text-gray-400' }}">{{ $step['label'] }}@if ($step['at'])<span class="block font-normal text-gray-500">{{ $step['at'] }}</span>@endif</li>
            @endforeach
        </ol>

        @if ($return)
            <div class="rounded-lg border border-orange-100 bg-white p-2 text-xs">
                <p class="font-bold text-gray-900">Return: {{ $return['reason'] }}</p>
                @if ($return['details'])<p class="mt-0.5 text-gray-600">{{ $return['details'] }}</p>@endif
                @if ($return['status'] === 'requested')
                    <form method="POST" action="{{ route('returns.update', $return['id']) }}" class="mt-2 space-y-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="seller_note" maxlength="255" placeholder="Note to the buyer (required to reject)" class="w-full rounded-lg border-gray-300 text-xs">
                        <div class="flex gap-2">
                            <button type="submit" name="action" value="approve" class="flex-1 rounded-lg bg-brand px-2 py-1.5 font-bold text-white hover:bg-brand/90">Approve</button>
                            <button type="submit" name="action" value="reject" class="flex-1 rounded-lg border border-red-200 px-2 py-1.5 font-bold text-red-700 hover:bg-red-50">Reject</button>
                        </div>
                    </form>
                @elseif ($return['status'] === 'approved')
                    <form method="POST" action="{{ route('returns.update', $return['id']) }}" class="mt-2" onsubmit="return confirm('Refund ₱{{ number_format($order['total'], 2) }} to the buyer? Only do this after you got the item back.')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="refund">
                        <button type="submit" class="w-full rounded-lg bg-green-600 px-2 py-1.5 font-bold text-white hover:bg-green-700">Item returned: mark refunded</button>
                    </form>
                @else
                    <p class="mt-1 text-gray-500">{{ $return['label'] }}{{ $return['status'] === 'refunded' ? ' ₱'.number_format($return['refund_amount'], 2) : '' }}{{ $return['seller_note'] ? ' · '.$return['seller_note'] : '' }}</p>
                @endif
            </div>
        @endif

        @if ($order['can_reschedule'])
            <form method="POST" action="{{ route('orders.meetup', $order['order_id']) }}" class="space-y-2 text-xs">
                @csrf
                @method('PATCH')
                <p class="font-bold text-gray-900">Set / reschedule the meet-up</p>
                <select name="meetup_location" aria-label="Meet-up place" class="w-full rounded-lg border-gray-300 text-xs">
                    @foreach ($forms['spots'] as $spot)
                        <option value="{{ $spot }}" @selected($spot === $order['meetup'])>{{ $spot }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <input type="date" name="meetup_date" required aria-label="Meet-up date" value="{{ $order['meetup_date'] ?? now()->addDay()->toDateString() }}" min="{{ now()->toDateString() }}" max="{{ now()->addDays($forms['days'])->toDateString() }}" class="w-1/2 rounded-lg border-gray-300 text-xs">
                    <select name="meetup_time" required aria-label="Meet-up time" class="w-1/2 rounded-lg border-gray-300 text-xs">
                        @foreach ($forms['slots'] as $value => $label)
                            <option value="{{ $value }}" @selected($value === ($order['meetup_time'] ?? '10:00'))>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full rounded-lg border border-brand px-2 py-1.5 font-bold text-brand hover:bg-brand hover:text-white">Save meet-up</button>
            </form>
        @endif
    </div>
</div>
