<x-about.layout active="support.customer-support" eyebrow="HELP AND SUPPORT" title="Customer Support." subtitle="We're here to help you with orders, accounts, and marketplace questions.">
    <div x-data x-init="$store.support.search = ''; $store.support.category = 'all'" class="space-y-8">
        <div class="flex items-center gap-2 text-sm font-semibold text-green-700">
            <span class="h-2.5 w-2.5 rounded-full bg-green-500"></span>
            Live Help Desk is Active
        </div>

        <div class="relative max-w-xl">
            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-gray-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input
                type="search"
                maxlength="20"
                x-model="$store.support.search"
                placeholder="Search support topics..."
                aria-label="Search customer support"
                class="w-full rounded-full border border-gray-200 bg-white py-3 pl-12 pr-4 text-base text-gray-900 shadow-sm outline-none transition-all duration-200 motion-reduce:transition-none focus:border-brand focus:ring-2 focus:ring-brand/30"
            />
        </div>

        <section x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none sm:p-8">
            <h3 class="text-lg font-bold text-gray-900">Frequently Asked Questions</h3>
            <p class="mt-1 text-sm text-gray-600">Quick answers to common marketplace questions.</p>

            <div class="mt-6">
                <x-faq-accordion :items="array_slice(config('support.faqs'), 0, 3)" />
            </div>
        </section>

        <div x-data="reveal" :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'" class="rounded-2xl bg-gray-100 p-6 text-center transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none">
            <p class="text-sm font-medium text-gray-700">Still need direct assistance?</p>
            <a href="{{ route('support.contact') }}" class="mt-2 inline-flex items-center gap-1 text-sm font-bold text-brand hover:underline">
                Contact Us
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>

            <div class="mt-4">
                <button type="button"
                        @click="$dispatch('open-helpbot')"
                        class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-full bg-brand px-5 py-2.5 text-sm font-bold text-white shadow-sm transition-all duration-200 motion-reduce:transition-none hover:bg-brand/90 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8M8 14h5m-9 6V6a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H8l-4 4z" />
                    </svg>
                    Chat with Helpbot
                </button>
            </div>
        </div>
    </div>

    <x-support.helpbot />
</x-about.layout>

