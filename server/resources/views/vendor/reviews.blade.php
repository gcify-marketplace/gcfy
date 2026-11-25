{{-- DUMMY DATA: remove when the controller passes $reviews and $summary. --}}
@php
    $summary = [
        'average' => 4.8,
        'total' => 184,
    ];

    $reviews = [
        [
            'id' => 1,
            'name' => 'Jessica Taylor',
            'initials' => 'JT',
            'tone' => 'bg-rose-50 text-rose-700',
            'rating' => 5,
            'item' => 'Ceramic Mug',
            'date' => 'Oct 22, 2026',
            'comment' => 'The mug is beautifully made and the glaze looks even better in person. Packaging was secure and it arrived earlier than expected.',
            'reply' => 'Thank you, Jessica! So glad you love the mug. Enjoy every sip!',
            'draft' => '',
        ],
        [
            'id' => 2,
            'name' => 'Robert Fox',
            'initials' => 'RF',
            'tone' => 'bg-blue-50 text-blue-700',
            'rating' => 4,
            'item' => 'Cotton T-Shirt',
            'date' => 'Oct 20, 2026',
            'comment' => 'Good quality cotton and the fit is true to size. Shipping took a little longer than I hoped, but worth the wait.',
            'reply' => null,
            'draft' => '',
        ],
        [
            'id' => 3,
            'name' => 'Aisha Rahman',
            'initials' => 'AR',
            'tone' => 'bg-amber-50 text-amber-700',
            'rating' => 2,
            'item' => 'Scented Soy Candle',
            'date' => 'Oct 18, 2026',
            'comment' => 'The candle arrived with a cracked lid and the scent was much lighter than I expected. I hope the packaging can be improved.',
            'reply' => null,
            'draft' => '',
        ],
        [
            'id' => 4,
            'name' => 'Marco Silva',
            'initials' => 'MS',
            'tone' => 'bg-emerald-50 text-emerald-700',
            'rating' => 5,
            'item' => 'Canvas Tote Bag',
            'date' => 'Oct 15, 2026',
            'comment' => 'Sturdy, roomy, and the print is crisp. I use it every day for class and it still looks brand new.',
            'reply' => null,
            'draft' => '',
        ],
    ];
@endphp

<x-layouts.vendor :title="'Reviews'">
    <div
        x-data="{
            reviews: @js($reviews),
            rating: 'all',
            openId: null,

            get visibleReviews() {
                if (this.rating === 'all') return this.reviews;
                return this.reviews.filter((review) => String(review.rating) === String(this.rating));
            },
            starCount(value) {
                return Math.max(0, Math.min(5, Number(value) || 0));
            },
            startReply(review) {
                this.openId = this.openId === review.id ? null : review.id;
                if (this.openId === review.id) {
                    review.draft = review.reply || '';
                    this.$nextTick(() => {
                        const input = this.$root.querySelector('#review-reply-' + review.id);
                        if (input) input.focus();
                    });
                }
            },
            cancelReply(review) {
                review.draft = review.reply || '';
                if (this.openId === review.id) this.openId = null;
            },
            sendReply(review) {
                const text = String(review.draft || '').trim();
                if (! text) return;
                const editing = !! review.reply;
                review.reply = text;
                review.draft = text;
                this.openId = null;
                this.$dispatch('toast', { message: editing ? 'Reply updated.' : 'Reply sent.' });
            }
        }"
        class="space-y-6"
    >
        <x-seller.page-header
            title="Customer Reviews"
            subtitle="Monitor feedback and engage with customers."
        />

        {{-- Summary: stacks on mobile so long values and the filter never overlap. --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-500">Average Store Rating</p>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <span class="text-3xl font-black tracking-tight text-gray-900">{{ number_format($summary['average'], 1) }}</span>
                    <x-ui.star-rating :value="$summary['average']" size="md" />
                </div>
                <p class="mt-1 text-xs font-medium text-gray-500">Across all storefront feedback</p>
            </div>

            <x-seller.stat-card label="Total Reviews" :value="$summary['total']" unit="Feedback Entries" />

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <label for="rating-filter" class="text-xs font-bold uppercase tracking-wider text-gray-500">Filter Ratings</label>
                <select
                    id="rating-filter"
                    x-model="rating"
                    class="mt-2 h-11 w-full rounded-xl border border-gray-300 bg-white px-4 text-sm font-semibold text-gray-900 outline-none transition focus:border-brand focus:ring-brand"
                >
                    <option value="all">All Ratings</option>
                    <option value="5">5★</option>
                    <option value="4">4★</option>
                    <option value="3">3★</option>
                    <option value="2">2★</option>
                    <option value="1">1★</option>
                </select>
                <p class="mt-1 text-xs text-gray-500">Show reviews by star rating.</p>
            </div>
        </div>

        <section class="space-y-4" aria-label="Customer reviews">
            <template x-for="review in visibleReviews" :key="review.id">
                <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-xs font-black" :class="review.tone" x-text="review.initials" aria-hidden="true"></span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-gray-900" x-text="review.name"></p>
                                <span class="mt-1 inline-flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-0.5" :aria-label="'Rated ' + review.rating + ' out of 5'">
                                        <template x-for="star in 5" :key="star">
                                            <svg class="h-3.5 w-3.5" :class="star <= starCount(review.rating) ? 'text-yellow-400' : 'text-gray-300'" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/></svg>
                                        </template>
                                    </span>
                                    <span class="text-xs font-semibold text-gray-500" x-text="review.rating + '.0'"></span>
                                </span>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="startReply(review)"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold text-gray-700 transition hover:border-brand hover:text-brand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                            <span x-text="review.reply ? 'Edit reply' : 'Reply to Review'"></span>
                        </button>
                    </div>

                    <p class="mt-3 text-xs font-medium text-gray-500">
                        Reviewed: <span class="font-semibold text-gray-700" x-text="review.item"></span> <span aria-hidden="true">•</span> <span x-text="review.date"></span>
                    </p>
                    <p class="mt-2 text-sm leading-relaxed text-gray-700" x-text="review.comment"></p>

                    <div x-show="review.reply && openId !== review.id" x-cloak class="mt-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Your reply</p>
                        <p class="mt-1 text-sm leading-relaxed text-gray-600" x-text="review.reply"></p>
                    </div>

                    <div x-show="openId === review.id" x-cloak class="mt-3 rounded-xl border border-gray-200 bg-gray-50/60 p-3">
                        <label class="sr-only" :for="'review-reply-' + review.id">Reply to review</label>
                        <textarea
                            :id="'review-reply-' + review.id"
                            rows="3"
                            x-model="review.draft"
                            :placeholder="'Reply to ' + review.name + '...'"
                            class="w-full resize-none rounded-xl border border-gray-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-brand focus:ring-brand"
                        ></textarea>
                        <div class="mt-2 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                            <button type="button" @click="cancelReply(review)" class="inline-flex items-center justify-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2">Cancel</button>
                            <button type="button" @click="sendReply(review)" :disabled="! review.draft.trim()" class="inline-flex items-center justify-center rounded-md bg-brand px-4 py-2 text-sm font-medium text-white transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">Send</button>
                        </div>
                    </div>
                </article>
            </template>

            <div x-show="visibleReviews.length === 0" x-cloak>
                <x-ui.empty-state title="No reviews match this filter" message="Try a different star rating or view all reviews." icon="search" />
                <div class="mt-4 text-center">
                    <button type="button" @click="rating = 'all'" class="inline-flex items-center justify-center rounded-xl border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">View all reviews</button>
                </div>
            </div>
        </section>
    </div>
</x-layouts.vendor>
