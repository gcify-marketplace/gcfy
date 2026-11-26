<x-seller-layout>
    <x-slot name="title">Reviews</x-slot>

    {{-- $reviews, $averageRating, $totalReviews come from Seller\HubController (App\Support\SellerHub::reviews). --}}

    <div
        x-data="{
            query: '',
            rating: 'all',
            rows: @js($reviews),
            get visibleCount() { return this.rows.filter((row) => this.matches(row)).length; },
            matches(row) {
                const needle = this.query.trim().toLowerCase();
                if (needle && !String(row.reviewer).toLowerCase().includes(needle) && !String(row.comment).toLowerCase().includes(needle) && !String(row.product).toLowerCase().includes(needle)) return false;
                if (this.rating !== 'all' && Number(row.rating) !== Number(this.rating)) return false;
                return true;
            }
        }"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Customer Reviews"
            subtitle="See what buyers are saying about your products."
        />

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
            <x-seller.stat-card label="Average Rating" :value="number_format($averageRating, 1)" unit="/ 5.0" />
            <x-seller.stat-card label="Total Reviews" :value="$totalReviews" />
        </div>

        <x-seller.filter-bar>
            <x-seller.search-input model="query" placeholder="Search reviews..." aria-label="Search reviews" />
            <x-seller.select model="rating" aria-label="Filter by star rating">
                <option value="all">All Ratings</option>
                <option value="5">5 stars</option>
                <option value="4">4 stars</option>
                <option value="3">3 stars</option>
                <option value="2">2 stars</option>
                <option value="1">1 star</option>
            </x-seller.select>
        </x-seller.filter-bar>

        <x-seller.data-table>
            <thead class="border-b border-gray-100 bg-brand/5 text-gray-500">
                <tr>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Reviewer Name</th>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Star Rating</th>
                    <th scope="col" class="px-6 py-4 text-[11px] font-black uppercase tracking-wider">Comment</th>
                    <th scope="col" class="px-6 py-4 text-right text-[11px] font-black uppercase tracking-wider">Review Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($reviews as $review)
                    <tr x-show="matches(rows[{{ $loop->index }}])" class="transition hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-xs font-black {{ $review['tone'] }}">{{ $review['initials'] }}</span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-bold text-gray-900">{{ $review['reviewer'] }}</span>
                                    <span class="block text-xs text-gray-500">{{ $review['date'] }}</span>
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4"><x-ui.star-rating :value="$review['rating']" /></td>
                        <td class="px-6 py-4">
                            <p class="max-w-md text-sm text-gray-600">{{ $review['comment'] }}</p>
                            <p class="mt-1 text-xs text-gray-400">{{ $review['product'] }}</p>
                            @if ($review['reply'])
                                <p class="mt-2 max-w-md rounded-lg bg-gray-50 px-3 py-2 text-xs text-gray-600"><span class="font-bold text-gray-500">Your reply:</span> {{ $review['reply'] }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button
                                type="button"
                                @click="$dispatch('open-review-reply', { id: {{ $review['id'] }}, reviewer: @js($review['reviewer']), reply: @js((string) $review['reply']) })"
                                class="rounded-full bg-brand px-4 py-1.5 text-xs font-bold text-white transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                            >
                                {{ $review['reply'] ? 'Edit reply' : 'Reply' }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10">
                            <x-ui.empty-state title="No reviews yet" message="Reviews will appear here after buyers receive their orders." icon="inbox" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <x-slot name="footer">
                <x-seller.pagination :summary="'Showing '.count($reviews).' '.\Illuminate\Support\Str::plural('review', count($reviews))" :pages="[1]" :current="1" />
            </x-slot>
        </x-seller.data-table>

        <div x-show="visibleCount === 0" x-cloak class="text-center">
            <x-ui.empty-state title="No reviews found" message="Try a different search or star rating." icon="search" />
            <button type="button" @click="query = ''; rating = 'all'" class="mt-4 inline-flex items-center justify-center rounded-xl border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">Clear filters</button>
        </div>

        {{-- Reply modal. --}}
        <div
            x-data="{
                isOpen: false,
                reviewer: '',
                reviewId: null,
                message: '',
                open(event) {
                    this.reviewer = event && event.detail ? (event.detail.reviewer || '') : '';
                    this.reviewId = event && event.detail ? event.detail.id : null;
                    this.message = event && event.detail ? (event.detail.reply || '') : '';
                    this.isOpen = true;
                    document.body.style.overflow = 'hidden';
                    this.$nextTick(() => this.$root.querySelector('[data-modal-panel]')?.focus());
                },
                requestClose() {
                    this.isOpen = false;
                    document.body.style.overflow = '';
                },
                send() {
                    // POST /reviews/{id}/reply (ReviewController@reply checks that it is your store's review)
                    const form = this.$root.querySelector('[data-reply-form]');
                    form.action = @js(url('/reviews')) + '/' + this.reviewId + '/reply';
                    form.querySelector('[name=reply]').value = this.message;
                    form.submit();
                },
                trapFocus(e) {
                    if (!this.isOpen) return;
                    const scope = this.$root.querySelector('[data-modal-panel]');
                    if (!scope) return;
                    const nodes = Array.from(scope.querySelectorAll('a[href],button:not([disabled]),input:not([disabled]),select:not([disabled]),textarea:not([disabled]),[tabindex]:not([tabindex=\'-1\'])')).filter((n) => n.offsetParent !== null);
                    if (!nodes.length) return;
                    const first = nodes[0];
                    const last = nodes[nodes.length - 1];
                    if (e.shiftKey && (document.activeElement === first || document.activeElement === scope)) {
                        e.preventDefault();
                        last.focus();
                    } else if (!e.shiftKey && document.activeElement === last) {
                        e.preventDefault();
                        first.focus();
                    }
                }
            }"
            x-on:open-review-reply.window="open($event)"
            x-init="@if (session('status')) $nextTick(() => $dispatch('toast', { message: @js(session('status')) })) @endif"
            class="contents"
        >
            <form method="POST" data-reply-form class="hidden">@csrf<input type="hidden" name="reply"></form>
            <x-ui.modal max-width="max-w-xl" :sheet="false" labelledby="review-reply-title">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h2 id="review-reply-title" class="text-lg font-bold text-gray-900">Reply to <span x-text="reviewer || 'buyer'"></span></h2>
                    <button type="button" @click="requestClose()" aria-label="Close reply form" class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-6">
                    <label for="review-reply-message" class="mb-1 block text-sm font-bold text-gray-900">Your reply</label>
                    <textarea id="review-reply-message" rows="4" x-model="message" placeholder="Thank the buyer or answer their concern." class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-brand focus:ring-brand"></textarea>
                </div>
                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:justify-end">
                    <x-ui.button variant="outline" class="w-full sm:w-auto" @click="requestClose()">Cancel</x-ui.button>
                    <button type="button" @click="send()" :disabled="!message.trim()" class="inline-flex w-full items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto">Send reply</button>
                </div>
            </x-ui.modal>
        </div>
    </div>
</x-seller-layout>
