<x-about.layout active="support.help-center" eyebrow="SUPPORT" title="Help Center">
    <div
        x-data
        x-init="$store.support.search = ''; $store.support.category = 'all'; $store.support.articles = @js(config('support.articles'))"
        class="space-y-10"
    >
        {{-- Hero search card --}}
        <section x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="rounded-3xl bg-gradient-to-r from-brand-light to-brand px-6 py-10 text-center transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none sm:px-10 sm:py-14">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-brand shadow-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3c-1.5 2.5-4 4-4 7a4 4 0 008 0c0-3-2.5-4.5-4-7z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7" />
                </svg>
                Gordon College Campus Assistance
            </span>

            <h2 class="mt-6 text-2xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">
                How can we assist your campus trade today?
            </h2>

            <p class="mx-auto mt-4 max-w-2xl text-base font-medium text-white/90 sm:text-lg">
                Search knowledge base guides for student orders, pickup spots, verified vendor accounts, and payment safety.
            </p>

            <div class="relative mx-auto mt-8 max-w-2xl">
                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-gray-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input
                    type="search"
                    maxlength="20"
                    x-model="$store.support.search"
                    placeholder="Search articles, e.g., 'meetup location', 'secondary contact', 'seller badge'..."
                    aria-label="Search help center"
                    class="w-full rounded-full border border-white/60 bg-white py-3 pl-12 pr-4 text-sm text-gray-900 shadow-md outline-none transition-all duration-200 motion-reduce:transition-none focus:border-brand focus:ring-2 focus:ring-brand/30 sm:py-4 sm:text-base"
                />
            </div>
        </section>

        {{-- Quick Support Topics --}}
        <section>
            <div class="mb-4 flex items-center gap-2">
                <svg class="h-5 w-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                <h3 class="text-lg font-bold text-gray-900">Quick Support Topics</h3>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (config('support.topics') as $i => $topic)
                    <div x-data="reveal" data-reveal-delay="{{ $i * 70 }}" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none">
                        <x-support.topic-card
                            :title="$topic['title']"
                            :description="$topic['description']"
                            :icon="$topic['icon']"
                            :highlight="$loop->first"
                        />
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Knowledge Base Articles --}}
        <section x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Knowledge Base Articles</h3>
                    <p class="mt-1 text-sm text-gray-600">Step-by-step guides for campus buyers and vendors.</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach (['All Articles', 'Buying & Meetups', 'Selling & Payouts', 'Account & Security'] as $pill)
                        <button
                            type="button"
                            @click="$store.support.category = '{{ $pill === 'All Articles' ? 'all' : $pill }}'"
                            :class="$store.support.category === '{{ $pill === 'All Articles' ? 'all' : $pill }}' ? 'bg-brand text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="rounded-full px-4 py-1.5 text-xs font-bold transition-all duration-200 motion-reduce:transition-none"
                        >
                            {{ $pill }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach (config('support.articles') as $article)
                    <div
                        x-data="reveal"
                        data-reveal-delay="{{ $loop->index * 70 }}"
                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                        class="transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none"
                    >
                        <div
                            x-show="($store.support.category === 'all' || '{{ $article['category'] }}' === $store.support.category) && $store.support.matches('{{ addslashes($article['title']) }} {{ addslashes($article['excerpt']) }}')"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            x-cloak
                        >
                            <x-support.article-card
                                :category="$article['category']"
                                :read-time="$article['read_time']"
                                :title="$article['title']"
                                :excerpt="$article['excerpt']"
                                :slug="$article['slug']"
                            />
                        </div>
                    </div>
                @endforeach
            </div>

            <div x-show="$store.support.articles.filter(a => ($store.support.category === 'all' || a.category === $store.support.category) && $store.support.matches(a.title + ' ' + a.excerpt)).length === 0" x-cloak x-transition.opacity.duration.200ms class="mt-6 rounded-2xl border border-dashed border-gray-300 bg-gray-50 p-8 text-center">
                <p class="text-sm font-medium text-gray-600">No articles match your search.</p>
            </div>
        </section>
        {{-- Frequently Asked Questions --}}
        <section x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none sm:p-8">
            <h3 class="text-lg font-bold text-gray-900">Frequently Asked Questions (FAQ)</h3>
            <p class="mt-1 text-sm text-gray-600">Quick answers to common marketplace questions.</p>

            <div class="mt-6">
                <x-faq-accordion :items="config('support.faqs')" />
            </div>
        </section>
    </div>

    <x-support.helpbot />
</x-about.layout>
