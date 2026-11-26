{{-- Platform fee rule for the logged-in user's store (FeeService: N free completed orders, then a %). --}}
@php($trial = \App\Services\FeeService::trial((int) auth()->user()?->store?->store_id))
<p class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-xs text-gray-600" role="note">
    <span class="font-bold text-gray-900">Platform fee:</span>
    @if ($trial['active'])
        your first {{ $trial['free_orders'] }} completed orders are free ({{ $trial['left'] }} left), then GC Marketplace keeps {{ \App\Services\FeeService::percentLabel() }} of each completed order.
    @else
        {{ \App\Services\FeeService::percentLabel() }} of each completed order (your {{ $trial['free_orders'] }} free orders are used up). Fees show as "Platform Fee" lines below; refunds give the fee back.
    @endif
</p>
