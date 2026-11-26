<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand">Platform Administration</p>
            <h1 class="text-2xl font-bold text-gray-900">Platform promo codes</h1>
            <p class="text-sm text-gray-500">Campaign codes that work in every store (vouchers.store_id NULL), like GCFY10. Stores run their own codes ({{ $storeCodes }} so far) from the Vendor Hub; seller promotions (% off listings) show as Flash Deals on the home page.</p>
            <div class="mt-3">@include('admin.partials.nav', ['active' => 'vouchers'])</div>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        <section class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm" x-data="{ ongoing: true }">
            <h2 class="text-base font-bold text-gray-900">New campaign code</h2>
            <form method="POST" action="{{ route('admin.vouchers.store') }}" class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-4">
                @csrf
                <label class="text-xs font-semibold text-gray-700">Code<input name="code" required maxlength="30" value="{{ old('code') }}" placeholder="e.g. ENROLL15" class="mt-1 w-full rounded-lg border-gray-300 text-sm uppercase"></label>
                <label class="text-xs font-semibold text-gray-700 sm:col-span-3">Title<input name="title" required maxlength="150" value="{{ old('title') }}" placeholder="Enrollment week: 15% off" class="mt-1 w-full rounded-lg border-gray-300 text-sm"></label>
                <label class="text-xs font-semibold text-gray-700">Type
                    <select name="type" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                        <option value="percentage">% off</option>
                        <option value="fixed">₱ off</option>
                    </select>
                </label>
                <label class="text-xs font-semibold text-gray-700">Value<input name="value" type="number" step="0.01" min="0.01" required value="{{ old('value', 10) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm"></label>
                <label class="text-xs font-semibold text-gray-700">Minimum purchase (₱)<input name="minPurchase" type="number" step="0.01" min="0" value="{{ old('minPurchase', 0) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm"></label>
                <label class="text-xs font-semibold text-gray-700">Usage limit<input name="usageLimit" type="number" min="1" value="{{ old('usageLimit') }}" placeholder="Unlimited" class="mt-1 w-full rounded-lg border-gray-300 text-sm"></label>
                <label class="text-xs font-semibold text-gray-700">Starts<input name="startDate" type="date" required value="{{ old('startDate', now()->toDateString()) }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm"></label>
                <label class="flex items-end gap-2 text-xs font-semibold text-gray-700"><input type="checkbox" name="ongoing" value="1" x-model="ongoing" class="rounded border-gray-300"> No end date</label>
                <label class="text-xs font-semibold text-gray-700" x-show="!ongoing" x-cloak>Ends<input name="endDate" type="date" value="{{ old('endDate') }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm"></label>
                <div class="flex items-end sm:col-start-4 sm:justify-end">
                    <button class="rounded-lg bg-brand px-4 py-2 text-xs font-semibold text-white hover:opacity-90">Create code</button>
                </div>
            </form>
        </section>

        <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr><th class="px-4 py-3">Code</th><th class="px-4 py-3">Discount</th><th class="px-4 py-3">Runs</th><th class="px-4 py-3">Used</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Action</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($vouchers as $voucher)
                        @php
                            $ended = $voucher->ends_at && $voucher->ends_at->isPast();
                            $uses = (int) ($totals[$voucher->voucher_id]->uses ?? 0);
                        @endphp
                        <tr>
                            <td class="px-4 py-3"><span class="font-mono font-bold text-gray-900">{{ $voucher->code }}</span><span class="block text-xs text-gray-500">{{ $voucher->title }}</span></td>
                            <td class="px-4 py-3 text-gray-700">{{ $voucher->discount_type === 'percent' ? rtrim(rtrim(number_format((float) $voucher->discount_value, 2), '0'), '.').'%' : '₱'.number_format((float) $voucher->discount_value, 2) }} off @if ((float) $voucher->min_purchase > 0)<span class="block text-xs text-gray-400">min ₱{{ number_format((float) $voucher->min_purchase, 2) }}</span>@endif</td>
                            <td class="px-4 py-3 text-gray-600">{{ $voucher->starts_at?->format('M j, Y') ?? 'Now' }} – {{ $voucher->ends_at?->format('M j, Y') ?? 'no end' }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $uses }}{{ $voucher->usage_limit ? ' / '.$voucher->usage_limit : '' }} <span class="block text-xs text-gray-400">₱{{ number_format((float) ($totals[$voucher->voucher_id]->granted ?? 0), 2) }} given</span></td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $ended ? 'bg-gray-100 text-gray-600' : 'bg-green-50 text-green-700' }}">{{ $ended ? 'Ended' : 'Active' }}</span></td>
                            <td class="px-4 py-3 text-right">
                                @unless ($ended)
                                    <form method="POST" action="{{ route('admin.vouchers.end', $voucher) }}" onsubmit="return confirm('End {{ $voucher->code }} now?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="rounded-lg border border-gray-200 px-3 py-1 text-xs font-semibold text-gray-600 hover:bg-gray-50">End now</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No platform codes yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-main-layout>
