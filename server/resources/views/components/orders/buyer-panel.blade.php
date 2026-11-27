{{-- Under each "My Purchases" card: tracking timeline, reschedule the meet-up, return / refund.
     $order = OrderPresenter::buyerCard(), $forms = ProfileController 'orderForms'.
     Plain forms (no fetch): PATCH /orders/{id}/meetup, POST /orders/{id}/return. --}}
@props(['order', 'forms' => null])
@php($forms ??= \App\Support\OrderPresenter::forms())
@php($return = $order['return'] ?? null)
<div x-data="{ panel: null }" class="mt-3 border-t border-gray-100 pt-3">
    <div class="flex flex-wrap items-center gap-2 text-xs">
        <button type="button" @click="panel = panel === 'track' ? null : 'track'" :aria-expanded="panel === 'track'"
                class="rounded-lg border border-gray-200 px-3 py-1.5 font-bold text-gray-700 hover:bg-gray-50">Track order</button>
        @if (! empty($order['store_id']))
            <button type="button"
                    @click="window.dispatchEvent(new CustomEvent('open-chat', { detail: { store: {{ (int) $order['store_id'] }}, product: {{ ! empty($order['product_id']) ? (int) $order['product_id'] : 'null' }} } }))"
                    class="rounded-lg border border-brand/30 px-3 py-1.5 font-bold text-brand transition hover:bg-brand/5">
                Message Seller
            </button>
        @endif
        @if ($order['can_reschedule'])
            <button type="button" @click="panel = panel === 'meetup' ? null : 'meetup'" :aria-expanded="panel === 'meetup'"
                    class="rounded-lg border border-gray-200 px-3 py-1.5 font-bold text-gray-700 hover:bg-gray-50">Reschedule meet-up</button>
        @endif
        @if ($order['can_return'])
            <button type="button" @click="panel = panel === 'return' ? null : 'return'" :aria-expanded="panel === 'return'"
                    class="rounded-lg border border-orange-200 px-3 py-1.5 font-bold text-orange-700 hover:bg-orange-50">Return / Refund</button>
            <span class="text-gray-400">Until {{ $order['return_deadline'] }}</span>
        @endif
        @if ($return)
            <span class="rounded-md border px-2 py-1 font-bold {{ ['requested' => 'border-orange-200 bg-orange-50 text-orange-700', 'approved' => 'border-blue-200 bg-blue-50 text-blue-700', 'rejected' => 'border-red-200 bg-red-50 text-red-700', 'refunded' => 'border-green-200 bg-green-50 text-green-700'][$return['status']] ?? '' }}">
                {{ $return['label'] }}{{ $return['status'] === 'refunded' ? ': ₱'.number_format($return['refund_amount'], 2) : '' }}
            </span>
            @if ($return['seller_note'])
                <span class="text-gray-500">Seller: “{{ $return['seller_note'] }}”</span>
            @endif
        @endif
    </div>

    {{-- Tracking timeline --}}
    <ol x-show="panel === 'track'" x-cloak class="mt-3 space-y-2 border-l-2 border-gray-100 pl-4">
        @foreach ($order['timeline'] as $step)
            <li class="relative">
                <span class="absolute -left-[1.4rem] top-1 h-3 w-3 rounded-full {{ $step['done'] ? 'bg-brand' : 'bg-gray-200' }}" aria-hidden="true"></span>
                <p class="text-xs font-bold {{ $step['done'] ? 'text-gray-900' : 'text-gray-400' }}">{{ $step['label'] }}</p>
                @if ($step['at'])
                    <p class="text-[11px] text-gray-500">{{ $step['at'] }}</p>
                @endif
            </li>
        @endforeach
    </ol>

    @if ($order['can_reschedule'])
        <form x-show="panel === 'meetup'" x-cloak method="POST" action="{{ route('orders.meetup', $order['order_id']) }}" class="mt-3 grid grid-cols-1 gap-3 rounded-xl bg-gray-50 p-3 sm:grid-cols-3">
            @csrf
            <input type="hidden" name="_return" value="/profile?tab=purchases">
            @method('PATCH')
            <label class="text-xs font-semibold text-gray-700">Place
                <select name="meetup_location" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                    @foreach ($forms['spots'] as $spot)
                        <option value="{{ $spot }}" @selected($spot === $order['meetup'])>{{ $spot }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-xs font-semibold text-gray-700">Date
                <input type="date" name="meetup_date" required value="{{ $order['meetup_date'] ?? now()->addDay()->toDateString() }}" min="{{ now()->toDateString() }}" max="{{ now()->addDays($forms['days'])->toDateString() }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </label>
            <label class="text-xs font-semibold text-gray-700">Time
                <select name="meetup_time" required class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                    @foreach ($forms['slots'] as $value => $label)
                        <option value="{{ $value }}" @selected($value === ($order['meetup_time'] ?? '10:00'))>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-xs font-semibold text-gray-700 sm:col-span-3">Note (optional)
                <input type="text" name="meetup_notes" maxlength="500" value="{{ $order['meetup_notes'] }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </label>
            <div class="sm:col-span-3 flex justify-end">
                <button type="submit" class="rounded-lg bg-brand px-4 py-2 text-xs font-bold text-white hover:bg-brand/90">Save meet-up</button>
            </div>
        </form>
    @endif

    @if ($order['can_return'])
        <form x-show="panel === 'return'" x-cloak method="POST" action="{{ route('orders.return', $order['order_id']) }}" class="mt-3 space-y-3 rounded-xl bg-orange-50/50 p-3">
            @csrf
            <input type="hidden" name="_return" value="/profile?tab=purchases">
            <p class="text-xs text-gray-600">Returns are accepted within {{ $forms['window'] }} days of completion. If the seller approves, bring the item back at a meet-up and they refund you.</p>
            <label class="block text-xs font-semibold text-gray-700">Reason
                <select name="reason" required class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                    @foreach ($forms['reasons'] as $reason)
                        <option value="{{ $reason }}">{{ $reason }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-xs font-semibold text-gray-700">Details
                <textarea name="details" rows="2" maxlength="500" placeholder="What is wrong with the item?" class="mt-1 w-full rounded-lg border-gray-300 text-sm"></textarea>
            </label>
            <div class="flex justify-end">
                <button type="submit" class="rounded-lg bg-orange-600 px-4 py-2 text-xs font-bold text-white hover:bg-orange-700">Send return request</button>
            </div>
        </form>
    @endif
</div>
