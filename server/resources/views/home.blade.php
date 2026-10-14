<x-main-layout>
    <section class="max-w-3xl mx-auto px-4 py-16 text-center">
        <h1 class="text-3xl font-bold text-brand">Welcome to GCfy</h1>
        <p class="mt-3 text-gray-600">The campus marketplace for Gordon College students.</p>

        {{-- Alpine test: the "toggle" component lives in resources/js/alpine/toggle.js --}}
        <div x-data="toggle" class="mt-8">
            <button type="button" @click="toggle()"
                class="px-4 py-2 rounded bg-brand text-white hover:opacity-90">
                <span x-text="open ? 'Hide' : 'Show'"></span> stack check
            </button>
            <p x-show="open" x-cloak class="mt-4 text-brand font-medium">
                Laravel + Blade + Tailwind + Alpine are working.
            </p>
        </div>
    </section>
</x-main-layout>
