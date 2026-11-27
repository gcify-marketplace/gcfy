<x-admin.layout
    active="users"
    title="User accounts"
    subtitle="Search accounts, approve pending vendors, and suspend or re-activate accounts."
>
    {{-- Totals per status (GROUP BY status) --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        @foreach (['all' => 'All', 'active' => 'Active', 'pending' => 'Pending', 'suspended' => 'Suspended'] as $key => $label)
            @php
                $total = $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0);
                $isActive = ($status ?? 'all') === $key || ($key === 'all' && ! $status);
            @endphp
            <x-admin.filter-card
                :href="route('admin.users.index', array_filter(['status' => $key === 'all' ? null : $key, 'q' => $search]))"
                :label="$label"
                :value="$total"
                :active="$isActive"
            />
        @endforeach
    </div>

    {{-- Users table card with integrated search toolbar and pagination footer --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-5 py-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                @if ($status)
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="search" name="q" maxlength="50" value="{{ $search }}" placeholder="Search name or email"
                       class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand sm:max-w-sm">
                <div class="flex items-center gap-2">
                    <button type="submit" class="rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:opacity-90">Search</button>
                    @if ($search !== '' || $status)
                        <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-gray-200 px-3 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto lg:overflow-x-visible">
            <table class="w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="whitespace-nowrap px-3 py-3">ID</th>
                        <th class="px-3 py-3">Name</th>
                        <th class="px-3 py-3">Email</th>
                        <th class="whitespace-nowrap px-3 py-3">Type</th>
                        <th class="px-3 py-3">Department</th>
                        <th class="whitespace-nowrap px-3 py-3">Status</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Action</th>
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
                        <tr class="align-top transition-colors hover:bg-gray-50/60">
                            <td class="whitespace-nowrap px-3 py-3 text-gray-500">{{ $user->user_id }}</td>
                            <td class="break-words px-3 py-3 font-medium text-gray-900">
                                {{ $user->name }}
                                @if ($user->isAdmin())
                                    <span class="ml-1 inline-flex items-center rounded-full bg-brand/10 px-2 py-0.5 text-[10px] font-bold uppercase text-brand">Admin</span>
                                @endif
                            </td>
                            <td class="break-all px-3 py-3 text-gray-600">{{ $user->email }}</td>
                            <td class="whitespace-nowrap px-3 py-3 capitalize text-gray-600">{{ $user->user_type }}</td>
                            <td class="break-words px-3 py-3 text-gray-600">{{ $user->department?->name ?? '—' }}</td>
                            <td class="whitespace-nowrap px-3 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ $user->status }}</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if (! $user->isAdmin() && ! $user->is(auth()->user()) && $user->status === 'pending')
                                        {{-- Approve: pending -> active (vendors wait here until an admin approves them) --}}
                                        <form method="POST" action="{{ route('admin.users.status', $user) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="active">
                                            <button type="submit" class="rounded-lg bg-brand px-2.5 py-1 text-xs font-semibold text-white transition hover:opacity-90">Approve</button>
                                        </form>
                                    @endif
                                    @if (! $user->isAdmin() && ! $user->is(auth()->user()))
                                        <form method="POST" action="{{ route('admin.users.status', $user) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            @if ($user->status === 'suspended')
                                                <input type="hidden" name="status" value="active">
                                                <button type="submit" class="rounded-lg border border-green-600 px-2.5 py-1 text-xs font-semibold text-green-700 transition hover:bg-green-50">Activate</button>
                                            @else
                                                <input type="hidden" name="status" value="suspended">
                                                <button type="submit" onclick="return confirm('Suspend {{ addslashes($user->name) }}? They will not be able to log in.')"
                                                        class="rounded-lg border border-red-600 px-2.5 py-1 text-xs font-semibold text-red-700 transition hover:bg-red-50">Suspend</button>
                                            @endif
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-sm text-gray-500">No users match this search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-gray-100 px-5 py-3.5">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-admin.layout>
