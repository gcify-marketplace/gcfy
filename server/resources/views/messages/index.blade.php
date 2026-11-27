<x-main-layout>
    {{-- Unified inbox (/messages): ChatController@all -> ChatService::allInbox.
         One list for the chats where the user is the buyer (Buying) and, if they own a store,
         the chats with their buyers (Selling). Tabs filter by row.side inside <x-chat.inbox>. --}}
    <div class="py-10 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-chat.inbox
                :conversations="$conversations"
                input-id="unified-thread-input"
                :show-side="$hasStore"
                block-title="Block this person?"
                block-message="They will no longer be able to message you, and the conversation leaves your inbox."
                empty-hint="Pick a conversation from the list to view the thread."
            >
                <x-slot name="header">
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Messages</h1>
                            <p class="text-sm text-gray-500">
                                {{ $hasStore ? 'Chats about things you buy and things you sell, in one place.' : 'Your chats with sellers and stores.' }}
                            </p>
                        </div>
                        <p class="text-xs text-gray-400">
                            <span x-text="unreadCount"></span> unread &middot; {{ $totalConversations }} {{ \Illuminate\Support\Str::plural('conversation', $totalConversations) }}
                        </p>
                    </div>
                </x-slot>

                <x-slot name="filters">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        @if ($hasStore)
                            <div class="inline-flex rounded-xl border border-gray-200 bg-white p-1 text-sm font-bold" role="tablist" aria-label="Show conversations">
                                @foreach (['all' => ['All', $totalConversations], 'buying' => ['Buying', $buyingCount], 'selling' => ['Selling', $sellingCount]] as $key => [$label, $count])
                                    <button type="button" role="tab" @click="side = '{{ $key }}'" :aria-selected="side === '{{ $key }}'"
                                            class="rounded-lg px-4 py-1.5 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand"
                                            :class="side === '{{ $key }}' ? 'bg-brand text-white' : 'text-gray-600 hover:bg-gray-50'">
                                        {{ $label }} <span class="ml-1 text-xs opacity-75">{{ $count }}</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                        <div class="flex gap-2 sm:ml-auto">
                            <input type="search" x-model="query" placeholder="Search messages..." aria-label="Search messages"
                                   class="w-full sm:w-64 rounded-xl border-gray-200 text-sm focus:border-brand focus:ring-brand">
                            <select x-model="filter" aria-label="Filter by message status" class="rounded-xl border-gray-200 text-sm focus:border-brand focus:ring-brand">
                                <option value="all">All</option>
                                <option value="unread">Unread</option>
                                <option value="read">Read</option>
                            </select>
                        </div>
                    </div>
                </x-slot>
            </x-chat.inbox>

            @if ($totalConversations === 0)
                <p class="mt-4 text-center text-sm text-gray-500">
                    No messages yet. Use <span class="font-semibold">Message Seller</span> on a product or store page to start a chat.
                </p>
            @endif
        </div>
    </div>
</x-main-layout>
