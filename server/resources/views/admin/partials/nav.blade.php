{{-- Persistent admin section tabs. Usage: @include('admin.partials.nav', ['active' => 'users']) --}}
@php
    $tabs = [
        'home' => ['Dashboard', 'admin.home'],
        'users' => ['Users', 'admin.users.index'],
        'orders' => ['Orders', 'admin.orders.index'],
        'catalog' => ['Catalog', 'admin.catalog.index'],
        'vouchers' => ['Promo codes', 'admin.vouchers.index'],
        'payouts' => ['Payouts', 'admin.payouts.index'],
        'reports' => ['Reports', 'admin.reports.index'],
        'returns' => ['Returns', 'admin.returns.index'],
        'support' => ['Support', 'admin.support.index'],
    ];
@endphp

<nav aria-label="Admin sections" class="-mb-px flex items-center gap-1 overflow-x-auto scrollbar-hide">
    @foreach ($tabs as $key => [$label, $route])
        @php $isActive = ($active ?? '') === $key; @endphp
        <a href="{{ route($route) }}"
           @if ($isActive) aria-current="page" @endif
           class="whitespace-nowrap border-b-2 px-3.5 py-2.5 text-sm transition-colors {{ $isActive ? 'border-brand font-semibold text-brand' : 'border-transparent font-medium text-gray-500 hover:border-gray-300 hover:text-gray-900' }}">
            {{ $label }}
        </a>
    @endforeach
</nav>
