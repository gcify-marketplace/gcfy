<x-admin.layout
    active="reports"
    title="Store reports"
    subtitle='Reports buyers sent with "Report Seller". Resolve after you act on them (for example suspend the owner in Users), or dismiss them.'
>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        @foreach (['all' => 'All', 'open' => 'Open', 'resolved' => 'Resolved', 'dismissed' => 'Dismissed'] as $key => $label)
            <x-admin.filter-card
                :href="route('admin.reports.index', ['status' => $key])"
                :label="$label"
                :value="$key === 'all' ? $counts->sum() : ($counts[$key] ?? 0)"
                :active="$status === $key"
            />
        @endforeach
    </div>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto lg:overflow-x-visible">
            <table class="w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="whitespace-nowrap px-3 py-3">#</th>
                        <th class="px-3 py-3">Store</th>
                        <th class="px-3 py-3">Reason</th>
                        <th class="px-3 py-3">Reported by</th>
                        <th class="whitespace-nowrap px-3 py-3">Date</th>
                        <th class="whitespace-nowrap px-3 py-3">Status</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($reports as $report)
                        @php
                            $badge = ['open' => 'bg-amber-50 text-amber-700', 'resolved' => 'bg-green-50 text-green-700', 'dismissed' => 'bg-gray-100 text-gray-600'][$report->status] ?? 'bg-gray-100 text-gray-700';
                            $storeUrl = $report->store->vendorProfile ? route('vendor.show', $report->store_id) : route('profile.show', $report->store_id);
                        @endphp
                        <tr class="align-top transition-colors hover:bg-gray-50/60">
                            <td class="whitespace-nowrap px-3 py-3 text-gray-500">{{ $report->report_id }}</td>
                            <td class="break-words px-3 py-3">
                                <a href="{{ $storeUrl }}" class="font-medium text-gray-900 hover:text-brand">{{ $report->store->store_name }}</a>
                                @if ($report->product)
                                    <span class="block text-xs text-gray-400">Listing: {{ $report->product->name }}</span>
                                @endif
                            </td>
                            <td class="break-words px-3 py-3 text-gray-700">
                                {{ $report->reason }}
                                @if ($report->details)
                                    <span class="mt-1 block max-w-xs text-xs text-gray-500">{{ $report->details }}</span>
                                @endif
                            </td>
                            <td class="break-words px-3 py-3 text-gray-600">
                                {{ $report->reporter->name }}
                                <span class="block break-all text-xs text-gray-400">{{ $report->reporter->email }}</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-gray-600">{{ $report->created_at?->format('M j, Y') }}</td>
                            <td class="whitespace-nowrap px-3 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $badge }}">{{ $report->status }}</span>
                                @if ($report->resolver)
                                    <span class="mt-0.5 block text-xs text-gray-400">by {{ $report->resolver->name }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-right">
                                @if ($report->status === 'open')
                                    <div class="flex flex-wrap justify-end gap-1.5">
                                        @foreach (['resolved' => 'Resolve', 'dismissed' => 'Dismiss'] as $to => $label)
                                            <form method="POST" action="{{ route('admin.reports.resolve', $report) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $to }}">
                                                <button type="submit" class="whitespace-nowrap rounded-lg px-2.5 py-1 text-xs font-semibold transition {{ $to === 'dismissed' ? 'border border-gray-200 text-gray-600 hover:bg-gray-50' : 'bg-brand text-white hover:opacity-90' }}">{{ $label }}</button>
                                            </form>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-sm text-gray-500">No reports here.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reports->hasPages())
            <div class="border-t border-gray-100 px-5 py-3.5">
                {{ $reports->links() }}
            </div>
        @endif
    </div>
</x-admin.layout>
