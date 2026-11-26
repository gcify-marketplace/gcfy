{{-- Vendor profile (public store page). Role-aware actions. $viewerRole: guest|buyer|seller|vendor|admin|developer. $isOwner: real vendor accounts derive it from their account->storefront map; the developer preview (?as=vendor) gets the owner view of vendor 1 (demo-only). --}}
<x-main-layout>
    @if (session("error"))
        <div class="max-w-7xl mx-auto px-4 pt-4"><div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">{{ session("error") }}</div></div>
    @endif
    <div class="max-w-7xl mx-auto px-4 py-8"
         x-data="{ loginPrompt: false, modal: '', lightbox: false, showcaseIndex: 0, notice: '' }">

        {{-- ROLE: guest sees the login prompt on every gated action. --}}
        <div x-show="loginPrompt" x-cloak role="alert"
             class="mb-4 flex items-center justify-between gap-3 rounded-2xl border border-brand/20 bg-brand/5 px-4 py-3 text-sm text-gray-700">
            <span><strong class="text-brand">Log in / verify your GC account</strong> to continue.</span>
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}?redirect={{ urlencode(request()->fullUrl()) }}" class="rounded-lg bg-brand px-3 py-2 text-xs font-bold text-white hover:bg-brand/90">Log in</a>
                <button type="button" @click="loginPrompt = false" aria-label="Dismiss" class="p-1 text-gray-400 hover:text-gray-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Demo notice for role actions that have no backend yet. --}}
        <div x-show="notice" x-cloak role="status" class="mb-4 rounded-2xl border border-brand/20 bg-brand/5 px-4 py-3 text-sm font-medium text-gray-700">
            <span x-text="notice"></span>
        </div>

        {{-- ============ Vendor header / banner (same shape as profile/show: image bar + solid white info bar) ============ --}}
        <div class="relative mb-12 group">
            {{-- Banner: image only, fixed height, rounded top corners, nothing overlaid --}}
            <div class="relative h-40 w-full rounded-t-3xl overflow-hidden bg-gray-200">
                <img src="{{ asset($vendor['banner_image']) }}" class="w-full h-full object-cover" alt="{{ $vendor['name'] }} banner">
            </div>

            {{-- White info bar: logo inside, name + chip + rating, action buttons right-aligned --}}
            <div class="bg-white rounded-b-3xl shadow-sm border border-gray-200 border-t-0 p-6 flex flex-col md:flex-row md:items-center gap-6">
                <div class="shrink-0">
                    <div class="h-28 w-28 md:h-32 md:w-32 rounded-2xl overflow-hidden bg-white p-1 shadow-md border border-gray-100">
                        <img src="{{ asset($vendor['logo']) }}" class="h-full w-full rounded-xl object-contain bg-white" alt="{{ $vendor['name'] }} logo">
                    </div>
                </div>

                <div class="flex-1 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight truncate">{{ $vendor['name'] }}</h1>
                    <div class="flex flex-wrap items-center gap-3 mt-2">
                        <span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-700 rounded-full">{{ $vendor['category'] }}</span>
                        <span class="flex items-center text-yellow-400 text-sm" aria-label="Rated {{ $vendor['rating'] }} out of 5">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/></svg>
                            <span class="ml-1 font-semibold text-gray-700">{{ number_format($vendor['rating'], 1) }} Ratings</span>
                        </span>
                    </div>
                </div>

                {{-- Header actions (wrap below the name row on mobile) --}}
                <div class="flex flex-wrap gap-2 md:justify-end md:ml-auto">
                    @if ($isOwner)
                        {{-- ROLE: store owner only --}}
                        <a href="{{ route('vendor.dashboard') }}" class="flex items-center gap-2 px-4 min-h-[44px] bg-brand text-white text-sm font-semibold rounded-lg hover:bg-brand/90 transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                            Open dashboard
                        </a>
                    @elseif ($viewerRole === 'admin')
                        {{-- ROLE: admin sees Report + Suspend --}}
                        <button type="button" @click="modal = 'report'" class="flex items-center px-4 min-h-[44px] bg-red-500 text-white text-sm font-semibold rounded-lg hover:bg-red-600 transition shadow-sm">Report Seller</button>
                        <button type="button" @click="notice = 'Suspend Vendor — demo only. Moderation tools are placeholders.'" class="flex items-center px-4 min-h-[44px] bg-gray-900 text-white text-sm font-semibold rounded-lg hover:bg-gray-800 transition shadow-sm">Suspend Vendor</button>
                    @else
                        {{-- ROLE: guest / buyer / seller / vendor(other) / developer --}}
                        <button type="button"
                            @click="{{ $viewerRole === 'guest' ? 'loginPrompt = true' : 'window.dispatchEvent(new CustomEvent(\'open-chat\', { detail: { store: ' . (int) $vendor['id'] . ' } }))' }}"
                            class="flex items-center px-4 min-h-[44px] bg-brand text-white text-sm font-semibold rounded-lg hover:bg-brand/90 transition shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Message Seller
                        </button>
                        <button type="button"
                            @click="{{ $viewerRole === 'guest' ? 'loginPrompt = true' : 'modal = \'report\'' }}"
                            class="flex items-center px-4 min-h-[44px] bg-red-500 text-white text-sm font-semibold rounded-lg hover:bg-red-600 transition shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 21V4m0 1h12l-2 4 2 4H4"/></svg>
                            Report Seller
                        </button>
                        <button type="button"
                            @click="{{ $viewerRole === 'guest' ? 'loginPrompt = true' : 'modal = \'rate\'' }}"
                            class="flex items-center px-4 min-h-[44px] bg-brand/80 text-white text-sm font-semibold rounded-lg hover:bg-brand transition shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11v8m10-10v10M3 14a2 2 0 002 2h8a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4zM13 8l2.5-6a1.5 1.5 0 012 1.5v6"/></svg>
                            Rate Seller
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- ============ Main info row ============ --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">

            {{-- 3A. LEFT CARD: Vendor Information --}}
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Vendor Information</h3>
                    {{-- Verified badge stays visible for everyone. --}}
                    <span class="px-3 py-1 text-[11px] font-bold bg-brand/10 text-brand rounded-full uppercase tracking-wider">Verified Seller</span>
                </div>

                <div class="p-6 space-y-8">
                    <div>
                        <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Vendor Description</h4>
                        <p class="text-gray-700 leading-relaxed">{{ $vendor['description'] }}</p>
                    </div>

                    <div>
                        <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Meet Up Location</h4>
                        {{-- Google-embed "Open in Maps" control: masked locally (the embed offers no opt-out without an API key). --}}
                        <div class="relative rounded-xl overflow-hidden border border-gray-100 h-64 mb-3 bg-gray-100">
                            <iframe src="https://www.google.com/maps?q={{ urlencode($vendor['meetup_location']) }}&amp;output=embed"
                                    title="Meet-up location map"
                                    class="w-full h-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            <div aria-hidden="true" class="absolute bottom-0 right-0 h-7 w-36 rounded-tl-xl border-t border-l border-gray-200 bg-white"></div>
                        </div>
                        <div class="bg-brand/5 border border-brand/10 p-4 rounded-xl">
                            <p class="font-bold text-gray-900">{{ $vendor['meetup_location'] }}</p>
                            <p class="text-sm text-gray-600">{{ $vendor['meetup_address'] }}</p>
                            <p class="text-xs text-gray-500 mt-1 italic">Verified physical meet up location for stock inspection &amp; pickup.</p>
                            <a href="{{ $vendor['map_url'] }}" target="_blank" rel="noopener" class="inline-flex items-center mt-3 text-sm font-semibold text-brand hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand rounded">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"/></svg>
                                View Maps
                            </a>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Vendor Image/s &amp; Facility Showcase</h4>
                        <div class="grid grid-cols-3 gap-3">
                            @foreach ($vendor['showcase_images'] as $index => $image)
                                <button type="button" @click="lightbox = true; showcaseIndex = {{ $index }}"
                                        class="aspect-square rounded-lg overflow-hidden border border-gray-100 hover:opacity-90 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                                        aria-label="View image {{ $index + 1 }} enlarged">
                                    <img src="{{ asset($image) }}" class="w-full h-full object-cover" alt="Vendor showcase image {{ $index + 1 }}" loading="lazy" decoding="async">
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3B. RIGHT CARD: Seller Information --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden self-start">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Seller Information</h3>
                </div>

                <div class="p-6 space-y-5">
                    @if (count($vendor['contacts']) > 1)
                        {{-- Secondary contact alert only when a secondary seller exists. --}}
                        <div class="flex items-start gap-2 p-3 bg-amber-50 border border-amber-100 rounded-xl text-xs text-amber-800">
                            <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 10-2 0 1 1 0 002 0zm-1-8a1 1 0 00-1 1v3a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            <p><strong>Secondary Contact Protocol:</strong> Potential 2nd seller to call if the main contact cannot be reached.</p>
                        </div>
                    @endif

                    @foreach ($vendor['contacts'] as $contact)
                        {{-- ROLE: guest --}}
                        <div class="relative p-4 bg-gray-50 rounded-xl border border-gray-100">
                            <span class="absolute top-2 right-2 px-2 py-1 text-[10px] font-bold bg-gray-200 text-gray-600 rounded uppercase tracking-wider">{{ $contact['role'] }}</span>
                            <p class="font-bold text-gray-900">{{ $contact['name'] }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $contact['location'] }}</p>
                            @if ($viewerRole === 'guest')
                                <a href="{{ route('login') }}?redirect={{ urlencode(request()->fullUrl()) }}" class="mt-2 inline-block text-xs font-semibold text-brand hover:underline">Log in to view contact details</a>
                            @else
                                <p class="text-xs text-gray-700 mt-2">{{ $contact['phone'] }}</p>
                                @if (! empty($contact['email']))
                                    <p class="text-xs text-gray-600">{{ $contact['email'] }}</p>
                                @endif
                            @endif
                            @if ($isOwner)
                                {{-- Contacts are edited in Vendor Hub > Store Settings (store_contacts). --}}
                                <a href="{{ route('vendor.store-settings') }}" class="mt-3 inline-flex items-center justify-center w-full py-2 bg-white border border-brand text-brand text-xs font-bold rounded-lg hover:bg-brand hover:text-white transition">Edit Contact</a>
                            @elseif ($viewerRole === 'guest')
                                <button type="button" @click="loginPrompt = true" class="mt-3 w-full py-2 bg-brand text-white text-xs font-semibold rounded-lg hover:bg-brand/90 transition">Message Seller</button>
                            @else
                                <button type="button" @click="window.dispatchEvent(new CustomEvent('open-chat', { detail: { store: {{ (int) $vendor['id'] }} } }))" class="mt-3 w-full py-2 bg-brand text-white text-xs font-semibold rounded-lg hover:bg-brand/90 transition">Message Seller</button>
                            @endif
                        </div>
                    @endforeach

                    {{-- TODO(manual): the empty bar below the contact cards is intentionally left out — its purpose is undecided. --}}
                </div>
            </div>
        </div>

        {{-- ============ Product section ============ --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-12">
            <div class="px-6 py-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Product Section</h3>
                    <p class="text-sm text-gray-500">Explore active inventory and perform direct actions.</p>
                </div>
                {{-- /products?vendor={store_id} lists only this vendor's products (ProductController@index). --}}
                <a href="{{ route('products.index', ['vendor' => $vendor['id'] ?? request()->route('id')]) }}" class="px-4 min-h-[44px] inline-flex items-center text-brand border border-brand text-xs font-bold rounded-lg hover:bg-brand hover:text-white transition">VIEW VENDOR OTHER PRODUCTS</a>
            </div>

            <div class="p-6">
                @if (empty($vendor['products']))
                    <x-ui.empty-state title="No products yet" message="This vendor hasn't listed anything yet." />
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($vendor['products'] as $product)
                            <div class="flex flex-col">
                                <x-products.product-card :product="$product" />
                                {{-- Sold chip + actions per card; seller info is inside the card. --}}
                                <div class="flex items-center justify-between gap-2 mt-2 px-1">
                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-1 bg-gray-100 text-gray-600 rounded">{{ $product['sold'] }} Sold</span>
                                    @if ($isOwner)
                                        {{-- ROLE: vendor on own page --}}
                                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-gray-400">Your listing</span>
                                    @else
                                        <div class="flex gap-2">
                                            <button type="button"
                                                @click="{{ $viewerRole === 'guest' ? 'loginPrompt = true' : 'window.gcfyCart.add('.(int) $product['id'].').then((r) => $dispatch(\'cart-added\', { id: r.item.id, item: r.item })).catch((e) => alert(e.message))' }}"
                                                class="inline-flex items-center min-h-[44px] px-3 text-xs font-bold text-brand border border-brand rounded-lg hover:bg-brand hover:text-white transition">Add to Cart</button>
                                            <form method="POST" action="{{ route('buy-now', (int) $product['id']) }}" @if ($viewerRole === 'guest') @submit.prevent="loginPrompt = true" @endif>
                                                @csrf
                                                <button type="submit" class="inline-flex items-center min-h-[44px] px-4 text-xs font-bold text-white bg-brand rounded-lg hover:bg-brand/90 transition">Buy Now</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- ============ Modals (Phase 2) ============ --}}
        @foreach (['report' => ['title' => 'Report Seller'], 'rate' => ['title' => 'Rate Seller']] as $key => $m)
            <div x-show="modal === '{{ $key }}'" x-cloak role="dialog" aria-modal="true" :aria-label="'{{ $m['title'] }}'"
                 class="fixed inset-0 z-[90] flex items-end sm:items-center justify-center p-4">
                <div class="absolute inset-0 bg-gray-900/50" @click="modal = ''"></div>
                <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md p-6 space-y-4"
                     x-show="modal === '{{ $key }}'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-gray-900">{{ $m['title'] }}</h3>
                        <button type="button" @click="modal = ''" aria-label="Close" class="p-2 min-w-[44px] min-h-[44px] flex items-center justify-center text-gray-400 hover:text-gray-600 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    @if ($key === 'report')
                        {{-- POST /stores/{id}/reports -> store_reports (StoreReportService); admins see it at /admin/reports. --}}
                        <div x-data="{ reason: @js(\App\Services\StoreReportService::REASONS[0]), details: '', sending: false, error: '' }" class="space-y-4">
                            <label class="block text-xs font-semibold text-gray-700" for="vendor-report-reason">Reason</label>
                            <x-ui.select id="vendor-report-reason" x-model="reason" placeholder="Counterfeit / misleading listing">
                                @foreach (\App\Services\StoreReportService::REASONS as $reason)
                                    <option value="{{ $reason }}">{{ $reason }}</option>
                                @endforeach
                            </x-ui.select>
                            <label class="block text-xs font-semibold text-gray-700" for="vendor-report-details">Details (optional)</label>
                            <textarea id="vendor-report-details" rows="3" maxlength="500" x-model="details" class="w-full rounded-lg border-gray-300 text-sm focus:border-brand focus:ring-brand" placeholder="What happened?"></textarea>
                            <p x-show="error" x-cloak x-text="error" class="text-xs font-semibold text-red-600"></p>
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="modal = ''" class="inline-flex items-center justify-center px-4 min-h-[44px] rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-100 transition">Cancel</button>
                                <button type="button" :disabled="sending"
                                        @click="sending = true; error = ''; window.gcfyApi.send('POST', @js(route('stores.reports.store', $vendor['id'])), { reason: reason, details: details })
                                            .then((data) => { modal = ''; details = ''; notice = data.message; })
                                            .catch((e) => { error = e.message; })
                                            .finally(() => { sending = false; })"
                                        class="inline-flex items-center justify-center px-4 min-h-[44px] rounded-lg bg-red-500 text-white text-sm font-bold hover:bg-red-600 transition disabled:opacity-50">Submit report</button>
                            </div>
                        </div>
                    @endif

                    @if ($key === 'rate')
                        {{-- TODO(backend): one rating per buyer per vendor; recompute average server-side. --}}
                        <div x-data="{ rating: 0, hover: 0 }">
                            <span class="block text-xs font-semibold text-gray-700 mb-2">Your rating *</span>
                            <div class="flex items-center gap-1" @mouseleave="hover = 0" role="radiogroup" aria-label="Your rating, 1 to 5 stars">
                                @foreach ([1, 2, 3, 4, 5] as $n)
                                    <label class="cursor-pointer rounded p-1 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-brand">
                                        <input type="radio" name="vendor-rating" value="{{ $n }}" class="sr-only" x-model.number="rating" @mouseenter="hover = {{ $n }}">
                                        <svg class="w-8 h-8 transition-colors duration-200" :class="(hover || rating) >= {{ $n }} ? 'text-yellow-400' : 'text-gray-300'" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/></svg>
                                        <span class="sr-only">{{ $n }} star{{ $n > 1 ? 's' : '' }}</span>
                                    </label>
                                @endforeach
                                <span class="ml-2 text-xs font-medium text-gray-600" x-text="rating ? rating + ' out of 5' : 'Tap a star to rate'"></span>
                            </div>
                            <label class="block text-xs font-semibold text-gray-700 mt-4" for="vendor-rate-comment">Comment (optional)</label>
                            <textarea id="vendor-rate-comment" rows="3" class="w-full mt-1 rounded-lg border-gray-300 text-sm focus:border-brand focus:ring-brand" placeholder="How was your experience?"></textarea>
                            <div class="flex justify-end gap-2 mt-4">
                                <button type="button" @click="modal = ''" class="inline-flex items-center justify-center px-4 min-h-[44px] rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-100 transition">Cancel</button>
                                <button type="button" @click="if (rating > 0) { modal = ''; notice = 'Thanks for rating — demo only.'; } else { notice = 'Pick a star rating first.' }" class="inline-flex items-center justify-center px-4 min-h-[44px] rounded-lg bg-brand text-white text-sm font-bold hover:bg-brand/90 transition">Submit rating</button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach

        {{-- Lightbox for the showcase --}}
        <div x-show="lightbox" x-cloak role="dialog" aria-modal="true" aria-label="Showcase image enlarged" class="fixed inset-0 z-[90] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-gray-900/70" @click="lightbox = false"></div>
            <div class="relative max-w-3xl w-full">
                @foreach ($vendor['showcase_images'] as $index => $image)
                    <img x-show="showcaseIndex === {{ $index }}" x-cloak src="{{ asset($image) }}" alt="Vendor showcase image {{ $index + 1 }} enlarged" class="w-full max-h-[80vh] object-contain rounded-xl">
                @endforeach
                <button type="button" @click="lightbox = false" aria-label="Close" class="absolute top-2 right-2 p-2 min-w-[44px] min-h-[44px] flex items-center justify-center bg-white/80 rounded-full text-gray-700 hover:bg-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>
</x-main-layout>
