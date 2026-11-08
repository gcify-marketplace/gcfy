<x-main-layout>
    <div class="max-w-3xl mx-auto px-4 py-12 space-y-8">
        <h1 class="text-2xl font-bold text-gray-900">Empty State Preview</h1>

        <x-ui.empty-state
            title="No listings yet"
            message="When sellers add items, they will appear here."
            actionLabel="Browse products"
            actionUrl="{{ route('products.index') }}"
        />

        <x-ui.empty-state
            title="No messages"
            message="Start a conversation with a seller to see it here."
        />

        <x-ui.empty-state
            title="Something went wrong"
            message="We could not load this section. Please try again."
            icon="error"
            variant="error"
            actionLabel="Retry"
            actionUrl="{{ route('home') }}"
        />
    </div>
</x-main-layout>
