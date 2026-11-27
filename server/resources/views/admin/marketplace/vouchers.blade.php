<x-admin.layout
    active="vouchers"
    title="Platform promo codes"
    :subtitle="'Campaign codes that work in every store (vouchers.store_id NULL), like GCFY10. Stores run their own codes ('.$storeCodes.' so far) from the Vendor Hub; seller promotions (% off listings) show as Flash Deals on the home page.'"
>
    <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm" x-data="{ ongoing: true }">
        <h2 class="text-base font-bold text-gray-900">New campaign code</h2>
        <form method="POST" action="{{ route('admin.vouchers.store') }}" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-4">
            @csrf
            <label class="text-xs font-semibold text-gray-700">Code
                <input name="code" required maxlength="30" value="{{ old('code') }}" placeholder="e.g. ENROLL15" class="mt-1 w-full rounded-lg border-gray-300 text-sm uppercase shadow-sm focus:border-brand focus:ring-brand">
            </label>
            <label class="text-xs font-semibold text-gray-700 sm:col-span-3">Title
                <input name="title" required maxlength="150" value="{{ old('title') }}" placeholder="Enrollment week: 15% off" class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
            </label>
            <label class="text-xs font-semibold text-gray-700">Type
                <select name="type" class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
                    <option value="percentage">% off</option>
                    <option value="fixed">₱ off</option>
                </select>
            </label>
            <label class="text-xs font-semibold text-gray-700">Value
                <input name="value" type="number" step="0.01" min="0.01" required value="{{ old('value', 10) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
            </label>
            <label class="text-xs font-semibold text-gray-700">Minimum purchase (₱)
                <input name="minPurchase" type="number" step="0.01" min="0" value="{{ old('minPurchase', 0) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
            </label>
            <label class="text-xs font-semibold text-gray-700">Usage limit
                <input name="usageLimit" type="number" min="1" value="{{ old('usageLimit') }}" placeholder="Unlimited" class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
            </label>
            <label class="text-xs font-semibold text-gray-700">Starts
                <input name="startDate" type="date" required value="{{ old('startDate', now()->toDateString()) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
            </label>
            <label class="flex items-end gap-2 pb-2 text-xs font-semibold text-gray-700">
                <input type="checkbox" name="ongoing" value="1" x-model="ongoing" class="rounded border-gray-300 text-brand focus:ring-brand"> No end date
            </label>
            <label class="text-xs font-semibold text-gray-700" x-show="!ongoing" x-cloak>Ends
                <input name="endDate" type="date" value="{{ old('endDate') }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand focus:ring-brand">
            </label>
            <div class="flex items-end sm:col-start-4 sm:justify-end">
                <button class="rounded-lg bg-brand px-4 py-2 text-xs font-semibold text-white transition hover:opacity-90">Create code</button>
            </div>
        </form>
    </section>

    @php $voucherCount = count($vouchers); @endphp
    <div
        class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"
        x-data="{
            page: 1,
            perPage: 10,
            total: {{ $voucherCount }},
            get totalPages() { return Math.max(1, Math.ceil(this.total / this.perPage)); },
            get start() { return (this.page - 1) * this.perPage; },
            get end() { return Math.min(this.page * this.perPage, this.total); },
        }"
    >
        <div class="overflow-x-auto lg:overflow-x-visible">
            <table class="w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-3 py-3">Code</th>
                        <th class="px-3 py-3">Discount</th>
                        <th class="px-3 py-3">Runs</th>
                        <th class="px-3 py-3">Used</th>
                        <th class="whitespace-nowrap px-3 py-3">Status</th>
                        <th class="whitespace-nowrap px-3 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($vouchers as $voucher)
                        @php
                            $ended = $voucher->ends_at && $voucher->ends_at->isPast();
                            $uses = (int) ($totals[$voucher->voucher_id]->uses ?? 0);
                        @endphp
                        <tr
                            x-show="{{ $loop->index }} >= start && {{ $loop->index }} < end"
                            @if ($loop->index >= 10) x-cloak @endif
                            class="align-top transition-colors hover:bg-gray-50/60"
                        >
                            <td class="break-words px-3 py-3">
                                <span class="font-mono font-bold text-gray-900">{{ $voucher->code }}</span>
                                <span class="block text-xs text-gray-500">{{ $voucher->title }}</span>
                            </td>
                            <td class="break-words px-3 py-3 text-gray-700">
                                {{ $voucher->discount_type === 'percent' ? rtrim(rtrim(number_format((float) $voucher->discount_value, 2), '0'), '.').'%' : '₱'.number_format((float) $voucher->discount_value, 2) }} off
                                @if ((float) $voucher->min_purchase > 0)
                                    <span class="block text-xs text-gray-400">min ₱{{ number_format((float) $voucher->min_purchase, 2) }}</span>
                                @endif
                            </td>
                            <td class="break-words px-3 py-3 text-gray-600">{{ $voucher->starts_at?->format('M j, Y') ?? 'Now' }} – {{ $voucher->ends_at?->format('M j, Y') ?? 'no end' }}</td>
                            <td class="break-words px-3 py-3 text-gray-700">
                                {{ $uses }}{{ $voucher->usage_limit ? ' / '.$voucher->usage_limit : '' }}
                                <span class="block text-xs text-gray-400">₱{{ number_format((float) ($totals[$voucher->voucher_id]->granted ?? 0), 2) }} given</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $ended ? 'bg-gray-100 text-gray-600' : 'bg-green-50 text-green-700' }}">{{ $ended ? 'Ended' : 'Active' }}</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3 text-right">
                                @unless ($ended)
                                    <form method="POST" action="{{ route('admin.vouchers.end', $voucher) }}" onsubmit="return confirm('End {{ $voucher->code }} now?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="rounded-lg border border-gray-200 px-2.5 py-1 text-xs font-semibold text-gray-600 transition hover:bg-gray-50">End now</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-gray-500">No platform codes yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($voucherCount > 10)
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 bg-gray-50/50 px-4 py-3 text-xs text-gray-500">
                <span>
                    Showing <span class="font-semibold text-gray-700" x-text="start + 1">1</span>–<span class="font-semibold text-gray-700" x-text="end">{{ min(10, $voucherCount) }}</span> of <span class="font-semibold text-gray-700">{{ $voucherCount }}</span>
                </span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="if (page > 1) page--" :disabled="page <= 1" class="rounded-lg border border-gray-200 bg-white px-2.5 py-1 font-semibold text-gray-700 transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-40">Prev</button>
                    <span class="font-medium text-gray-600">Page <span class="font-semibold text-gray-900" x-text="page">1</span> / <span x-text="totalPages">{{ (int) ceil($voucherCount / 10) }}</span></span>
                    <button type="button" @click="if (page < totalPages) page++" :disabled="page >= totalPages" class="rounded-lg border border-brand bg-brand px-2.5 py-1 font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-40">Next</button>
                </div>
            </div>
        @endif
    </div>
</x-admin.layout>
