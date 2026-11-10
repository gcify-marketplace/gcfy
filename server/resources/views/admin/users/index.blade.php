<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Platform Administration</p>
            <h1 class="text-2xl font-bold text-gray-900">User accounts</h1>
            <p class="text-sm text-gray-500">Search accounts, approve pending vendors, and suspend or re-activate accounts.</p>
            <nav class="mt-3 flex gap-2 text-sm">
                <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-brand bg-brand/5 px-3 py-1.5 font-semibold text-brand">Users</a>
                <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-gray-600 hover:border-brand hover:text-brand">Orders</a>
            </nav>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        {{-- Totals per status (GROUP BY status) --}}
        <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach (['all' => 'All', 'active' => 'Active', 'pending' => 'Pending', 'suspended' => 'Suspended'] as $key => $label)
                @php $total = $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0); @endphp
                <a href="{{ route('admin.users.index', array_filter(['status' => $key === 'all' ? null : $key, 'q' => $search])) }}"
                   class="rounded-xl border bg-white p-4 shadow-sm transition hover:border-brand {{ ($status ?? 'all') === $key || ($key === 'all' && ! $status) ? 'border-brand' : 'border-gray-200' }}">
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $total }}</p>
                </a>
            @endforeach
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('admin.users.index') }}" class="mb-4 flex flex-col gap-2 sm:flex-row">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Search name or email"
                   class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand sm:max-w-sm">
            <button type="submit" class="rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white hover:opacity-90">Search</button>
            @if ($search !== '' || $status)
                <a href="{{ route('admin.users.index') }}" class="px-2 py-2 text-sm text-gray-500 hover:text-gray-900">Clear</a>
            @endif
        </form>

        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Department</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $user)
                        @php
                            $badge = [
                                'active' => 'bg-green-50 text-green-700',
                                'pending' => 'bg-amber-50 text-amber-700',
                                'suspended' => 'bg-red-50 text-red-700',
                            ][$user->status] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <tr>
                            <td class="px-4 py-3 text-gray-500">{{ $user->user_id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">
                                {{ $user->name }}
                                @if ($user->isAdmin())
                                    <span class="ml-1 rounded bg-brand/10 px-1.5 py-0.5 text-[10px] font-bold uppercase text-brand">Admin</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                            <td class="px-4 py-3 capitalize text-gray-600">{{ $user->user_type }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $user->department?->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ $user->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if (! $user->isAdmin() && ! $user->is(auth()->user()) && $user->status === 'pending')
                                    {{-- Approve: pending -> active (vendors wait here until an admin approves them) --}}
                                    <form method="POST" action="{{ route('admin.users.status', $user) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="active">
                                        <button type="submit" class="rounded-lg bg-brand px-3 py-1 text-xs font-semibold text-white hover:opacity-90">Approve</button>
                                    </form>
                                @endif
                                @if (! $user->isAdmin() && ! $user->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.users.status', $user) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        @if ($user->status === 'suspended')
                                            <input type="hidden" name="status" value="active">
                                            <button type="submit" class="rounded-lg border border-green-600 px-3 py-1 text-xs font-semibold text-green-700 hover:bg-green-50">Activate</button>
                                        @else
                                            <input type="hidden" name="status" value="suspended">
                                            <button type="submit" onclick="return confirm('Suspend {{ addslashes($user->name) }}? They will not be able to log in.')"
                                                    class="rounded-lg border border-red-600 px-3 py-1 text-xs font-semibold text-red-700 hover:bg-red-50">Suspend</button>
                                        @endif
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-gray-500">No users match this search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</x-main-layout>
