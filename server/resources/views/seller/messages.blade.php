<x-seller-layout>
    <x-slot name="title">Messages</x-slot>

    {{-- $conversations and $totalConversations come from ChatController@inbox (App\Services\ChatService::storeInbox). --}}
    <x-chat.inbox :conversations="$conversations" input-id="seller-thread-input">
        <x-slot name="header">
            <x-seller.page-header
                title="Messages"
                subtitle="Talk to buyers and answer questions about your listings."
            />
            <a href="{{ route('messages.index') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-brand hover:underline">See all my messages (buying &amp; selling) &rarr;</a>
        </x-slot>

        <x-slot name="stats">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
                <x-seller.stat-card label="Total Conversations" :value="$totalConversations" />
                <x-seller.stat-card label="Unread Count" :value="null" bind="unreadCount" value-tone="danger" />
            </div>
        </x-slot>

        <x-slot name="filters">
            <x-seller.filter-bar>
                <x-seller.search-input model="query" placeholder="Search messages..." aria-label="Search messages" />
                <x-seller.select model="filter" aria-label="Filter by message status">
                    <option value="all">All messages</option>
                    <option value="unread">Unread</option>
                    <option value="read">Read</option>
                </x-seller.select>
            </x-seller.filter-bar>
        </x-slot>

        <x-slot name="footer">
            <x-seller.pagination :summary="'Showing '.$totalConversations.' of '.$totalConversations.' conversations'" :pages="[1]" :current="1" />
        </x-slot>
    </x-chat.inbox>
</x-seller-layout>
