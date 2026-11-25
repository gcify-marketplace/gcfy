<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Platform Administration</p>
            <h1 class="text-2xl font-bold text-gray-900">Store reports</h1>
            <p class="text-sm text-gray-500">Reports buyers sent with "Report Seller". Resolve after you act on them (for example suspend the owner in Users), or dismiss them.</p>
            <div class="mt-3">@include('admin.partials.nav', ['active' => 'reports'])</div>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            @foreach (['all' => 'All', 'open' => 'Open', 'resolved' => 'Resolved', 'dismissed' => 'Dismissed'] as $key => $label)
                <a href="{{ route('admin.reports.index', ['status' => $key]) }}"
                   class="rounded-xl border bg-white p-4 shadow-sm transition hover:border-brand {{ $status === $key ? 'border-brand' : 'border-gray-200' }}">
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0) }}</p>
                </a>
            @endforeach
        </div>

        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Store</th>
                        <th class="px-4 py-3">Reason</th>
                        <th class="px-4 py-3">Reported by</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($reports as $report)
                        @php
                            $badge = ['open' => 'bg-amber-50 text-amber-700', 'resolved' => 'bg-green-50 text-green-700', 'dismissed' => 'bg-gray-100 text-gray-600'][$report->status] ?? 'bg-gray-100 text-gray-700';
                            $storeUrl = $report->store->vendorProfile ? route('vendor.show', $report->store_id) : route('profile.show', $report->store_id);
                        @endphp
                        <tr class="align-top">
                            <td class="px-4 py-3 text-gray-500">{{ $report->report_id }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ $storeUrl }}" class="font-medium text-gray-900 hover:text-brand">{{ $report->store->store_name }}</a>
                                @if ($report->product)
                                    <span class="block text-xs text-gray-400">Listing: {{ $report->product->name }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-700">
                                {{ $report->reason }}
                                @if ($report->details)
                                    <span class="mt-1 block max-w-sm text-xs text-gray-500">{{ $report->details }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $report->reporter->name }}<span class="block text-xs text-gray-400">{{ $report->reporter->email }}</span></td>
                            <td class="px-4 py-3 text-gray-600">{{ $report->created_at?->format('M j, Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ $report->status }}</span>
                                @if ($report->resolver)
                                    <span class="block text-xs text-gray-400">by {{ $report->resolver->name }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if ($report->status === 'open')
                                    <div class="flex justify-end gap-2">
                                        @foreach (['resolved' => 'Resolve', 'dismissed' => 'Dismiss'] as $to => $label)
                                            <form method="POST" action="{{ route('admin.reports.resolve', $report) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $to }}">
                                                <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $to === 'dismissed' ? 'border border-gray-200 text-gray-600 hover:bg-gray-50' : 'bg-brand text-white hover:opacity-90' }}">{{ $label }}</button>
                                            </form>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No reports here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $reports->links() }}</div>
    </div>
</x-main-layout>
