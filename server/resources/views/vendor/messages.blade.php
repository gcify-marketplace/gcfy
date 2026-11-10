{{-- DUMMY DATA: remove when the controller passes $conversations. --}}
@php
    $conversations = [
        [
            'id' => 1,
            'name' => 'David Miller',
            'subject' => 'Question about mug sizing',
            'subtitle' => 'Handcrafted Ceramic Mug',
            'preview' => 'Do you have the 12oz size in stock?',
            'date' => 'Today',
            'unread' => true,
            'initials' => 'DM',
            'tone' => 'bg-blue-50 text-blue-700',
            'messages' => [
                ['id' => 1, 'from' => 'them', 'body' => 'Hi! Do you have the 12oz Ceramic Mug in stock?', 'time' => '9:20 AM'],
                ['id' => 2, 'from' => 'me', 'body' => 'Yes, we do. How many do you need?', 'time' => '9:24 AM'],
                ['id' => 3, 'from' => 'them', 'body' => 'Do you have the 12oz size in stock?', 'time' => 'Today'],
            ],
        ],
        [
            'id' => 2,
            'name' => 'Emma Watson',
            'subject' => 'Custom order request',
            'subtitle' => 'Custom mug bundle',
            'preview' => 'Can you make a set of 10 mugs with our logo?',
            'date' => 'Yesterday',
            'unread' => false,
            'initials' => 'EW',
            'tone' => 'bg-rose-50 text-rose-700',
            'messages' => [
                ['id' => 1, 'from' => 'them', 'body' => 'Hi! Can you make a set of 10 mugs with our logo?', 'time' => 'Yesterday'],
                ['id' => 2, 'from' => 'me', 'body' => 'Yes, we can do custom orders. Send over the design and deadline.', 'time' => 'Yesterday'],
            ],
        ],
    ];
    $totalConversations = count($conversations);
@endphp

<x-layouts.vendor :title="'Messages'">
    <x-chat.inbox :conversations="$conversations" :show-subject="true" input-id="vendor-thread-input">
        <x-slot name="header">
            <x-seller.page-header
                title="Message Center"
                subtitle="Communicate with buyers and customer support."
            />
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
            <x-seller.pagination summary="Showing 1–2 of 2 conversations" :pages="[1]" :current="1" />
        </x-slot>
    </x-chat.inbox>
</x-layouts.vendor>
