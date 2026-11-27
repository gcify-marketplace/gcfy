{{-- Reviews and Ratings. Data from ReviewService (via ProductController@show):
     summary = average / count / 5-to-1 breakdown (computed from the reviews table),
     reviews = newest first, eligibility = can | own | reviewed | no-order (who may write one). --}}
@props([
    'summary' => ['average' => 0, 'count' => 0, 'breakdown' => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0]],
    'reviews' => [],
    'eligibility' => 'no-order',
    'productId' => null,
])
@php
    $reviewSummary = $summary;
    $breakdownTotal = array_sum($reviewSummary['breakdown']);
    $starPath = 'M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z';
@endphp

<div id="reviews" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8"
     x-data="{
         reviews: @js($reviews),
         showAll: false,
         freshId: null, // the list fade-in uses it; reviews come from the server, so none is new here
         rating: @js((int) old('rating', 0)),
         hoverRating: 0,
         comment: @js((string) old('comment', '')),
         error: @js($errors->first('rating')),
         thankYou: @js(session('review') === 'saved'),
         starPath: '{{ $starPath }}',
         checkRating(event) {
             // Quick check in the browser; the server validates again (1 to 5, required).
             if (!this.rating) { event.preventDefault(); this.error = 'Please choose a star rating first.'; }
         },
     }">

    <h2 class="text-lg font-bold text-gray-900 mb-6">Reviews and Ratings</h2>

    {{-- ===== Summary: average, stars, count and 5-to-1 breakdown ===== --}}
    <div class="flex flex-col md:flex-row md:items-center gap-6 pb-6 border-b border-gray-100">
        <div class="text-center md:text-left shrink-0 md:w-40">
            <div class="text-5xl font-black text-gray-900">{{ number_format($reviewSummary['average'], 1) }}</div>
            <div class="flex items-center justify-center md:justify-start gap-0.5 mt-2" aria-label="Average rating {{ $reviewSummary['average'] }} out of 5">
                @for ($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 {{ $i <= round($reviewSummary['average']) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $starPath }}"/></svg>
                @endfor
            </div>
            <p class="text-xs text-gray-500 mt-1">Based on {{ $reviewSummary['count'] }} {{ \Illuminate\Support\Str::plural('rating', $reviewSummary['count']) }}</p>
        </div>
        <div class="flex-1 space-y-1.5">
            @foreach ($reviewSummary['breakdown'] as $stars => $rowCount)
                @php $pct = $breakdownTotal > 0 ? round($rowCount / $breakdownTotal * 100) : 0; @endphp
                <div class="flex items-center gap-2 text-xs">
                    <span class="w-3 text-right font-semibold text-gray-600">{{ $stars }}</span>
                    <svg class="w-3 h-3 text-yellow-400 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $starPath }}"/></svg>
                    <div class="flex-1 h-2 rounded-full bg-gray-100 overflow-hidden" role="img" aria-label="{{ $stars }} star: {{ $rowCount }} reviews">
                        <div class="h-full rounded-full bg-brand transition-all duration-500 motion-reduce:transition-none" style="width: {{ $pct }}%"></div>
                    </div>
                    <span class="w-8 text-right text-gray-500">{{ $rowCount }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ===== Empty state ===== --}}
    <div x-show="reviews.length === 0" x-cloak class="py-8 text-center">
        <p class="text-sm font-semibold text-gray-700">No reviews yet. Be the first to review this product.</p>
    </div>

    {{-- ===== Review list (first 3, then show more) ===== --}}
    <ul class="divide-y divide-gray-50">
        <template x-for="review in (showAll ? reviews : reviews.slice(0, 3))" :key="review.id">
            <li class="flex gap-4 py-5 transition-all duration-300 motion-reduce:transition-none"
                :class="freshId === review.id ? 'opacity-0 -translate-y-1' : 'opacity-100 translate-y-0'">
                <div class="relative w-12 h-12 rounded-full bg-brand/10 text-brand flex items-center justify-center text-sm font-bold shrink-0 overflow-hidden" aria-hidden="true"><span x-text="review.initials"></span><template x-if="review.avatar"><img :src="review.avatar" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()"></template></div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <h4 class="font-bold text-gray-900 text-sm truncate" x-text="review.name"></h4>
                        <span class="text-xs text-gray-400 shrink-0" x-text="review.date"></span>
                    </div>
                    <div class="flex items-center gap-0.5 mb-2" :aria-label="'Rated ' + review.rating + ' out of 5'">
                        <template x-for="n in [1, 2, 3, 4, 5]" :key="n">
                            <svg class="w-4 h-4 transition-colors duration-200 motion-reduce:transition-none" :class="n <= review.rating ? 'text-yellow-400' : 'text-gray-300'" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path :d="starPath"/></svg>
                        </template>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed" x-text="review.comment" x-show="review.comment"></p>
                    <div x-show="review.reply" x-cloak class="mt-3 rounded-xl border border-gray-100 bg-gray-50 px-4 py-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Seller reply</p>
                        <p class="mt-1 text-sm text-gray-600" x-text="review.reply"></p>
                    </div>
                </div>
            </li>
        </template>
    </ul>

    <div class="mt-4 text-center" x-show="reviews.length > 3" x-cloak>
        <button type="button" @click="showAll = !showAll" :aria-expanded="showAll"
                class="inline-flex items-center min-h-[44px] px-6 rounded-xl border border-brand text-brand text-xs font-bold hover:bg-brand hover:text-white transition-all duration-200 motion-reduce:transition-none active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand">
            <span x-show="!showAll" x-text="'Show more reviews (' + (reviews.length - 3) + ' more)'"></span>
            <span x-show="showAll" x-cloak>Show fewer reviews</span>
        </button>
    </div>

    {{-- ROLE: verified buyer --}}
    @auth
        <p x-show="thankYou" x-cloak role="status" class="mt-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-bold text-green-800">Thanks for your review!</p>

        @if ($eligibility !== 'can')
            <div class="mt-6 bg-gray-50 border border-gray-100 rounded-2xl p-6 text-center">
                <p class="text-sm font-semibold text-gray-900">
                    @switch($eligibility)
                        @case('own') This is your own listing @break
                        @case('reviewed') You already reviewed this product @break
                        @default Reviews are for buyers
                    @endswitch
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    @switch($eligibility)
                        @case('own') Buyers can review it after their meet-up is completed. @break
                        @case('reviewed') Each completed order can be reviewed once. @break
                        @default You can review this product after you buy it and the meet-up is completed.
                    @endswitch
                </p>
            </div>
        @else
        {{-- Write a review: radios are real inputs (arrow keys work); rating required, comment optional. --}}
        <form method="POST" action="{{ route('products.reviews.store', $productId) }}" @submit="checkRating($event)" class="mt-8 bg-gray-50 border border-gray-100 rounded-2xl p-5">
            @csrf
            <h3 class="text-sm font-bold text-gray-900 mb-3">Write a review</h3>
            <fieldset>
                <legend class="text-xs font-semibold text-gray-700 mb-2">Your rating *</legend>
                <div class="flex items-center gap-1" @mouseleave="hoverRating = 0" role="radiogroup" aria-label="Your rating, 1 to 5 stars">
                    @foreach ([1, 2, 3, 4, 5] as $n)
                        <label class="cursor-pointer rounded p-1 transition-colors duration-200 motion-reduce:transition-none has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-brand">
                            <input type="radio" name="rating" value="{{ $n }}" class="sr-only"
                                   x-model.number="rating" @mouseenter="hoverRating = {{ $n }}">
                            <svg class="w-8 h-8 transition-colors duration-200 motion-reduce:transition-none"
                                 :class="(hoverRating || rating) >= {{ $n }} ? 'text-yellow-400' : 'text-gray-300'"
                                 fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="{{ $starPath }}"/></svg>
                            <span class="sr-only">{{ $n }} star{{ $n > 1 ? 's' : '' }}</span>
                        </label>
                    @endforeach
                    <span class="ml-2 text-xs font-medium text-gray-600" x-text="rating ? rating + ' out of 5' : 'Tap a star to rate'"></span>
                </div>
                <p x-show="error" x-cloak role="alert" class="mt-2 text-xs font-semibold text-red-500" x-text="error"></p>
            </fieldset>

            <div class="mt-4">
                <label for="review-comment" class="text-xs font-semibold text-gray-700">Your comment (optional)</label>
                <textarea id="review-comment" name="comment" rows="3" maxlength="500" x-model="comment"
                          class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-brand focus:ring-brand"
                          placeholder="Share your experience with this product"></textarea>
                <div class="mt-1 text-right text-[10px] text-gray-400"><span x-text="comment.length"></span> / 500</div>
            </div>

            @error('comment')<p role="alert" class="mt-2 text-xs font-semibold text-red-500">{{ $message }}</p>@enderror

            <div class="mt-4 flex justify-end">
                <button type="submit"
                        class="inline-flex items-center justify-center min-h-[44px] px-6 rounded-xl bg-brand text-white text-sm font-bold shadow-sm btn-lift hover:bg-brand/90 hover:shadow-md active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">Submit review</button>
            </div>
        </form>
        @endif
    @endauth

    {{-- ROLE: guest --}}
    @guest
        <div class="mt-6 bg-gray-50 border border-gray-100 rounded-2xl p-6 text-center">
            <p class="text-sm font-semibold text-gray-900">Log in to write a review</p>
            <p class="text-xs text-gray-500 mt-1">Share your experience to help other Gordon College students.</p>
            <a href="{{ route('login') }}?redirect={{ urlencode(request()->getRequestUri().'#reviews') }}" class="mt-4 inline-flex items-center min-h-[44px] px-6 rounded-xl bg-brand text-white text-xs font-bold hover:bg-brand/90 active:scale-95 transition-all duration-200 motion-reduce:transition-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">Log in</a>
        </div>
    @endguest
</div>

