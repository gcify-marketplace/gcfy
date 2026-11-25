{{-- Admin section tabs. Usage: @include('admin.partials.nav', ['active' => 'users']) --}}
<nav class="flex flex-wrap gap-2 text-sm">
    @foreach (['home' => ['Dashboard', 'admin.home'], 'users' => ['Users', 'admin.users.index'], 'orders' => ['Orders', 'admin.orders.index'], 'payouts' => ['Payouts', 'admin.payouts.index'], 'reports' => ['Reports', 'admin.reports.index']] as $key => [$label, $route])
        <a href="{{ route($route) }}"
           class="rounded-lg border px-3 py-1.5 {{ $active === $key ? 'border-brand bg-brand/5 font-semibold text-brand' : 'border-gray-200 text-gray-600 hover:border-brand hover:text-brand' }}">{{ $label }}</a>
    @endforeach
</nav>
